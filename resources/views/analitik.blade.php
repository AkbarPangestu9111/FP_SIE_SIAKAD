@extends('layouts.app')

@section('content')
<h2 class="mb-4">Analitik Drill-Down</h2>

<div class="card card-custom p-3 mb-4">
    <form action="{{ route('analitik') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Filter Tahun</label>
            <select name="tahun" class="form-select">
                <option value="">Semua Tahun</option>
                @foreach($listTahun as $th)
                    <option value="{{ $th }}" {{ $tahun == $th ? 'selected' : '' }}>{{ $th }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Filter Provinsi</label>
            <select name="provinsi" class="form-select">
                <option value="">Semua Provinsi</option>
                @foreach($listProvinsi as $prov)
                    <option value="{{ $prov }}" {{ $provinsi == $prov ? 'selected' : '' }}>{{ $prov }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary w-100">Terapkan Filter</button>
        </div>
    </form>
</div>

<div class="card card-custom p-4">
    <table class="table table-bordered table-striped" id="analitikTable">
        <thead class="table-dark">
            <tr>
                <th>Tahun</th>
                <th>Provinsi</th>
                <th>Kabupaten/Kota</th>
                <th>Komoditas</th>
                <th>Level</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row->tahun }}</td>
                <td>{{ $row->provinsi }}</td>
                <td>{{ $row->kabupaten }}</td>
                <td>{{ $row->komoditas }}</td>
                <td><span class="badge bg-info text-dark">{{ $row->level_data }}</span></td>
                <td class="text-end">{{ number_format($row->nilai, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-3">{{ $data->links('pagination::bootstrap-5') }}</div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#analitikTable').DataTable({ "paging": false, "info": false, "searching": true, "order": [] });
    });
</script>
@endpush