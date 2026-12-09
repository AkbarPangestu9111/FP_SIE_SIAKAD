{{-- Filter cakupan: tahun akademik (angkatan), fakultas, dan program studi --}}
@php
    $pakaiAngkatan = $pakaiAngkatan ?? true;
@endphp
<form method="GET" action="{{ url()->current() }}" class="card kartu mb-4">
    <div class="card-body row g-3 align-items-end">
        @if ($pakaiAngkatan)
            <div class="col-md-3">
                <label class="form-label small mb-1" for="f-angkatan">Tahun akademik (angkatan)</label>
                <select class="form-select form-select-sm" name="angkatan" id="f-angkatan">
                    <option value="">Semua angkatan</option>
                    @foreach ($opsi['angkatan'] as $a)
                        <option value="{{ $a }}" @selected((string) ($filter['angkatan'] ?? '') === (string) $a)>{{ $a }}/{{ $a + 1 }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="col-md-3">
            <label class="form-label small mb-1" for="f-fakultas">Fakultas</label>
            <select class="form-select form-select-sm" name="fakultas" id="f-fakultas">
                <option value="">Semua fakultas</option>
                @foreach ($opsi['fakultas'] as $fk)
                    <option value="{{ $fk->id_fakultas }}" @selected((string) ($filter['fakultas'] ?? '') === (string) $fk->id_fakultas)>{{ $fk->nama_fakultas }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small mb-1" for="f-prodi">Program studi</label>
            <select class="form-select form-select-sm" name="prodi" id="f-prodi">
                <option value="">Semua program studi</option>
                @foreach ($opsi['prodi'] as $pr)
                    <option value="{{ $pr->id_prodi }}" data-fakultas="{{ $pr->id_fakultas }}" @selected((string) ($filter['prodi'] ?? '') === (string) $pr->id_prodi)>{{ $pr->nama_prodi }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary btn-sm flex-fill" type="submit">Terapkan</button>
            <a class="btn btn-outline-secondary btn-sm" href="{{ url()->current() }}">Reset</a>
        </div>
    </div>
</form>
