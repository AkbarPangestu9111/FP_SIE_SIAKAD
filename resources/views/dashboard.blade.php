@extends('layouts.app')
@section('judul', 'Dashboard Eksekutif Akademik')

@section('isi')
    @include('partials.filter', ['pakaiAngkatan' => true])

    @php

        $k = $ringkas;

    @endphp
    @include('partials.kpi')

    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card kartu h-100"><div class="card-body">
                <h2 class="h6">Tren per tahun akademik (angkatan)</h2>
                <div class="chart-box"><canvas id="chartTren"></canvas></div>
            </div></div>
        </div>
        <div class="col-lg-4">
            <div class="card kartu h-100"><div class="card-body">
                <h2 class="h6">Status studi</h2>
                <div class="chart-box"><canvas id="chartStatus"></canvas></div>
            </div></div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card kartu h-100"><div class="card-body">
                <h2 class="h6">Perbandingan fakultas: lulus tepat waktu dan putus studi (%)</h2>
                <div class="chart-box"><canvas id="chartFakultas"></canvas></div>
            </div></div>
        </div>
        <div class="col-lg-6">
            <div class="card kartu h-100"><div class="card-body">
                <h2 class="h6">Perbandingan fakultas: IP rata-rata</h2>
                <div class="chart-box"><canvas id="chartIp"></canvas></div>
            </div></div>
        </div>
    </div>

    <div class="card kartu mb-4"><div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h6 mb-0">Ringkasan per fakultas</h2>
            <a class="btn btn-outline-primary btn-sm" href="{{ route('export.kpi', array_filter($filter)) }}">Unduh KPI per program studi (CSV)</a>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover tabel-data align-middle mb-0">
                <thead class="table-light"><tr>
                    <th>Fakultas</th><th class="text-end">Mahasiswa</th><th class="text-end">Aktif</th>
                    <th class="text-end">Lulus (%)</th><th class="text-end">Putus (%)</th><th class="text-end">IP</th>
                    <th class="text-end">Kehadiran</th><th class="text-end">UKT lunas</th><th class="text-end">Mhs/dosen</th>
                </tr></thead>
                <tbody>
                @foreach ($perFakultas as $r)
                    <tr>
                        <td><a href="{{ route('drilldown', ['fakultas' => $r['kunci']]) }}">{{ $r['label'] }}</a></td>
                        <td class="text-end">{{ \App\Support\Format::angka($r['mahasiswa']) }}</td>
                        <td class="text-end">{{ \App\Support\Format::angka($r['aktif']) }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($r['pct_lulus']) }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($r['pct_putus']) }}</td>
                        <td class="text-end">{{ \App\Support\Format::angka($r['ip'], 2) }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($r['kehadiran']) }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($r['pct_ukt']) }}</td>
                        <td class="text-end">{{ \App\Support\Format::angka($r['rasio'], 1) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div></div>
@endsection

@push('scripts')
<script>
    const tren = @json($tren);
    const fak = @json($perFakultas);
    const ringkas = @json($ringkas);

    new Chart(document.getElementById('chartTren'), {
        type: 'line',
        data: {
            labels: tren.map(r => r.label),
            datasets: [
                { label: 'Lulus tepat waktu (%)', data: tren.map(r => r.pct_lulus), tension: .3 },
                { label: 'Putus studi (%)', data: tren.map(r => r.pct_putus), tension: .3 },
                { label: 'UKT lunas (%)', data: tren.map(r => r.pct_ukt), tension: .3 },
                { label: 'Kelulusan MK (%)', data: tren.map(r => r.pct_lulus_mk), tension: .3 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' } } } }
    });

    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: ['Aktif', 'Lulus tepat waktu', 'Putus studi'],
            datasets: [{ data: [ringkas.aktif, ringkas.lulus, ringkas.putus], backgroundColor: ['#0d6efd', '#198754', '#dc3545'] }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('chartFakultas'), {
        type: 'bar',
        data: {
            labels: fak.map(r => r.label),
            datasets: [
                { label: 'Lulus tepat waktu (%)', data: fak.map(r => r.pct_lulus), backgroundColor: '#198754' },
                { label: 'Putus studi (%)', data: fak.map(r => r.pct_putus), backgroundColor: '#dc3545' }
            ]
        },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, scales: { x: { beginAtZero: true, max: 100 } } }
    });

    new Chart(document.getElementById('chartIp'), {
        type: 'bar',
        data: {
            labels: fak.map(r => r.label),
            datasets: [{ label: 'IP rata-rata', data: fak.map(r => r.ip), backgroundColor: '#0dcaf0' }]
        },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, scales: { x: { beginAtZero: true, max: 4 } } }
    });
</script>
@endpush
