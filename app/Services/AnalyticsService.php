<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function getTotalKonsumsi() {
        return DB::connection('dw')->table('dw_fact_konsumsi')->sum('nilai');
    }

    public function getTrendTahunan() {
        return DB::connection('dw')->table('dw_fact_konsumsi as f')
            ->join('dw_dim_waktu as w', 'f.waktu_id', '=', 'w.waktu_id')
            ->select('w.tahun', DB::raw('SUM(f.nilai) as total'))
            ->groupBy('w.tahun')->orderBy('w.tahun')->get();
    }

    public function getAnalitikData($tahun = null, $provinsi = null) {
        $query = DB::connection('dw')->table('dw_fact_konsumsi as f')
            ->join('dw_dim_waktu as w', 'f.waktu_id', '=', 'w.waktu_id')
            ->join('dw_dim_wilayah as wil', 'f.wilayah_id', '=', 'wil.wilayah_id')
            ->join('dw_dim_komoditas as kom', 'f.komoditas_id', '=', 'kom.komoditas_id')
            ->select('w.tahun', 'wil.provinsi', 'wil.kabupaten', 'kom.nama as komoditas', 'f.level_data', 'f.nilai');

        if ($tahun) $query->where('w.tahun', $tahun);
        if ($provinsi) $query->where('wil.provinsi', $provinsi);

        return $query->orderBy('f.nilai', 'desc');
    }

    public function getListTahun() {
        return DB::connection('dw')->table('dw_dim_waktu')->orderBy('tahun', 'desc')->pluck('tahun');
    }

    public function getListProvinsi() {
        return DB::connection('dw')->table('dw_dim_wilayah')->distinct()->pluck('provinsi');
    }
    // 6. Ambil Top 5 Provinsi dengan Konsumsi Tertinggi
    public function getTopProvinsi() {
        return DB::connection('dw')->table('dw_fact_konsumsi as f')
            ->join('dw_dim_wilayah as w', 'f.wilayah_id', '=', 'w.wilayah_id')
            ->select('w.provinsi', DB::raw('SUM(f.nilai) as total'))
            ->groupBy('w.provinsi')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();
    }

    // 7. Ambil Top 5 Komoditas dengan Konsumsi Tertinggi
    public function getTopKomoditas() {
        return DB::connection('dw')->table('dw_fact_konsumsi as f')
            ->join('dw_dim_komoditas as k', 'f.komoditas_id', '=', 'k.komoditas_id')
            ->select('k.nama', DB::raw('SUM(f.nilai) as total'))
            ->groupBy('k.nama')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();
    }
}