<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'SIE Akademik') | SIE Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fa; }
        .navbar-brand small { font-weight: 400; opacity: .75; }
        .kpi-card { border: 0; border-left: 4px solid #0d6efd; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .kpi-card .nilai { font-size: 1.8rem; font-weight: 700; line-height: 1.1; }
        .kpi-card .judul { font-size: .8rem; text-transform: uppercase; letter-spacing: .04em; color: #6c757d; }
        .kpi-card.hijau { border-left-color: #198754; }
        .kpi-card.merah { border-left-color: #dc3545; }
        .kpi-card.kuning { border-left-color: #ffc107; }
        .kpi-card.biru-muda { border-left-color: #0dcaf0; }
        .kpi-card.ungu { border-left-color: #6f42c1; }
        .kartu { border: 0; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .chart-box { position: relative; height: 300px; }
        table.tabel-data th { white-space: nowrap; font-size: .85rem; }
        table.tabel-data td { font-size: .9rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-xl">
        <a class="navbar-brand" href="{{ route('dashboard') }}">SIE Akademik <small>data dummy</small></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="menu" class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('drilldown') ? 'active' : '' }}" href="{{ route('drilldown') }}">Drill-down</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('analisis') ? 'active' : '' }}" href="{{ route('analisis') }}">Analisis TPS</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('whatif') ? 'active' : '' }}" href="{{ route('whatif') }}">What-If</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a></li>
            </ul>
            <span class="navbar-text small">Basis data: {{ config('database.connections.mysql.database') }}</span>
        </div>
    </div>
</nav>

<main class="container-xl py-4">
    <h1 class="h4 mb-3">@yield('judul')</h1>
    @yield('isi')
</main>

<footer class="container-xl pb-4 small text-muted">
    Proyek Akhir Sistem Informasi Eksekutif &middot; Studi kasus SIE akademik &middot; Seluruh data berupa data dummy.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    // Dropdown program studi hanya menampilkan program studi pada fakultas yang dipilih
    (function () {
        var fak = document.getElementById('f-fakultas');
        var prodi = document.getElementById('f-prodi');
        if (!fak || !prodi) { return; }
        function sinkron() {
            var f = fak.value;
            Array.prototype.forEach.call(prodi.options, function (o) {
                if (!o.value) { return; }
                var sembunyi = f !== '' && o.getAttribute('data-fakultas') !== f;
                o.hidden = sembunyi;
                o.disabled = sembunyi;
            });
            var terpilih = prodi.options[prodi.selectedIndex];
            if (terpilih && terpilih.disabled) { prodi.value = ''; }
        }
        fak.addEventListener('change', sinkron);
        sinkron();
    })();
    Chart.defaults.font.family = 'system-ui, -apple-system, "Segoe UI", Roboto, sans-serif';
</script>
@stack('scripts')
</body>
</html>
