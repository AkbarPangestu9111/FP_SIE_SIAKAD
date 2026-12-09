<?php

namespace App\Services;

/**
 * Analisis data TPS (basis data OLTP) untuk halaman Analisis:
 * status studi per fakultas, pembayaran UKT dan beasiswa terhadap status studi,
 * sebaran IP semester, jalur masuk, dan mahasiswa berisiko.
 */
class AnalisisService
{
    public function __construct(private KpiService $kpi)
    {
    }

    /** Jumlah mahasiswa Aktif, Lulus, dan Putus Studi per fakultas. */
    public function statusPerFakultas(array $f): array
    {
        $b = [];

        return $this->kpi->ambil(
            'SELECT fk.nama_fakultas AS label, '
            . $this->status('Aktif') . ' AS aktif, '
            . $this->status('Lulus') . ' AS lulus, '
            . $this->status('Putus Studi') . ' AS putus'
            . ' FROM mahasiswa m' . KpiService::JOIN_PRODI . $this->kpi->where($f, $b)
            . ' GROUP BY fk.id_fakultas, fk.nama_fakultas ORDER BY fk.nama_fakultas',
            $b
        );
    }

    /** Status studi menurut pembayaran UKT (lunas atau belum lunas). */
    public function uktTerhadapStatus(array $f): array
    {
        $b = [];

        return $this->kpi->ambil(
            'SELECT u.status_lunas AS kelompok, COUNT(*) AS total, '
            . $this->status('Lulus') . ' AS lulus, '
            . $this->status('Putus Studi') . ' AS putus'
            . ' FROM pembayaran_ukt u JOIN mahasiswa m ON m.nim = u.nim' . KpiService::JOIN_PRODI
            . $this->kpi->where($f, $b)
            . ' GROUP BY u.status_lunas ORDER BY u.status_lunas',
            $b
        );
    }

    /** Status studi menurut status penerima beasiswa. */
    public function beasiswaTerhadapStatus(array $f): array
    {
        $b = [];

        return $this->kpi->ambil(
            'SELECT m.penerima_beasiswa AS kelompok, COUNT(*) AS total, '
            . $this->status('Lulus') . ' AS lulus, '
            . $this->status('Putus Studi') . ' AS putus'
            . ' FROM mahasiswa m' . KpiService::JOIN_PRODI . $this->kpi->where($f, $b)
            . ' GROUP BY m.penerima_beasiswa ORDER BY m.penerima_beasiswa',
            $b
        );
    }

    /** Sebaran IP semester dalam empat kelas (0: <1, 1: 1-<2, 2: 2-<3, 3: 3-4). */
    public function sebaranIp(array $f): array
    {
        $b = [];
        $kelas = 'CASE WHEN ns.ip_semester < 1 THEN 0 WHEN ns.ip_semester < 2 THEN 1'
            . ' WHEN ns.ip_semester < 3 THEN 2 ELSE 3 END';
        $baris = $this->kpi->ambil(
            'SELECT ' . $kelas . ' AS kelas, COUNT(*) AS jumlah'
            . ' FROM nilai_semester ns JOIN mahasiswa m ON m.nim = ns.nim' . KpiService::JOIN_PRODI
            . $this->kpi->where($f, $b) . ' AND ns.ip_semester IS NOT NULL'
            . ' GROUP BY ' . $kelas . ' ORDER BY kelas',
            $b
        );

        $label = ['0,00 - 0,99', '1,00 - 1,99', '2,00 - 2,99', '3,00 - 4,00'];
        $hasil = [];
        foreach ($label as $i => $teks) {
            $hasil[$i] = ['label' => $teks, 'jumlah' => 0];
        }
        foreach ($baris as $r) {
            $hasil[(int) $r['kelas']]['jumlah'] = (int) $r['jumlah'];
        }

        return array_values($hasil);
    }

    /** Sepuluh jalur masuk dengan mahasiswa terbanyak beserta hasil studinya. */
    public function jalurMasuk(array $f): array
    {
        $b = [];

        return $this->kpi->ambil(
            'SELECT jm.nama_jalur AS label, COUNT(*) AS total, '
            . $this->status('Lulus') . ' AS lulus, '
            . $this->status('Putus Studi') . ' AS putus'
            . ' FROM mahasiswa m JOIN jalur_masuk jm ON jm.id_jalur_masuk = m.id_jalur_masuk'
            . KpiService::JOIN_PRODI . $this->kpi->where($f, $b)
            . ' GROUP BY jm.id_jalur_masuk, jm.nama_jalur ORDER BY total DESC, jm.nama_jalur LIMIT 10',
            $b
        );
    }

    /** Mahasiswa Aktif dengan IP rata-rata di bawah batas, diurutkan dari IP terendah. */
    public function berisiko(array $f, float $batasIp, int $limit = 20): array
    {
        $b = [];
        $where = $this->kpi->where($f, $b);
        $b['batas'] = $batasIp;

        return $this->kpi->ambil(
            'SELECT m.nim AS nim, p.nama_prodi AS prodi, fk.nama_fakultas AS fakultas, m.angkatan AS angkatan,'
            . ' AVG(ns.ip_semester) AS ip, SUM(ns.mk_lulus) AS mk_lulus, SUM(ns.mk_diambil) AS mk_diambil,'
            . ' u.status_lunas AS ukt_lunas'
            . ' FROM mahasiswa m' . KpiService::JOIN_PRODI
            . ' JOIN nilai_semester ns ON ns.nim = m.nim JOIN pembayaran_ukt u ON u.nim = m.nim'
            . $where . " AND m.status_studi = 'Aktif' AND ns.mk_diambil > 0"
            . ' GROUP BY m.nim, p.nama_prodi, fk.nama_fakultas, m.angkatan, u.status_lunas'
            . ' HAVING AVG(ns.ip_semester) < :batas'
            . ' ORDER BY ip ASC, m.nim ASC LIMIT ' . (int) $limit,
            $b
        );
    }

    private function status(string $status): string
    {
        return "SUM(CASE WHEN m.status_studi = '" . $status . "' THEN 1 ELSE 0 END)";
    }
}
