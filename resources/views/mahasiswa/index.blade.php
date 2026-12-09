@extends('layouts.app')
@section('judul', 'Data Mahasiswa (basis data OLTP)')

@section('isi')
    <form method="GET" action="{{ url()->current() }}" class="card kartu mb-4">
        <div class="card-body row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label small mb-1" for="cari">NIM diawali</label>
                <input type="text" class="form-control form-control-sm" name="cari" id="cari" value="{{ $cari }}" placeholder="mis. 2021">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1" for="f-angkatan">Tahun akademik</label>
                <select class="form-select form-select-sm" name="angkatan" id="f-angkatan">
                    <option value="">Semua</option>
                    @foreach ($opsi['angkatan'] as $a)
                        <option value="{{ $a }}" @selected((string) ($filter['angkatan'] ?? '') === (string) $a)>{{ $a }}/{{ $a + 1 }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1" for="f-fakultas">Fakultas</label>
                <select class="form-select form-select-sm" name="fakultas" id="f-fakultas">
                    <option value="">Semua</option>
                    @foreach ($opsi['fakultas'] as $fk)
                        <option value="{{ $fk->id_fakultas }}" @selected((string) ($filter['fakultas'] ?? '') === (string) $fk->id_fakultas)>{{ $fk->nama_fakultas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1" for="f-prodi">Program studi</label>
                <select class="form-select form-select-sm" name="prodi" id="f-prodi">
                    <option value="">Semua</option>
                    @foreach ($opsi['prodi'] as $pr)
                        <option value="{{ $pr->id_prodi }}" data-fakultas="{{ $pr->id_fakultas }}" @selected((string) ($filter['prodi'] ?? '') === (string) $pr->id_prodi)>{{ $pr->nama_prodi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <label class="form-label small mb-1" for="status">Status</label>
                <select class="form-select form-select-sm" name="status" id="status">
                    <option value="">Semua</option>
                    @foreach (['Aktif', 'Lulus', 'Putus Studi'] as $s)
                        <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary btn-sm flex-fill" type="submit">Cari</button>
                <a class="btn btn-outline-secondary btn-sm" href="{{ url()->current() }}">Reset</a>
            </div>
        </div>
    </form>

    <div class="card kartu"><div class="card-body">
        <p class="small text-muted">{{ \App\Support\Format::angka($data->total()) }} mahasiswa ditemukan. Data bersifat hanya baca.</p>
        <div class="table-responsive">
            <table class="table table-sm table-hover tabel-data align-middle">
                <thead class="table-light"><tr>
                    <th>NIM</th><th>Program studi</th><th>Fakultas</th><th class="text-end">Angkatan</th>
                    <th>Status</th><th class="text-end">IP rata-rata</th><th>UKT</th>
                </tr></thead>
                <tbody>
                @forelse ($data as $r)
                    <tr>
                        <td><a href="{{ route('mahasiswa.show', $r->nim) }}">{{ $r->nim }}</a></td>
                        <td>{{ $r->nama_prodi }}</td>
                        <td>{{ $r->nama_fakultas }}</td>
                        <td class="text-end">{{ $r->angkatan }}</td>
                        <td>
                            @php
                                $warna = ['Aktif' => 'primary', 'Lulus' => 'success', 'Putus Studi' => 'danger'][$r->status_studi] ?? 'secondary';
                            @endphp
                            <span class="badge text-bg-{{ $warna }}">{{ $r->status_studi }}</span>
                        </td>
                        <td class="text-end">{{ \App\Support\Format::angka($r->ip, 2) }}</td>
                        <td>{{ $r->status_lunas === null ? '-' : ((int) $r->status_lunas === 1 ? 'Lunas' : 'Belum lunas') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Tidak ada data yang sesuai.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $data->links('pagination::bootstrap-5') }}
    </div></div>
@endsection
