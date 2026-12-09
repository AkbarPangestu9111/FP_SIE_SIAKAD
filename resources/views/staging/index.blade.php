@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-database text-primary"></i> Manajemen Data Staging (OLTP)</h2>
    <a href="{{ route('staging.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Data</a>
</div>

<div class="card card-custom p-4">
    <form action="{{ route('staging.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari Komoditas atau Kabupaten..." value="{{ $search }}">
            <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
        </div>
    </form>

    <table class="table table-hover table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>Batch ID</th><th>Tahun</th><th>Provinsi</th><th>Kabupaten</th><th>Komoditas</th><th>Nilai</th><th>Status</th><th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($staging as $row)
            <tr>
                <td><small>{{ $row->batch_id }}</small></td>
                <td>{{ $row->tahun }}</td>
                <td>{{ $row->provinsi }}</td>
                <td>{{ $row->kabupaten }}</td>
                <td>{{ $row->komoditas }}</td>
                <td>{{ number_format($row->nilai_clean, 2) }}</td>
                <td>
                    @if($row->status == 'loaded')
                        <span class="badge bg-success">Loaded</span>
                    @elseif($row->status == 'invalid')
                        <span class="badge bg-danger">Invalid</span>
                    @else
                        <span class="badge bg-warning text-dark">New</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('staging.edit', $row->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('staging.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(event)">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $staging->links('pagination::bootstrap-5') }}
</div>
@endsection

@push('scripts')
<script>
    function confirmDelete(event) {
        event.preventDefault();
        Swal.fire({
            title: 'Hapus Data?', text: "Data yang dihapus tidak bisa dikembalikan!", icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) { event.target.submit(); }
        });
    }
</script>
@endpush