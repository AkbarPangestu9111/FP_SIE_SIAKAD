@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-cube text-primary"></i> OLAP Slice & Dice</h2>
</div>

<!-- Filter Panel -->
<div class="card card-custom p-4 mb-4">
    <form action="{{ route('slice_dice') }}" method="GET" class="row g-3 align-items-center">
        <div class="col-auto">
            <label class="col-form-label fw-bold">Slice Berdasarkan Tahun:</label>
        </div>
        <div class="col-md-3">
            <select name="tahun" class="form-select" onchange="this.form.submit()">
                @foreach($listTahun as $th)
                    <option value="{{ $th }}" {{ $tahun == $th ? 'selected' : '' }}>Tahun {{ $th }}</option>
                @endforeach
            </select>
        </div>
    </form>
</div>

<!-- Tab Navigation -->
<ul class="nav nav-tabs mb-3" id="olapTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-bold" id="chart-tab" data-bs-toggle="tab" data-bs-target="#chart-view" type="button" role="tab">
            <i class="fas fa-chart-bar"></i> Visualisasi Grafik
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold" id="table-tab" data-bs-toggle="tab" data-bs-target="#table-view" type="button" role="tab">
            <i class="fas fa-table"></i> Tabel Pivot (Detail Data)
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="olapTabContent">
    
    <!-- TAB 1: VISUALISASI GRAFIK -->
    <div class="tab-pane fade show active" id="chart-view" role="tabpanel">
        <div class="card card-custom p-4">
            <h5 class="mb-3">Dice: Konsumsi Per Provinsi Berdasarkan Komoditas (Tahun {{ $tahun }})</h5>
            <div style="position: relative; height: 500px; width: 100%;">
                <canvas id="olapChart"></canvas>
            </div>
        </div>
    </div>

    <!-- TAB 2: TABEL PIVOT -->
    <div class="tab-pane fade" id="table-view" role="tabpanel">
        <div class="card card-custom p-4">
            <h5 class="mb-3">Dice: Total Konsumsi per Komoditas (Baris) dan Provinsi (Kolom)</h5>
            <div class="table-responsive">
                <table class="table table-pivot">
                    <thead>
                        <tr>
                            <th class="row-header">Komoditas \ Provinsi</th>
                            @foreach($provinsis as $prov)
                                <th>{{ $prov }}</th>
                            @endforeach
                            <th class="bg-primary text-white">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($komoditasList as $kom)
                            <tr>
                                <td class="row-header">{{ $kom }}</td>
                                @php $rowTotal = 0; @endphp
                                @foreach($provinsis as $prov)
                                    @php 
                                        $val = $pivotData[$kom][$prov] ?? 0; 
                                        $rowTotal += $val;
                                    @endphp
                                    <td>{{ $val > 0 ? number_format($val, 0, ',', '.') : '-' }}</td>
                                @endforeach
                                <td class="fw-bold bg-light">{{ number_format($rowTotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Persiapkan Data dari PHP ke JS
    const provinsis = @json($provinsis);
    const komoditasList = @json($komoditasList);
    const pivotData = @json($pivotData);

    // Palet Warna untuk Komoditas
    const colors = ['#0d6efd', '#dc3545', '#ffc107', '#20c997', '#0dcaf0', '#6f42c1', '#fd7e14', '#198754'];

    // Bentuk Dataset untuk Chart.js (Stacked Bar)
    const datasets = komoditasList.map((kom, index) => {
        return {
            label: kom,
            data: provinsis.map(prov => {
                return pivotData[kom] && pivotData[kom][prov] ? pivotData[kom][prov] : 0;
            }),
            backgroundColor: colors[index % colors.length],
            borderWidth: 1
        };
    });

    // Render Chart
    const ctxOlap = document.getElementById('olapChart').getContext('2d');
    new Chart(ctxOlap, {
        type: 'bar',
        data: {
            labels: provinsis, // Sumbu X adalah Provinsi
            datasets: datasets // Stacked per Komoditas
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) { label += ': '; }
                            if (context.parsed.y !== null) {
                                label += new Intl.NumberFormat('id-ID').format(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: { stacked: true },
                y: { 
                    stacked: true, 
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) { return value.toLocaleString('id-ID'); }
                    }
                }
            }
        }
    });
</script>
@endpush