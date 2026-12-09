<?php

namespace App\Http\Controllers;

use App\Services\AnalisisService;
use App\Services\KpiService;
use Illuminate\Http\Request;

class AnalisisController extends Controller
{
    /** Analisis data TPS: status studi, UKT, beasiswa, sebaran IP, jalur masuk, dan mahasiswa berisiko. */
    public function index(Request $request, KpiService $kpi, AnalisisService $analisis)
    {
        $filter = $kpi->filter($request);

        $batas = (float) str_replace(',', '.', (string) $request->query('batas_ip', '2'));
        $batas = max(0.5, min(4.0, $batas));

        return view('analisis', [
            'filter'      => $filter,
            'opsi'        => $kpi->opsi(),
            'batasIp'     => $batas,
            'statusFak'   => $analisis->statusPerFakultas($filter),
            'ukt'         => $analisis->uktTerhadapStatus($filter),
            'beasiswa'    => $analisis->beasiswaTerhadapStatus($filter),
            'sebaranIp'   => $analisis->sebaranIp($filter),
            'jalur'       => $analisis->jalurMasuk($filter),
            'berisiko'    => $analisis->berisiko($filter, $batas),
        ]);
    }
}
