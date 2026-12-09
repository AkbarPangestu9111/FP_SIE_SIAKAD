@extends('layouts.app')
@section('judul', 'Detail Mahasiswa ' . $mhs->nim)

@section('isi')
    <p><a href="{{ url()->previous() === url()->current() ? route('mahasiswa.index') : url()->previous() }}">&larr; Kembali</a></p>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card kartu h-100"><div class="card-body">
                <h2 class="h6">Profil</h2>
                <dl class="row mb-0 small">
                    <dt class="col-5">NIM</dt><dd class="col-7">{{ $mhs->nim }}</dd>
                    <dt class="col-5">Program studi</dt><dd class="col-7">{{ $mhs->prodi->nama_prodi }}</dd>
                    <dt class="col-5">Fakultas</dt><dd class="col-7">{{ $mhs->prodi->fakultas->nama_fakultas }}</dd>
                    <dt class="col-5">Kelas</dt><dd class="col-7">{{ $mhs->prodi->kelas }}</dd>
                    <dt class="col-5">Angkatan</dt><dd class="col-7">{{ $mhs->angkatan }}/{{ $mhs->angkatan + 1 }}</dd>
                    <dt class="col-5">Jenis kelamin</dt><dd class="col-7">{{ $mhs->jenis_kelamin }}</dd>
                    <dt class="col-5">Usia saat masuk</dt><dd class="col-7">{{ $mhs->usia_masuk }} tahun</dd>
                    <dt class="col-5">Jalur masuk</dt><dd class="col-7">{{ $mhs->jalurMasuk->nama_jalur }}</dd>
                    <dt class="col-5">Dosen wali</dt><dd class="col-7">{{ $mhs->dosenWali->nama_dosen }}</dd>
                    <dt class="col-5">Penerima beasiswa</dt><dd class="col-7">{{ $mhs->penerima_beasiswa ? 'Ya' : 'Tidak' }}</dd>
                    <dt class="col-5">Status studi</dt><dd class="col-7">{{ $mhs->status_studi }}</dd>
                </dl>
            </div></div>
        </div>
        <div class="col-lg-6">
            <div class="card kartu h-100"><div class="card-body">
                <h2 class="h6">Pembayaran UKT</h2>
                @if ($mhs->pembayaranUkt)
                    <dl class="row mb-0 small">
                        <dt class="col-5">Tahun akademik</dt><dd class="col-7">{{ $mhs->pembayaranUkt->tahun_akademik }}</dd>
                        <dt class="col-5">Status</dt><dd class="col-7">{{ $mhs->pembayaranUkt->status_lunas ? 'Lunas' : 'Belum lunas' }}</dd>
                        <dt class="col-5">Debitur</dt><dd class="col-7">{{ $mhs->pembayaranUkt->status_debitur ? 'Ya' : 'Tidak' }}</dd>
                    </dl>
                @else
                    <p class="small text-muted mb-0">Data pembayaran tidak tersedia.</p>
                @endif
            </div></div>
        </div>
    </div>

    <div class="card kartu"><div class="card-body">
        <h2 class="h6">Nilai dan presensi per semester</h2>
        <div class="table-responsive">
            <table class="table table-sm tabel-data align-middle mb-0">
                <thead class="table-light"><tr>
                    <th>Semester</th><th>Tahun akademik</th><th class="text-end">MK diakui</th><th class="text-end">MK diambil</th>
                    <th class="text-end">MK dievaluasi</th><th class="text-end">MK lulus</th><th class="text-end">Tanpa evaluasi</th>
                    <th class="text-end">Nilai (0-20)</th><th class="text-end">IP</th><th class="text-end">Lulus MK</th>
                    <th class="text-end">Hadir / total</th><th class="text-end">Kehadiran</th>
                </tr></thead>
                <tbody>
                @foreach ($semester as $s)
                    <tr>
                        <td>{{ $s->semester_ke }} ({{ $s->jenis_semester }})</td>
                        <td>{{ $s->tahun_akademik }}</td>
                        <td class="text-end">{{ $s->mk_diakui }}</td>
                        <td class="text-end">{{ $s->mk_diambil }}</td>
                        <td class="text-end">{{ $s->mk_dievaluasi }}</td>
                        <td class="text-end">{{ $s->mk_lulus }}</td>
                        <td class="text-end">{{ $s->mk_tanpa_evaluasi }}</td>
                        <td class="text-end">{{ \App\Support\Format::angka($s->nilai_rata2, 2) }}</td>
                        <td class="text-end">{{ \App\Support\Format::angka($s->ip_semester, 2) }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($s->persen_lulus_mk) }}</td>
                        <td class="text-end">{{ $s->pertemuan_total === null ? '-' : $s->pertemuan_hadir . ' / ' . $s->pertemuan_total }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($s->persen_hadir) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div></div>
@endsection
