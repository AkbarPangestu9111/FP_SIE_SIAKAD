<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use App\Services\KpiService;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    /** Unduh KPI per program studi (CSV, pemisah titik koma agar terbaca di Excel berlokal Indonesia). */
    public function kpiProdi(Request $request, KpiService $kpi)
    {
        $filter = $kpi->filter($request);
        $baris = $kpi->hitung($filter, 'prodi');
        $fakultasProdi = ProgramStudi::with('fakultas')->get()->keyBy('id_prodi');

        $fmt = fn ($v, int $d = 2) => $v === null ? '' : number_format((float) $v, $d, ',', '');

        return response()->streamDownload(function () use ($baris, $fakultasProdi, $fmt) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Fakultas', 'Program Studi', 'Mahasiswa', 'Aktif', 'Lulus Tepat Waktu', 'Putus Studi',
                'Persen Lulus', 'Persen Putus', 'IP Rata-rata', 'Persen Lulus MK', 'Kehadiran (%)',
                'UKT Lunas (%)', 'Dosen', 'Mahasiswa per Dosen',
            ], ';');
            foreach ($baris as $r) {
                $prodi = $fakultasProdi->get($r['kunci']);
                fputcsv($out, [
                    $prodi && $prodi->fakultas ? $prodi->fakultas->nama_fakultas : '',
                    $r['label'], $r['mahasiswa'], $r['aktif'], $r['lulus'], $r['putus'],
                    $fmt($r['pct_lulus']), $fmt($r['pct_putus']), $fmt($r['ip']), $fmt($r['pct_lulus_mk']),
                    $fmt($r['kehadiran']), $fmt($r['pct_ukt']), $r['dosen'], $fmt($r['rasio'], 1),
                ], ';');
            }
            fclose($out);
        }, 'kpi_program_studi.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
