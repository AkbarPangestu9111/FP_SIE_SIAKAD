@extends('layouts.app')

@section('content')
<div class="card card-custom p-4">
    <h3 class="fw-bold mb-4"><i class="fas fa-plus text-primary"></i> Tambah Data Staging</h3>
    
    <form action="{{ route('staging.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tahun</label>
                <input type="number" name="tahun" class="form-control" value="{{ date('Y') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Kode Wilayah (Opsional)</label>
                <input type="text" name="kode_wilayah" class="form-control" placeholder="Cth: 3174">
            </div>
            
            <!-- DROPDOWN PROVINSI -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Provinsi</label>
                <select name="provinsi" class="form-select" required>
                    <option value="">-- Pilih Provinsi --</option>
                    @foreach($provinsis as $prov)
                        <option value="{{ $prov }}">{{ $prov }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Kabupaten/Kota</label>
                <input type="text" name="kabupaten" class="form-control" placeholder="Ketik nama kabupaten..." required>
            </div>

            <!-- DROPDOWN KELOMPOK -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Kelompok Pangan</label>
                <select name="kelompok" class="form-select" required>
                    <option value="">-- Pilih Kelompok Pangan --</option>
                    @foreach($kelompoks as $kel)
                        <option value="{{ $kel }}">{{ $kel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Komoditas</label>
                <input type="text" name="komoditas" class="form-control" placeholder="Cth: Beras, Jagung..." required>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Nilai Konsumsi (kg/kapita/tahun)</label>
                <input type="number" step="0.01" name="nilai_clean" class="form-control" placeholder="Cth: 79.5" required>
                <small class="text-muted">Masukkan angka jumlah konsumsi pangan.</small>
            </div>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Data</button>
            <a href="{{ route('staging.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection