<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StagingKonsumsi;

class StagingController extends Controller
{
    public function index(Request $request) {
        $search = $request->input('search');
        $query = StagingKonsumsi::query();

        if ($search) {
            $query->where('komoditas', 'like', "%{$search}%")
                  ->orWhere('kabupaten', 'like', "%{$search}%");
        }

        $staging = $query->orderBy('id', 'desc')->paginate(20)->withQueryString();
        return view('staging.index', compact('staging', 'search'));
    }

      public function create() {
        // Ambil list provinsi unik dari tabel dimensi wilayah
        $provinsis = \Illuminate\Support\Facades\DB::connection('dw')
            ->table('dw_dim_wilayah')
            ->distinct()
            ->orderBy('provinsi')
            ->pluck('provinsi');

        // Ambil list kelompok dari tabel dimensi kelompok
        $kelompoks = \Illuminate\Support\Facades\DB::connection('dw')
            ->table('dw_dim_kelompok')
            ->orderBy('nama')
            ->pluck('nama');

        return view('staging.create', compact('provinsis', 'kelompoks'));
    }
    public function store(Request $request) {
        $request->validate([
            'tahun' => 'required|integer',
            'provinsi' => 'required|string',
            'kabupaten' => 'required|string',
            'komoditas' => 'required|string',
            'nilai_clean' => 'required|numeric',
        ]);

        StagingKonsumsi::create([
            'batch_id' => 'manual-input-' . date('YmdHis'),
            'tahun' => $request->tahun,
            'kode_wilayah' => $request->kode_wilayah ?? '0000',
            'provinsi' => $request->provinsi,
            'kabupaten' => $request->kabupaten,
            'kelompok' => $request->kelompok ?? 'Lainnya',
            'komoditas' => $request->komoditas,
            'nilai_raw' => $request->nilai_clean,
            'nilai_clean' => $request->nilai_clean,
            'status' => 'new'
        ]);

        return redirect()->route('staging.index')->with('success', 'Data staging berhasil ditambahkan!');
    }

    public function edit($id) {
        $staging = StagingKonsumsi::findOrFail($id);
        return view('staging.edit', compact('staging'));
    }

        public function update(Request $request, $id) {
        // Hapus validasi status
        $request->validate([
            'nilai_clean' => 'required|numeric',
        ]);

        $staging = StagingKonsumsi::findOrFail($id);
        
        // Hapus update status
        $staging->update([
            'nilai_clean' => $request->nilai_clean,
        ]);

        return redirect()->route('staging.index')->with('success', 'Nilai konsumsi berhasil diperbarui!');
    }
    public function destroy($id) {
        $staging = StagingKonsumsi::findOrFail($id);
        $staging->delete();
        return redirect()->route('staging.index')->with('success', 'Data staging berhasil dihapus!');
    }
}