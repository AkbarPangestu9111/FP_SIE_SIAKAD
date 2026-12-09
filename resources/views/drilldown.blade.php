@extends('layouts.app')
@section('judul', 'Drill-down: Universitas, Fakultas, Program Studi, Angkatan')

@section('isi')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('drilldown') }}">Universitas</a></li>
            @if ($fakultas)
                <li class="breadcrumb-item {{ $prodi ? '' : 'active' }}">
                    @if ($prodi)
                        <a href="{{ route('drilldown', ['fakultas' => $fakultas->id_fakultas]) }}">{{ $fakultas->nama_fakultas }}</a>
                    @else
                        {{ $fakultas->nama_fakultas }}
                    @endif
                </li>
            @endif
            @if ($prodi)
                <li class="breadcrumb-item active">{{ $prodi->nama_prodi }}</li>
            @endif
        </ol>
    </nav>

    @php

        $k = $ringkas;

    @endphp
    @include('partials.kpi')

    <div class="card kartu mb-4"><div class="card-body">
        <h2 class="h6">
            @if ($level === 'fakultas') Per fakultas (pilih fakultas untuk melihat program studi)
            @elseif ($level === 'prodi') Per program studi pada {{ $fakultas->nama_fakultas }}
            @else Per angkatan pada {{ $prodi->nama_prodi }}
            @endif
        </h2>
        <div class="chart-box"><canvas id="chartLevel"></canvas></div>
    </div></div>

    <div class="card kartu mb-4"><div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover tabel-data align-middle mb-0">
                <thead class="table-light"><tr>
                    <th>{{ $level === 'fakultas' ? 'Fakultas' : ($level === 'prodi' ? 'Program studi' : 'Tahun akademik') }}</th>
                    <th class="text-end">Mahasiswa</th><th class="text-end">Aktif</th><th class="text-end">Lulus (%)</th>
                    <th class="text-end">Putus (%)</th><th class="text-end">IP</th><th class="text-end">Kehadiran</th>
                    <th class="text-end">Kelulusan MK</th><th class="text-end">UKT lunas</th>
                    @if ($level !== 'angkatan')<th class="text-end">Mhs/dosen</th>@endif
                </tr></thead>
                <tbody>
                @foreach ($baris as $r)
                    <tr>
                        <td>
                            @if ($level === 'fakultas')
                                <a href="{{ route('drilldown', ['fakultas' => $r['kunci']]) }}">{{ $r['label'] }}</a>
                            @elseif ($level === 'prodi')
                                <a href="{{ route('drilldown', ['fakultas' => $filter['fakultas'], 'prodi' => $r['kunci']]) }}">{{ $r['label'] }}</a>
                            @else
                                <a href="{{ route('mahasiswa.index', ['prodi' => $filter['prodi'], 'angkatan' => $r['kunci']]) }}">{{ $r['label'] }}</a>
                            @endif
                        </td>
                        <td class="text-end">{{ \App\Support\Format::angka($r['mahasiswa']) }}</td>
                        <td class="text-end">{{ \App\Support\Format::angka($r['aktif']) }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($r['pct_lulus']) }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($r['pct_putus']) }}</td>
                        <td class="text-end">{{ \App\Support\Format::angka($r['ip'], 2) }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($r['kehadiran']) }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($r['pct_lulus_mk']) }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($r['pct_ukt']) }}</td>
                        @if ($level !== 'angkatan')<td class="text-end">{{ \App\Support\Format::angka($r['rasio'], 1) }}</td>@endif
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @if ($level === 'angkatan')
            <p class="small text-muted mt-2 mb-0">Pilih tahun akademik untuk melihat daftar mahasiswa. Data per mata kuliah tidak tersedia pada basis data ini.</p>
        @endif
    </div></div>
@endsection

@push('scripts')
<script>
    const baris = @json($baris);
    new Chart(document.getElementById('chartLevel'), {
        type: 'bar',
        data: {
            labels: baris.map(r => r.label),
            datasets: [
                { label: 'Lulus tepat waktu (%)', data: baris.map(r => r.pct_lulus), backgroundColor: '#198754' },
                { label: 'Putus studi (%)', data: baris.map(r => r.pct_putus), backgroundColor: '#dc3545' },
                { label: 'UKT lunas (%)', data: baris.map(r => r.pct_ukt), backgroundColor: '#0d6efd' }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, max: 100 } } }
    });
</script>
@endpush
