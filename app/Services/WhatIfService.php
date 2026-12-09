<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * What-If Analysis pada basis data OLTP dengan tiga skenario sesuai batasan masalah:
 * perubahan kuota penerimaan, penambahan dosen, dan perubahan batas jumlah mata kuliah per semester.
 * Seluruh angka dasar berasal dari data OLTP; asumsi setiap skenario dicantumkan pada hasilnya.
 */
class WhatIfService
{
    /** Kelompok beban dengan mahasiswa kurang dari ini tidak dipakai sebagai acuan. */
    private const MIN_SAMPEL = 30;

    public function __construct(private KpiService $kpi)
    {
    }

    /** Angkatan terbaru pada basis data. */
    public function angkatanTerbaru(): int
    {
        return (int) DB::table('mahasiswa')->max('angkatan');
    }

    /** Skenario 1: kuota penerimaan mahasiswa baru berubah sebesar $persen persen. */
    public function kuota(array $f, float $persen, ?int $angkatanDasar): array
    {
        $persen = max(-50.0, min(200.0, $persen));
        $angkatanDasar = $angkatanDasar ?? $this->angkatanTerbaru();

        $dasar = $this->dasar($f);
        $f['angkatan'] = $angkatanDasar;
        $baru = $this->kpi->hitung($f)[0]['mahasiswa'];

        $total = $dasar['mahasiswa'];
        $baruProyeksi = (int) round($baru * (1 + $persen / 100));
        $totalProyeksi = $total - $baru + $baruProyeksi;

        $rLulus = $total > 0 ? $dasar['lulus'] / $total : 0;
        $rPutus = $total > 0 ? $dasar['putus'] / $total : 0;
        $dosen = (int) ($dasar['dosen'] ?? 0);

        $rasioAwal = $dosen > 0 ? $total / $dosen : null;
        $rasioBaru = $dosen > 0 ? $totalProyeksi / $dosen : null;
        $dosenButuh = ($rasioAwal !== null && $rasioAwal > 0) ? (int) ceil($totalProyeksi / $rasioAwal) : null;
        $tambahan = $dosenButuh !== null ? max(0, $dosenButuh - $dosen) : null;

        return [
            'judul'  => 'Perubahan kuota penerimaan mahasiswa baru',
            'asumsi' => 'Basis perubahan adalah angkatan ' . $angkatanDasar . ' (' . $baru . ' mahasiswa). '
                . 'Persentase lulus, putus studi, dan IP mengikuti data saat ini, dan jumlah dosen tetap.',
            'tabel'  => [
                $this->baris('Mahasiswa baru (angkatan ' . $angkatanDasar . ')', $baru, $baruProyeksi, 'mahasiswa', 0),
                $this->baris('Total mahasiswa', $total, $totalProyeksi, 'mahasiswa', 0),
                $this->baris('Mahasiswa lulus tepat waktu', $dasar['lulus'], (int) round($totalProyeksi * $rLulus), 'mahasiswa', 0),
                $this->baris('Mahasiswa putus studi', $dasar['putus'], (int) round($totalProyeksi * $rPutus), 'mahasiswa', 0),
                $this->baris('Rasio mahasiswa per dosen', $this->bulat($rasioAwal, 1), $this->bulat($rasioBaru, 1), 'mhs/dosen', 1),
                $this->baris('IP rata-rata', $dasar['ip'], $dasar['ip'], '', 2),
                $this->baris('Tambahan dosen untuk mempertahankan rasio', 0, $tambahan, 'dosen', 0),
            ],
            'chart'  => [
                'judul'     => 'Mahasiswa menurut kuota',
                'labels'    => ['Total mahasiswa', 'Lulus tepat waktu', 'Putus studi'],
                'awal'      => [$total, $dasar['lulus'], $dasar['putus']],
                'skenario'  => [$totalProyeksi, (int) round($totalProyeksi * $rLulus), (int) round($totalProyeksi * $rPutus)],
            ],
        ];
    }

    /** Skenario 2: penambahan $tambahan dosen terhadap rasio mahasiswa per dosen dan target rasio. */
    public function dosen(array $f, int $tambahan, float $target): array
    {
        $tambahan = max(0, min(1000, $tambahan));
        $target = max(5.0, min(60.0, $target));

        $dasar = $this->dasar($f);
        $total = $dasar['mahasiswa'];
        $dosen = (int) ($dasar['dosen'] ?? 0);
        $dosenBaru = $dosen + $tambahan;
        $butuh = (int) ceil($total / $target);

        $rasioAwal = $dosen > 0 ? $total / $dosen : null;
        $rasioBaru = $dosenBaru > 0 ? $total / $dosenBaru : null;

        return [
            'judul'  => 'Penambahan jumlah dosen',
            'asumsi' => 'Target rasio ' . $this->bulat($target, 1) . ' mahasiswa per dosen. '
                . 'IP rata-rata dan persentase kelulusan tidak diubah karena data tidak memuat hubungan jumlah dosen dengan hasil studi.',
            'tabel'  => [
                $this->baris('Jumlah dosen', $dosen, $dosenBaru, 'dosen', 0),
                $this->baris('Rasio mahasiswa per dosen', $this->bulat($rasioAwal, 1), $this->bulat($rasioBaru, 1), 'mhs/dosen', 1),
                $this->baris('Dosen dibutuhkan untuk mencapai target', $butuh, $butuh, 'dosen', 0),
                $this->baris('Kekurangan dosen terhadap target', max(0, $butuh - $dosen), max(0, $butuh - $dosenBaru), 'dosen', 0),
                $this->baris('IP rata-rata', $dasar['ip'], $dasar['ip'], '', 2),
                $this->baris('Mahasiswa lulus tepat waktu', $dasar['pct_lulus'], $dasar['pct_lulus'], '%', 1),
            ],
            'chart'  => [
                'judul'    => 'Jumlah dosen dan kebutuhan menurut target rasio',
                'labels'   => ['Jumlah dosen', 'Dosen dibutuhkan (target)'],
                'awal'     => [$dosen, $butuh],
                'skenario' => [$dosenBaru, $butuh],
            ],
        ];
    }

    /**
     * Skenario 3: batas jumlah mata kuliah per semester. Beban setiap mahasiswa adalah rata-rata
     * mata kuliah yang diambil per semester (dibulatkan). Mahasiswa dengan beban di atas batas
     * diperlakukan seperti kelompok pada batas, memakai rata-rata empiris kelompok tersebut.
     */
    public function beban(array $f, int $batas): array
    {
        $batas = max(1, min(24, $batas));
        $f['angkatan'] = null;
        $b = [];

        $baris = DB::select(
            'SELECT t.beban AS beban, COUNT(*) AS n, AVG(t.ip) AS ip,'
            . " AVG(CASE WHEN t.status_studi = 'Lulus' THEN 1 ELSE 0 END) AS lulus,"
            . " AVG(CASE WHEN t.status_studi = 'Putus Studi' THEN 1 ELSE 0 END) AS putus"
            . ' FROM (SELECT m.nim AS nim, m.status_studi AS status_studi,'
            . ' ROUND(AVG(ns.mk_diambil)) AS beban, AVG(ns.ip_semester) AS ip'
            . ' FROM mahasiswa m' . KpiService::JOIN_PRODI
            . ' JOIN nilai_semester ns ON ns.nim = m.nim'
            . $this->kpi->where($f, $b)
            . ' AND ns.mk_diambil > 0 GROUP BY m.nim, m.status_studi) t'
            . ' GROUP BY t.beban ORDER BY t.beban',
            $b
        );

        $kelompok = [];
        foreach ($baris as $r) {
            $kelompok[(int) $r->beban] = [
                'n'     => (int) $r->n,
                'ip'    => (float) $r->ip,
                'lulus' => (float) $r->lulus,
                'putus' => (float) $r->putus,
            ];
        }
        ksort($kelompok);

        $andal = array_keys(array_filter($kelompok, fn ($x) => $x['n'] >= self::MIN_SAMPEL));
        if (count($andal) === 0) {
            return [
                'judul'  => 'Batas jumlah mata kuliah per semester',
                'asumsi' => 'Data pada cakupan ini belum cukup untuk membentuk kelompok beban.',
                'tabel'  => [],
                'chart'  => ['judul' => '', 'labels' => [], 'awal' => [], 'skenario' => []],
                'kelompok' => [],
            ];
        }

        // Kelompok acuan: beban terbesar yang andal dan tidak melebihi batas (atau yang terkecil bila tidak ada).
        $acuan = $andal[0];
        foreach ($andal as $k) {
            if ($k <= $batas) {
                $acuan = $k;
            }
        }

        $n = $ip = $lulus = $putus = $bebanSum = 0.0;
        $ip2 = $lulus2 = $putus2 = $beban2 = 0.0;
        $terdampak = 0;
        $labels = [];
        $awal = [];
        $skenario = [];
        $tabelKelompok = [];

        foreach ($kelompok as $beban => $x) {
            $lebih = $beban > $batas;
            $pakai = $lebih ? $kelompok[$acuan] : $x;
            $bebanEf = $lebih ? $batas : $beban;

            $n += $x['n'];
            $ip += $x['n'] * $x['ip'];
            $lulus += $x['n'] * $x['lulus'];
            $putus += $x['n'] * $x['putus'];
            $bebanSum += $x['n'] * $beban;

            $ip2 += $x['n'] * $pakai['ip'];
            $lulus2 += $x['n'] * $pakai['lulus'];
            $putus2 += $x['n'] * $pakai['putus'];
            $beban2 += $x['n'] * $bebanEf;
            $terdampak += $lebih ? $x['n'] : 0;

            $labels[] = (string) $beban;
            $awal[] = round($x['lulus'] * 100, 1);
            $skenario[] = round($pakai['lulus'] * 100, 1);
            $tabelKelompok[] = [
                'beban'     => $beban,
                'n'         => $x['n'],
                'ip'        => round($x['ip'], 2),
                'lulus'     => round($x['lulus'] * 100, 1),
                'putus'     => round($x['putus'] * 100, 1),
                'andal'     => $x['n'] >= self::MIN_SAMPEL,
                'terdampak' => $lebih,
            ];
        }

        return [
            'judul'  => 'Batas jumlah mata kuliah per semester',
            'asumsi' => 'Estimasi memakai rata-rata empiris per kelompok beban. Mahasiswa dengan beban di atas '
                . $batas . ' mata kuliah diperlakukan seperti kelompok beban ' . $acuan . '. Kelompok dengan kurang dari '
                . self::MIN_SAMPEL . ' mahasiswa tidak dipakai sebagai acuan. Hubungan ini adalah korelasi pada data dummy, bukan sebab-akibat.',
            'tabel'  => [
                $this->baris('IP rata-rata (per mahasiswa)', round($ip / $n, 2), round($ip2 / $n, 2), '', 2),
                $this->baris('Mahasiswa lulus tepat waktu', round($lulus / $n * 100, 1), round($lulus2 / $n * 100, 1), '%', 1),
                $this->baris('Mahasiswa putus studi', round($putus / $n * 100, 1), round($putus2 / $n * 100, 1), '%', 1),
                $this->baris('Rata-rata mata kuliah diambil per semester', round($bebanSum / $n, 2), round($beban2 / $n, 2), 'MK', 2),
                $this->baris('Mahasiswa terdampak batas', 0, (int) $terdampak, 'mahasiswa', 0),
            ],
            'chart'  => [
                'judul'    => 'Persentase lulus tepat waktu menurut beban mata kuliah (%)',
                'labels'   => $labels,
                'awal'     => $awal,
                'skenario' => $skenario,
            ],
            'kelompok' => $tabelKelompok,
        ];
    }

    /** KPI dasar pada cakupan fakultas dan prodi (angkatan diabaikan). */
    private function dasar(array $f): array
    {
        $f['angkatan'] = null;

        return $this->kpi->hitung($f)[0];
    }

    private function baris(string $indikator, $awal, $skenario, string $satuan, int $desimal): array
    {
        return [
            'indikator' => $indikator,
            'awal'      => $awal,
            'skenario'  => $skenario,
            'satuan'    => $satuan,
            'desimal'   => $desimal,
        ];
    }

    private function bulat(?float $nilai, int $desimal): ?float
    {
        return $nilai === null ? null : round($nilai, $desimal);
    }
}
