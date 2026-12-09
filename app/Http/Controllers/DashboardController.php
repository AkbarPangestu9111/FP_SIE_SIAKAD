<?php

namespace App\Http\Controllers;

use App\Services\KpiService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Dashboard eksekutif: delapan KPI, tren per tahun akademik, dan perbandingan fakultas. */
    public function index(Request $request, KpiService $kpi)
    {
        $filter = $kpi->filter($request);
        $ringkas = $kpi->hitung($filter)[0];
        $perFakultas = $kpi->hitung($filter, 'fakultas');

        // Tren lintas tahun akademik tidak dibatasi filter angkatan
        $tanpaAngkatan = $filter;
        $tanpaAngkatan['angkatan'] = null;
        $tren = $kpi->hitung($tanpaAngkatan, 'angkatan');

        return view('dashboard', [
            'filter'      => $filter,
            'opsi'        => $kpi->opsi(),
            'ringkas'     => $ringkas,
            'perFakultas' => $perFakultas,
            'tren'        => $tren,
        ]);
    }
}
