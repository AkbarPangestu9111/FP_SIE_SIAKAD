<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use App\Models\ProgramStudi;
use App\Services\KpiService;
use Illuminate\Http\Request;

class DrillDownController extends Controller
{
    /**
     * Drill-down hierarkis: universitas, fakultas, program studi, lalu angkatan.
     * Level ditentukan oleh filter fakultas dan prodi pada query string.
     * Selain tabel pada level aktif, halaman memuat hierarki lengkap fakultas dan program studi.
     */
    public function index(Request $request, KpiService $kpi)
    {
        $filter = $kpi->filter($request);
        $filter['angkatan'] = null;

        $fakultas = $filter['fakultas'] !== null ? Fakultas::find($filter['fakultas']) : null;
        $prodi = $filter['prodi'] !== null ? ProgramStudi::find($filter['prodi']) : null;
        if ($prodi !== null && $fakultas === null) {
            $fakultas = Fakultas::find($prodi->id_fakultas);
            $filter['fakultas'] = $fakultas ? $fakultas->id_fakultas : null;
        }

        if ($prodi !== null) {
            $level = 'angkatan';
        } elseif ($fakultas !== null) {
            $level = 'prodi';
        } else {
            $level = 'fakultas';
        }

        // Hierarki lengkap: seluruh fakultas beserta program studi di dalamnya
        $opsi = $kpi->opsi();
        $semua = ['angkatan' => null, 'fakultas' => null, 'prodi' => null];
        $fakultasRows = $kpi->hitung($semua, 'fakultas');

        $fakultasDariProdi = [];
        $prodiPerFakultas = [];
        foreach ($opsi['prodi'] as $p) {
            $fakultasDariProdi[$p->id_prodi] = $p->id_fakultas;
            $prodiPerFakultas[$p->id_fakultas] = [];
        }
        foreach ($kpi->hitung($semua, 'prodi') as $r) {
            $idFakultas = $fakultasDariProdi[$r['kunci']] ?? null;
            if ($idFakultas !== null) {
                $prodiPerFakultas[$idFakultas][] = $r;
            }
        }

        return view('drilldown', [
            'filter'           => $filter,
            'opsi'             => $opsi,
            'level'            => $level,
            'fakultas'         => $fakultas,
            'prodi'            => $prodi,
            'ringkas'          => $kpi->hitung($filter)[0],
            'baris'            => $kpi->hitung($filter, $level),
            'pohon'            => $fakultasRows,
            'prodiPerFakultas' => $prodiPerFakultas,
        ]);
    }
}
