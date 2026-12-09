@extends('layouts.app')

@section('content')
<div class="card card-custom p-4">
    <h3 class="fw-bold mb-4"><i class="fas fa-edit text-warning"></i> Edit Data Staging</h3>
    
    <form action="{{ route('staging.update', $staging->id) }}" method="POST">
        @csrf 
        @method('PUT')
        
        <div class="row">
            <!-- Field yang tidak boleh diubah (Disabled) -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Tahun</label>
                <input type="text" class="form-control" value="{{ $staging->tahun }}" disabled>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Komoditas</label>
                <input type="text" class="form-control" value="{{ $staging->komoditas }}" disabled>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Provinsi</label>
                <input type="text" class="form-control" value="{{ $staging->provinsi }}" disabled>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Kabupaten</label>
                <input type="text" class="form-control" value="{{ $staging->kabupaten }}" disabled>
            </div>

            <!-- Field yang bisa diubah -->
            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Nilai Konsumsi (Nilai Clean)</label>
                <input type="number" step="0.01" name="nilai_clean" class="form-control" value="{{ $staging->nilai_clean }}" required>
            </div>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Data</button>
            <a href="{{ route('staging.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection