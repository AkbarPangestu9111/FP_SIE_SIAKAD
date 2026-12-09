<?php

namespace App\Http\Controllers;

use App\Services\KpiService;
use App\Services\WhatIfService;
use Illuminate\Http\Request;

class WhatIfController extends Controller
{
    public function index(KpiService $kpi, WhatIfService $whatIf)
    {
        return view('whatif', [
            'opsi'            => $kpi->opsi(),
            'angkatanTerbaru' => $whatIf->angkatanTerbaru(),
        ]);
    }

    /** Endpoint JSON yang dipanggil halaman What-If untuk menghitung skenario. */
    public function hitung(Request $request, KpiService $kpi, WhatIfService $whatIf)
    {
        $f = $kpi->filter($request);
        $skenario = (string) $request->query('skenario', '');

        switch ($skenario) {
            case 'kuota':
                $hasil = $whatIf->kuota(
                    $f,
                    (float) $request->query('persen', 10),
                    $kpi->angka($request, 'angkatan_dasar')
                );
                break;
            case 'dosen':
                $hasil = $whatIf->dosen(
                    $f,
                    (int) $request->query('tambahan', 0),
                    (float) $request->query('target', 20)
                );
                break;
            case 'beban':
                $hasil = $whatIf->beban($f, (int) $request->query('batas', 6));
                break;
            default:
                return response()->json(['pesan' => 'Skenario tidak dikenal.'], 422);
        }

        return response()->json($hasil);
    }
}
