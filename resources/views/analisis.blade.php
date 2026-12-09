@extends('layouts.app')
@section('judul', 'Analisis Data TPS')

@section('isi')
    @include('partials.filter', ['pakaiAngkatan' => true])

    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="card kartu h-100"><div class="card-body">
                <h2 class="h6">Status studi per fakultas (jumlah mahasiswa)</h2>
                <div class="chart-box"><canvas id="chartStatusFak"></canvas></div>
            </div></div>
        </div>
        <div class="col-lg-5">
            <div class="card kartu h-100"><div class="card-body">
                <h2 class="h6">Sebaran IP semester</h2>
                <div class="chart-box"><canvas id="chartIp"></canvas></div>
                <p class="small text-muted mt-2 mb-0">IP semester = nilai rata-rata sumber (skala 0 - 20) &divide; 20 &times; 4. Semester tanpa mata kuliah lulus bernilai 0; semester tanpa mata kuliah diambil tidak dihitung.</p>
            </div></div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card kartu h-100"><div class="card-body">
                <h2 class="h6">Pembayaran UKT terhadap status studi</h2>
                <table class="table table-sm tabel-data align-middle">
                    <thead class="table-light"><tr><th>Kelompok</th><th class="text-end">Mahasiswa</th><th class="text-end">Lulus (%)</th><th class="text-end">Putus (%)</th></tr></thead>
                    <tbody>
                    @foreach ($ukt as $r)
                        <tr>
                            <td>{{ (int) $r['kelompok'] === 1 ? 'UKT lunas' : 'UKT belum lunas' }}</td>
                            <td class="text-end">{{ \App\Support\Format::angka($r['total']) }}</td>
                            <td class="text-end">{{ \App\Support\Format::persen($r['total'] > 0 ? $r['lulus'] / $r['total'] * 100 : null) }}</td>
                            <td class="text-end">{{ \App\Support\Format::persen($r['total'] > 0 ? $r['putus'] / $r['total'] * 100 : null) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="chart-box" style="height:220px"><canvas id="chartUkt"></canvas></div>
            </div></div>
        </div>
        <div class="col-lg-6">
            <div class="card kartu h-100"><div class="card-body">
                <h2 class="h6">Status beasiswa terhadap status studi</h2>
                <table class="table table-sm tabel-data align-middle">
                    <thead class="table-light"><tr><th>Kelompok</th><th class="text-end">Mahasiswa</th><th class="text-end">Lulus (%)</th><th class="text-end">Putus (%)</th></tr></thead>
                    <tbody>
                    @foreach ($beasiswa as $r)
                        <tr>
                            <td>{{ (int) $r['kelompok'] === 1 ? 'Penerima beasiswa' : 'Bukan penerima beasiswa' }}</td>
                            <td class="text-end">{{ \App\Support\Format::angka($r['total']) }}</td>
                            <td class="text-end">{{ \App\Support\Format::persen($r['total'] > 0 ? $r['lulus'] / $r['total'] * 100 : null) }}</td>
                            <td class="text-end">{{ \App\Support\Format::persen($r['total'] > 0 ? $r['putus'] / $r['total'] * 100 : null) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="chart-box" style="height:220px"><canvas id="chartBeasiswa"></canvas></div>
            </div></div>
        </div>
    </div>

    <div class="card kartu mb-4"><div class="card-body">
        <h2 class="h6">Sepuluh jalur masuk terbanyak</h2>
        <div class="table-responsive">
            <table class="table table-sm table-hover tabel-data align-middle mb-0">
                <thead class="table-light"><tr><th>Jalur masuk</th><th class="text-end">Mahasiswa</th><th class="text-end">Lulus (%)</th><th class="text-end">Putus (%)</th></tr></thead>
                <tbody>
                @foreach ($jalur as $r)
                    <tr>
                        <td>{{ $r['label'] }}</td>
                        <td class="text-end">{{ \App\Support\Format::angka($r['total']) }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($r['total'] > 0 ? $r['lulus'] / $r['total'] * 100 : null) }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($r['total'] > 0 ? $r['putus'] / $r['total'] * 100 : null) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div></div>

    <div class="card kartu mb-4"><div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
            <h2 class="h6 mb-0">Mahasiswa aktif berisiko (IP rata-rata di bawah batas)</h2>
            <form method="GET" action="{{ url()->current() }}" class="d-flex align-items-center gap-2">
                @foreach (['angkatan', 'fakultas', 'prodi'] as $nama)
                    @if ($filter[$nama] !== null)
                        <input type="hidden" name="{{ $nama }}" value="{{ $filter[$nama] }}">
                    @endif
                @endforeach
                <label class="small" for="batas_ip">Batas IP</label>
                <input type="number" step="0.1" min="0.5" max="4" class="form-control form-control-sm" style="width:80px"
                       name="batas_ip" id="batas_ip" value="{{ $batasIp }}">
                <button class="btn btn-outline-primary btn-sm" type="submit">Terapkan</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover tabel-data align-middle mb-0">
                <thead class="table-light"><tr>
                    <th>NIM</th><th>Program studi</th><th>Fakultas</th><th class="text-end">Angkatan</th>
                    <th class="text-end">IP rata-rata</th><th class="text-end">Kelulusan MK</th><th>UKT</th>
                </tr></thead>
                <tbody>
                @forelse ($berisiko as $r)
                    <tr>
                        <td><a href="{{ route('mahasiswa.show', $r['nim']) }}">{{ $r['nim'] }}</a></td>
                        <td>{{ $r['prodi'] }}</td>
                        <td>{{ $r['fakultas'] }}</td>
                        <td class="text-end">{{ $r['angkatan'] }}</td>
                        <td class="text-end">{{ \App\Support\Format::angka($r['ip'], 2) }}</td>
                        <td class="text-end">{{ \App\Support\Format::persen($r['mk_diambil'] > 0 ? $r['mk_lulus'] / $r['mk_diambil'] * 100 : null) }}</td>
                        <td>{!! (int) $r['ukt_lunas'] === 1 ? '<span class="badge text-bg-success">Lunas</span>' : '<span class="badge text-bg-danger">Belum lunas</span>' !!}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Tidak ada mahasiswa aktif dengan IP rata-rata di bawah {{ \App\Support\Format::angka($batasIp, 1) }}.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <p class="small text-muted mt-2 mb-0">Menampilkan paling banyak 20 mahasiswa dengan IP terendah.</p>
    </div></div>
@endsection

@push('scripts')
<script>
    const statusFak = @json($statusFak);
    const sebaranIp = @json($sebaranIp);
    const ukt = @json($ukt);
    const beasiswa = @json($beasiswa);

    function persenKelompok(data, kunci, labelYa, labelTidak) {
        return {
            labels: data.map(r => parseInt(r.kelompok, 10) === 1 ? labelYa : labelTidak),
            lulus: data.map(r => r.total > 0 ? +(r.lulus / r.total * 100).toFixed(1) : null),
            putus: data.map(r => r.total > 0 ? +(r.putus / r.total * 100).toFixed(1) : null)
        };
    }
    function grafikKelompok(id, d) {
        new Chart(document.getElementById(id), {
            type: 'bar',
            data: { labels: d.labels, datasets: [
                { label: 'Lulus tepat waktu (%)', data: d.lulus, backgroundColor: '#198754' },
                { label: 'Putus studi (%)', data: d.putus, backgroundColor: '#dc3545' }
            ] },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, max: 100 } } }
        });
    }

    new Chart(document.getElementById('chartStatusFak'), {
        type: 'bar',
        data: {
            labels: statusFak.map(r => r.label),
            datasets: [
                { label: 'Aktif', data: statusFak.map(r => +r.aktif), backgroundColor: '#0d6efd' },
                { label: 'Lulus tepat waktu', data: statusFak.map(r => +r.lulus), backgroundColor: '#198754' },
                { label: 'Putus studi', data: statusFak.map(r => +r.putus), backgroundColor: '#dc3545' }
            ]
        },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false,
            scales: { x: { stacked: true }, y: { stacked: true } } }
    });

    new Chart(document.getElementById('chartIp'), {
        type: 'bar',
        data: {
            labels: sebaranIp.map(r => r.label),
            datasets: [{ label: 'Jumlah semester', data: sebaranIp.map(r => r.jumlah), backgroundColor: '#0dcaf0' }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });

    grafikKelompok('chartUkt', persenKelompok(ukt, 'kelompok', 'UKT lunas', 'UKT belum lunas'));
    grafikKelompok('chartBeasiswa', persenKelompok(beasiswa, 'kelompok', 'Penerima beasiswa', 'Bukan penerima'));
</script>
@endpush
