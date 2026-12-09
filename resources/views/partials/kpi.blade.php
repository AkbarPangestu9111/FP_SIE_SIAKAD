{{-- Delapan KPI SIE akademik; variabel $k berisi satu baris hasil KpiService::hitung() --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card kpi-card h-100"><div class="card-body">
            <div class="judul">Mahasiswa aktif</div>
            <div class="nilai">{{ \App\Support\Format::angka($k['aktif']) }}</div>
            <div class="small text-muted">dari {{ \App\Support\Format::angka($k['mahasiswa']) }} mahasiswa</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card kpi-card biru-muda h-100"><div class="card-body">
            <div class="judul">IP rata-rata</div>
            <div class="nilai">{{ \App\Support\Format::angka($k['ip'], 2) }}</div>
            <div class="small text-muted">skala 0 - 4, per semester</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card kpi-card hijau h-100"><div class="card-body">
            <div class="judul">Lulus tepat waktu</div>
            <div class="nilai">{{ \App\Support\Format::persen($k['pct_lulus']) }}</div>
            <div class="small text-muted">{{ \App\Support\Format::angka($k['lulus']) }} mahasiswa</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card kpi-card merah h-100"><div class="card-body">
            <div class="judul">Angka putus studi</div>
            <div class="nilai">{{ \App\Support\Format::persen($k['pct_putus']) }}</div>
            <div class="small text-muted">{{ \App\Support\Format::angka($k['putus']) }} mahasiswa</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card kpi-card kuning h-100"><div class="card-body">
            <div class="judul">Rasio dosen : mahasiswa</div>
            <div class="nilai">{{ $k['rasio'] !== null ? '1 : ' . \App\Support\Format::angka($k['rasio'], 1) : '-' }}</div>
            <div class="small text-muted">{{ \App\Support\Format::angka($k['dosen']) }} dosen (tanpa filter angkatan)</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card kpi-card ungu h-100"><div class="card-body">
            <div class="judul">Tingkat kehadiran</div>
            <div class="nilai">{{ \App\Support\Format::persen($k['kehadiran']) }}</div>
            <div class="small text-muted">pertemuan hadir / total</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card kpi-card h-100"><div class="card-body">
            <div class="judul">Kelulusan mata kuliah</div>
            <div class="nilai">{{ \App\Support\Format::persen($k['pct_lulus_mk']) }}</div>
            <div class="small text-muted">MK lulus / MK diambil</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card kpi-card hijau h-100"><div class="card-body">
            <div class="judul">Pembayaran UKT lunas</div>
            <div class="nilai">{{ \App\Support\Format::persen($k['pct_ukt']) }}</div>
            <div class="small text-muted">status lunas</div>
        </div></div>
    </div>
</div>
