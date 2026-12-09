<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Services\KpiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    /** Daftar mahasiswa (hanya baca) dengan pencarian NIM dan filter. */
    public function index(Request $request, KpiService $kpi)
    {
        $filter = $kpi->filter($request);
        $status = (string) $request->query('status', '');
        $cari = trim((string) $request->query('cari', ''));

        $ipMahasiswa = DB::table('nilai_semester')
            ->selectRaw('nim, AVG(ip_semester) AS ip')
            ->groupBy('nim');

        $data = DB::table('mahasiswa as m')
            ->join('program_studi as p', 'p.id_prodi', '=', 'm.id_prodi')
            ->join('fakultas as fk', 'fk.id_fakultas', '=', 'p.id_fakultas')
            ->leftJoinSub($ipMahasiswa, 'ipm', 'ipm.nim', '=', 'm.nim')
            ->leftJoin('pembayaran_ukt as u', 'u.nim', '=', 'm.nim')
            ->select('m.nim', 'm.angkatan', 'm.status_studi', 'p.nama_prodi', 'fk.nama_fakultas', 'ipm.ip', 'u.status_lunas')
            ->when($cari !== '', fn ($q) => $q->where('m.nim', 'like', $cari . '%'))
            ->when($filter['angkatan'] !== null, fn ($q) => $q->where('m.angkatan', $filter['angkatan']))
            ->when($filter['fakultas'] !== null, fn ($q) => $q->where('p.id_fakultas', $filter['fakultas']))
            ->when($filter['prodi'] !== null, fn ($q) => $q->where('p.id_prodi', $filter['prodi']))
            ->when(in_array($status, ['Aktif', 'Lulus', 'Putus Studi'], true), fn ($q) => $q->where('m.status_studi', $status))
            ->orderBy('m.nim')
            ->paginate(20)
            ->withQueryString();

        return view('mahasiswa.index', [
            'filter' => $filter,
            'opsi'   => $kpi->opsi(),
            'status' => $status,
            'cari'   => $cari,
            'data'   => $data,
        ]);
    }

    /** Detail satu mahasiswa: profil, nilai per semester, presensi, dan UKT. */
    public function show(string $nim)
    {
        $mhs = Mahasiswa::with(['prodi.fakultas', 'jalurMasuk', 'dosenWali', 'pembayaranUkt'])->findOrFail($nim);

        $semester = DB::table('nilai_semester as ns')
            ->leftJoin('presensi as pr', function ($join) {
                $join->on('pr.nim', '=', 'ns.nim')->on('pr.semester_ke', '=', 'ns.semester_ke');
            })
            ->where('ns.nim', $nim)
            ->orderBy('ns.semester_ke')
            ->select('ns.*', 'pr.pertemuan_total', 'pr.pertemuan_hadir', 'pr.persen_hadir')
            ->get();

        return view('mahasiswa.show', ['mhs' => $mhs, 'semester' => $semester]);
    }
}
