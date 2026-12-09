<?php

namespace App\Services;

use App\Models\Fakultas;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Perhitungan delapan KPI SIE akademik langsung dari basis data OLTP (siakad_oltp_db).
 *
 * KPI: jumlah mahasiswa aktif, IP rata-rata, persentase kelulusan tepat waktu, angka putus studi,
 * rasio dosen terhadap mahasiswa, tingkat kehadiran, persentase kelulusan mata kuliah,
 * dan persentase pembayaran UKT.
 */
class KpiService
{
    /** Gabungan tabel yang dipakai bersama alias m (mahasiswa), p (program_studi), fk (fakultas). */
    public const JOIN_PRODI = ' JOIN program_studi p ON p.id_prodi = m.id_prodi'
        . ' JOIN fakultas fk ON fk.id_fakultas = p.id_fakultas';

    private const DIMENSI = [
        'fakultas' => ['kunci' => 'fk.id_fakultas', 'label' => 'fk.nama_fakultas'],
        'prodi'    => ['kunci' => 'p.id_prodi', 'label' => 'p.nama_prodi'],
        'angkatan' => ['kunci' => 'm.angkatan', 'label' => 'm.angkatan'],
    ];

    /** Membaca filter angkatan, fakultas, dan prodi dari query string. */
    public function filter(Request $request): array
    {
        return [
            'angkatan' => $this->angka($request, 'angkatan'),
            'fakultas' => $this->angka($request, 'fakultas'),
            'prodi'    => $this->angka($request, 'prodi'),
        ];
    }

    public function angka(Request $request, string $kunci): ?int
    {
        $nilai = $request->query($kunci);

        if (is_string($nilai) && ctype_digit($nilai) && (int) $nilai > 0) {
            return (int) $nilai;
        }

        return null;
    }

    /** Pilihan untuk dropdown filter. */
    public function opsi(): array
    {
        return [
            'angkatan' => DB::table('mahasiswa')->distinct()->orderBy('angkatan')->pluck('angkatan')->all(),
            'fakultas' => Fakultas::orderBy('nama_fakultas')->get(['id_fakultas', 'nama_fakultas'])->all(),
            'prodi'    => ProgramStudi::orderBy('nama_prodi')->get(['id_prodi', 'nama_prodi', 'id_fakultas'])->all(),
        ];
    }

    /** Klausa WHERE dengan binding bernama sesuai filter yang terisi. */
    public function where(array $f, array &$bind, bool $denganAngkatan = true): string
    {
        $sql = ' WHERE 1 = 1';

        if ($denganAngkatan && $f['angkatan'] !== null) {
            $sql .= ' AND m.angkatan = :angkatan';
            $bind['angkatan'] = $f['angkatan'];
        }
        if ($f['fakultas'] !== null) {
            $sql .= ' AND p.id_fakultas = :fakultas';
            $bind['fakultas'] = $f['fakultas'];
        }
        if ($f['prodi'] !== null) {
            $sql .= ' AND p.id_prodi = :prodi';
            $bind['prodi'] = $f['prodi'];
        }

        return $sql;
    }

    /**
     * Menghitung KPI. Tanpa $dimensi hasilnya satu baris (seluruh cakupan filter);
     * dengan $dimensi ('fakultas', 'prodi', atau 'angkatan') hasilnya satu baris per kelompok.
     */
    public function hitung(array $f, ?string $dimensi = null): array
    {
        $d = $dimensi !== null ? self::DIMENSI[$dimensi] : null;
        $pilih = $d !== null ? $d['kunci'] . ' AS kunci, ' . $d['label'] . ' AS label, ' : '';
        $grup = $d !== null
            ? ' GROUP BY ' . $d['kunci'] . ', ' . $d['label'] . ' ORDER BY ' . $d['label']
            : '';

        // 1. Mahasiswa dan status studi
        $b = [];
        $mhs = $this->ambil(
            'SELECT ' . $pilih . 'COUNT(*) AS total, '
            . $this->hitungStatus('Aktif') . ' AS aktif, '
            . $this->hitungStatus('Lulus') . ' AS lulus, '
            . $this->hitungStatus('Putus Studi') . ' AS putus'
            . ' FROM mahasiswa m' . self::JOIN_PRODI . $this->where($f, $b) . $grup,
            $b
        );

        $hasil = [];
        foreach ($mhs as $r) {
            $kunci = $d !== null ? (string) $r['kunci'] : 'semua';
            $label = $d !== null ? $r['label'] : 'Seluruh universitas';
            if ($dimensi === 'angkatan') {
                $label = $label . '/' . ($label + 1);
            }
            $hasil[$kunci] = [
                'kunci'        => $d !== null ? $r['kunci'] : null,
                'label'        => $label,
                'mahasiswa'    => (int) $r['total'],
                'aktif'        => (int) $r['aktif'],
                'lulus'        => (int) $r['lulus'],
                'putus'        => (int) $r['putus'],
                'ip'           => null,
                'pct_lulus_mk' => null,
                'kehadiran'    => null,
                'pct_ukt'      => null,
                'dosen'        => null,
                'rasio'        => null,
            ];
        }

        // 2. IP rata-rata dan kelulusan mata kuliah (nilai_semester)
        $b = [];
        $nilai = $this->ambil(
            'SELECT ' . $pilih . 'AVG(ns.ip_semester) AS ip, SUM(ns.mk_lulus) AS mk_lulus, SUM(ns.mk_diambil) AS mk_diambil'
            . ' FROM nilai_semester ns JOIN mahasiswa m ON m.nim = ns.nim'
            . self::JOIN_PRODI . $this->where($f, $b) . $grup,
            $b
        );
        foreach ($nilai as $r) {
            $k = $d !== null ? (string) $r['kunci'] : 'semua';
            if (!isset($hasil[$k])) {
                continue;
            }
            $hasil[$k]['ip'] = $r['ip'] !== null ? round((float) $r['ip'], 2) : null;
            $hasil[$k]['pct_lulus_mk'] = $this->pct((float) $r['mk_lulus'], (float) $r['mk_diambil']);
        }

        // 3. Tingkat kehadiran (presensi)
        $b = [];
        $hadir = $this->ambil(
            'SELECT ' . $pilih . 'SUM(pr.pertemuan_hadir) AS hadir, SUM(pr.pertemuan_total) AS total'
            . ' FROM presensi pr JOIN mahasiswa m ON m.nim = pr.nim'
            . self::JOIN_PRODI . $this->where($f, $b) . $grup,
            $b
        );
        foreach ($hadir as $r) {
            $k = $d !== null ? (string) $r['kunci'] : 'semua';
            if (isset($hasil[$k])) {
                $hasil[$k]['kehadiran'] = $this->pct((float) $r['hadir'], (float) $r['total']);
            }
        }

        // 4. Pembayaran UKT
        $b = [];
        $ukt = $this->ambil(
            'SELECT ' . $pilih . 'SUM(u.status_lunas) AS lunas, COUNT(*) AS jumlah'
            . ' FROM pembayaran_ukt u JOIN mahasiswa m ON m.nim = u.nim'
            . self::JOIN_PRODI . $this->where($f, $b) . $grup,
            $b
        );
        foreach ($ukt as $r) {
            $k = $d !== null ? (string) $r['kunci'] : 'semua';
            if (isset($hasil[$k])) {
                $hasil[$k]['pct_ukt'] = $this->pct((float) $r['lunas'], (float) $r['jumlah']);
            }
        }

        // 5. Rasio dosen: dosen tidak dikelompokkan per angkatan, sehingga filter angkatan diabaikan
        if ($dimensi !== 'angkatan') {
            $b = [];
            $dosen = $this->ambil(
                'SELECT ' . $pilih . 'COUNT(*) AS jumlah'
                . ' FROM dosen dn JOIN program_studi p ON p.id_prodi = dn.id_prodi'
                . ' JOIN fakultas fk ON fk.id_fakultas = p.id_fakultas'
                . $this->where($f, $b, false) . $grup,
                $b
            );
            $b = [];
            $mhsSemua = $this->ambil(
                'SELECT ' . $pilih . 'COUNT(*) AS jumlah FROM mahasiswa m'
                . self::JOIN_PRODI . $this->where($f, $b, false) . $grup,
                $b
            );

            $jmlDosen = [];
            foreach ($dosen as $r) {
                $jmlDosen[$d !== null ? (string) $r['kunci'] : 'semua'] = (int) $r['jumlah'];
            }
            $jmlMhs = [];
            foreach ($mhsSemua as $r) {
                $jmlMhs[$d !== null ? (string) $r['kunci'] : 'semua'] = (int) $r['jumlah'];
            }
            foreach ($hasil as $k => $h) {
                $dsn = $jmlDosen[$k] ?? 0;
                $hasil[$k]['dosen'] = $dsn;
                $hasil[$k]['rasio'] = $dsn > 0 ? round(($jmlMhs[$k] ?? 0) / $dsn, 1) : null;
            }
        }

        // 6. Persentase status studi
        foreach ($hasil as $k => $h) {
            $hasil[$k]['pct_aktif'] = $this->pct($h['aktif'], $h['mahasiswa']);
            $hasil[$k]['pct_lulus'] = $this->pct($h['lulus'], $h['mahasiswa']);
            $hasil[$k]['pct_putus'] = $this->pct($h['putus'], $h['mahasiswa']);
        }

        return array_values($hasil);
    }

    /** Menjalankan SQL dengan binding bernama dan mengembalikan baris sebagai array asosiatif. */
    public function ambil(string $sql, array $bind): array
    {
        return array_map(fn ($r) => (array) $r, DB::select($sql, $bind));
    }

    private function hitungStatus(string $status): string
    {
        return "SUM(CASE WHEN m.status_studi = '" . $status . "' THEN 1 ELSE 0 END)";
    }

    private function pct(float|int $bagian, float|int $total): ?float
    {
        return $total > 0 ? round($bagian / $total * 100, 2) : null;
    }
}
