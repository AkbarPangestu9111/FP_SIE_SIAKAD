@extends('layouts.app')
@section('judul', 'What-If Analysis')

@section('isi')
    <div class="card kartu mb-4"><div class="card-body row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label small mb-1" for="f-fakultas">Cakupan fakultas</label>
            <select class="form-select form-select-sm" id="f-fakultas">
                <option value="">Seluruh fakultas</option>
                @foreach ($opsi['fakultas'] as $fk)
                    <option value="{{ $fk->id_fakultas }}">{{ $fk->nama_fakultas }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label small mb-1" for="f-prodi">Cakupan program studi</label>
            <select class="form-select form-select-sm" id="f-prodi">
                <option value="">Seluruh program studi</option>
                @foreach ($opsi['prodi'] as $pr)
                    <option value="{{ $pr->id_prodi }}" data-fakultas="{{ $pr->id_fakultas }}">{{ $pr->nama_prodi }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 small text-muted">Perhitungan memakai data pada basis data OLTP.</div>
    </div></div>

    <ul class="nav nav-pills mb-3" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-kuota" type="button">Kuota penerimaan</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-dosen" type="button">Penambahan dosen</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-beban" type="button">Batas mata kuliah per semester</button></li>
    </ul>

    <div class="tab-content">
        {{-- Skenario 1 --}}
        <div class="tab-pane fade show active" id="tab-kuota">
            <div class="card kartu mb-3"><div class="card-body row g-3 align-items-center">
                <div class="col-md-6">
                    <label class="form-label small mb-1" for="in-persen">Perubahan kuota mahasiswa baru: <strong id="lb-persen">10</strong>%</label>
                    <input type="range" class="form-range" id="in-persen" min="-50" max="100" step="5" value="10">
                </div>
                <div class="col-md-4">
                    <label class="form-label small mb-1" for="in-angkatan-dasar">Angkatan dasar</label>
                    <select class="form-select form-select-sm" id="in-angkatan-dasar">
                        @foreach ($opsi['angkatan'] as $a)
                            <option value="{{ $a }}" @selected($a == $angkatanTerbaru)>{{ $a }}/{{ $a + 1 }}</option>
                        @endforeach
                    </select>
                </div>
            </div></div>
            <div id="hasil-kuota"></div>
        </div>

        {{-- Skenario 2 --}}
        <div class="tab-pane fade" id="tab-dosen">
            <div class="card kartu mb-3"><div class="card-body row g-3 align-items-center">
                <div class="col-md-6">
                    <label class="form-label small mb-1" for="in-tambahan">Tambahan dosen: <strong id="lb-tambahan">10</strong> dosen</label>
                    <input type="range" class="form-range" id="in-tambahan" min="0" max="200" step="1" value="10">
                </div>
                <div class="col-md-4">
                    <label class="form-label small mb-1" for="in-target">Target rasio (mahasiswa per dosen)</label>
                    <input type="number" class="form-control form-control-sm" id="in-target" min="5" max="60" step="1" value="20">
                </div>
            </div></div>
            <div id="hasil-dosen"></div>
        </div>

        {{-- Skenario 3 --}}
        <div class="tab-pane fade" id="tab-beban">
            <div class="card kartu mb-3"><div class="card-body row g-3 align-items-center">
                <div class="col-md-6">
                    <label class="form-label small mb-1" for="in-batas">Batas mata kuliah per semester: <strong id="lb-batas">6</strong> mata kuliah</label>
                    <input type="range" class="form-range" id="in-batas" min="2" max="24" step="1" value="6">
                </div>
            </div></div>
            <div id="hasil-beban"></div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const urlHitung = @json(route('whatif.hitung'));
    const grafik = {};
    const fakEl = document.getElementById('f-fakultas');
    const prodiEl = document.getElementById('f-prodi');

    function fmt(nilai, desimal) {
        if (nilai === null || nilai === undefined) { return '-'; }
        return Number(nilai).toLocaleString('id-ID', { minimumFractionDigits: desimal, maximumFractionDigits: desimal });
    }

    function tampilkan(idHasil, d) {
        const wadah = document.getElementById(idHasil);
        if (!d.tabel || d.tabel.length === 0) {
            wadah.innerHTML = '<div class="alert alert-warning">' + d.asumsi + '</div>';
            return;
        }
        let html = '<div class="row g-3"><div class="col-lg-7"><div class="card kartu h-100"><div class="card-body">'
            + '<h2 class="h6">' + d.judul + '</h2>'
            + '<table class="table table-sm tabel-data align-middle"><thead class="table-light"><tr>'
            + '<th>Indikator</th><th class="text-end">Kondisi saat ini</th><th class="text-end">Skenario</th><th class="text-end">Selisih</th></tr></thead><tbody>';
        d.tabel.forEach(function (r) {
            const selisih = (r.awal === null || r.skenario === null) ? null : r.skenario - r.awal;
            const tanda = selisih !== null && selisih > 0 ? '+' : '';
            const satuan = r.satuan ? ' ' + r.satuan : '';
            html += '<tr><td>' + r.indikator + '</td>'
                + '<td class="text-end">' + fmt(r.awal, r.desimal) + satuan + '</td>'
                + '<td class="text-end"><strong>' + fmt(r.skenario, r.desimal) + satuan + '</strong></td>'
                + '<td class="text-end">' + (selisih === null ? '-' : tanda + fmt(selisih, r.desimal)) + '</td></tr>';
        });
        html += '</tbody></table><p class="small text-muted mb-0">' + d.asumsi + '</p></div></div></div>'
            + '<div class="col-lg-5"><div class="card kartu h-100"><div class="card-body">'
            + '<h2 class="h6">' + d.chart.judul + '</h2><div class="chart-box"><canvas id="cv-' + idHasil + '"></canvas></div></div></div></div></div>';

        if (d.kelompok && d.kelompok.length) {
            html += '<div class="card kartu mt-3"><div class="card-body"><h2 class="h6">Kelompok beban mata kuliah (data acuan)</h2>'
                + '<div class="table-responsive"><table class="table table-sm tabel-data mb-0"><thead class="table-light"><tr>'
                + '<th>MK per semester</th><th class="text-end">Mahasiswa</th><th class="text-end">IP rata-rata</th>'
                + '<th class="text-end">Lulus (%)</th><th class="text-end">Putus (%)</th><th>Keterangan</th></tr></thead><tbody>';
            d.kelompok.forEach(function (g) {
                const ket = (g.terdampak ? 'Di atas batas' : '') + (g.andal ? '' : (g.terdampak ? '; ' : '') + 'sampel kecil');
                html += '<tr' + (g.terdampak ? ' class="table-warning"' : '') + '><td>' + g.beban + '</td>'
                    + '<td class="text-end">' + fmt(g.n, 0) + '</td><td class="text-end">' + fmt(g.ip, 2) + '</td>'
                    + '<td class="text-end">' + fmt(g.lulus, 1) + '</td><td class="text-end">' + fmt(g.putus, 1) + '</td>'
                    + '<td>' + ket + '</td></tr>';
            });
            html += '</tbody></table></div></div></div>';
        }
        wadah.innerHTML = html;

        if (grafik[idHasil]) { grafik[idHasil].destroy(); }
        grafik[idHasil] = new Chart(document.getElementById('cv-' + idHasil), {
            type: 'bar',
            data: {
                labels: d.chart.labels,
                datasets: [
                    { label: 'Kondisi saat ini', data: d.chart.awal, backgroundColor: '#6c757d' },
                    { label: 'Skenario', data: d.chart.skenario, backgroundColor: '#0d6efd' }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
        });
    }

    async function hitung(skenario, idHasil, parameter) {
        const q = new URLSearchParams(Object.assign({ skenario: skenario, fakultas: fakEl.value, prodi: prodiEl.value }, parameter));
        try {
            const r = await fetch(urlHitung + '?' + q.toString(), { headers: { 'Accept': 'application/json' } });
            tampilkan(idHasil, await r.json());
        } catch (e) {
            document.getElementById(idHasil).innerHTML = '<div class="alert alert-danger">Perhitungan gagal dijalankan.</div>';
        }
    }

    function jalankanSemua() {
        hitung('kuota', 'hasil-kuota', { persen: document.getElementById('in-persen').value, angkatan_dasar: document.getElementById('in-angkatan-dasar').value });
        hitung('dosen', 'hasil-dosen', { tambahan: document.getElementById('in-tambahan').value, target: document.getElementById('in-target').value });
        hitung('beban', 'hasil-beban', { batas: document.getElementById('in-batas').value });
    }

    function tunda(fn, ms) {
        let t;
        return function () { clearTimeout(t); t = setTimeout(fn, ms); };
    }
    const ulang = tunda(jalankanSemua, 250);

    [['in-persen', 'lb-persen'], ['in-tambahan', 'lb-tambahan'], ['in-batas', 'lb-batas']].forEach(function (p) {
        document.getElementById(p[0]).addEventListener('input', function () {
            document.getElementById(p[1]).textContent = this.value;
            ulang();
        });
    });
    ['in-angkatan-dasar', 'in-target'].forEach(function (id) { document.getElementById(id).addEventListener('input', ulang); });
    fakEl.addEventListener('change', ulang);
    prodiEl.addEventListener('change', ulang);

    jalankanSemua();
</script>
@endpush
