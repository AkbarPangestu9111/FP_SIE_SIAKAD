<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AnalyticsService;
use Illuminate\Support\Facades\DB;

class ExecutiveDashboardController extends Controller
{
    protected $analytics;

    public function __construct(AnalyticsService $analytics) {
        $this->analytics = $analytics;
    }

        public function index() {
        $totalKonsumsi = $this->analytics->getTotalKonsumsi();
        $trendTahunan = $this->analytics->getTrendTahunan();
        $topProvinsi = $this->analytics->getTopProvinsi(); // Data Baru
        $topKomoditas = $this->analytics->getTopKomoditas(); // Data Baru
        
        return view('dashboard', compact('totalKonsumsi', 'trendTahunan', 'topProvinsi', 'topKomoditas'));
    }
    public function analitik(Request $request) {
        $tahun = $request->input('tahun');
        $provinsi = $request->input('provinsi');
        
        $data = $this->analytics->getAnalitikData($tahun, $provinsi);
        $listTahun = $this->analytics->getListTahun();
        $listProvinsi = $this->analytics->getListProvinsi();

        $data = $data->paginate(50)->withQueryString();
        return view('analitik', compact('data', 'listTahun', 'listProvinsi', 'tahun', 'provinsi'));
    }

    public function sliceDice(Request $request) {
        $tahun = $request->input('tahun', 2025);
        
        $rawData = DB::connection('dw')->table('dw_fact_konsumsi as f')
            ->join('dw_dim_waktu as w', 'f.waktu_id', '=', 'w.waktu_id')
            ->join('dw_dim_wilayah as wil', 'f.wilayah_id', '=', 'wil.wilayah_id')
            ->join('dw_dim_komoditas as kom', 'f.komoditas_id', '=', 'kom.komoditas_id')
            ->select('kom.nama as komoditas', 'wil.provinsi', DB::raw('SUM(f.nilai) as total'))
            ->where('w.tahun', $tahun)
            ->groupBy('kom.nama', 'wil.provinsi')
            ->get();

        $pivotData = [];
        $provinsis = [];
        $komoditasList = [];

        foreach ($rawData as $row) {
            $pivotData[$row->komoditas][$row->provinsi] = $row->total;
            if (!in_array($row->provinsi, $provinsis)) $provinsis[] = $row->provinsi;
            if (!in_array($row->komoditas, $komoditasList)) $komoditasList[] = $row->komoditas;
        }

        sort($provinsis);
        sort($komoditasList);
        $listTahun = $this->analytics->getListTahun();

        return view('slice_dice', compact('pivotData', 'provinsis', 'komoditasList', 'tahun', 'listTahun'));
    }
}