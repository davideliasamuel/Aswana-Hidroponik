@extends('layouts.app')

@section('title', 'Informasi Meja Tanam - Aswana Hidroponik')
@section('screen', 'Informasi Meja Tanam')
@section('back', route('tables.index'))

@section('content')
    <div class="info-card">
        <div class="info-head">
            <span class="info-bar"></span>
            <b>Informasi Meja Tanam</b>
        </div>
        <p>Lengkapi informasi meja tanam yang akan digunakan untuk siklus budidaya hidroponik presisi.</p>
    </div>

    <form action="{{ route('tables.store') }}" method="POST">
        @csrf

        <div class="field">
            <label for="kode_meja">Nama Meja <span class="req">*</span></label>
            <input id="kode_meja" type="text" name="kode_meja" value="{{ old('kode_meja') }}"
                placeholder="Contoh: 1" autocomplete="off" required>
            <div class="hint-line">
                <x-icon name="info" />
                <span id="kode-preview">Akan disimpan sebagai: MEJA-01</span>
            </div>
            @error('kode_meja')
                <div class="err">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="kapasitas_lubang">Kapasitas (lubang) <span class="req">*</span></label>
            <input id="kapasitas_lubang" type="number" name="kapasitas_lubang"
                value="{{ old('kapasitas_lubang') }}" min="1" placeholder="Masukkan kapasitas lubang" required>
            @error('kapasitas_lubang')
                <div class="err">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="keterangan">
                Keterangan <span class="text-muted" style="font-weight: 600">(opsional)</span>
            </label>
            <textarea id="keterangan" name="keterangan" maxlength="100"
                placeholder="Masukkan keterangan (opsional)">{{ old('keterangan') }}</textarea>
            <div class="counter"><span id="ket-counter">0</span>/100</div>
            @error('keterangan')
                <div class="err">{{ $message }}</div>
            @enderror
        </div>

        <div class="note">
            <x-icon name="info" />
            <span>Kapasitas adalah jumlah total lubang netpot yang tersedia pada meja tanam.</span>
        </div>

        <div class="btn-row">
            <a href="{{ route('tables.index') }}" class="btn ghost">Batal</a>
            <button type="submit" class="btn">
                <x-icon name="check" />
                Simpan
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        const kodeMeja = document.getElementById('kode_meja');
        const kodePreview = document.getElementById('kode-preview');

        const formatKodeMeja = (value) => {
            const text = (value || '').trim();

            if (!text) {
                return '';
            }

            const digits = text.match(/\d+/g);

            if (digits) {
                return 'MEJA-' + String(parseInt(digits[digits.length - 1], 10)).padStart(2, '0');
            }

            const letters = text.replace(/^meja[\s\-_]*/i, '').replace(/[^a-z0-9]/gi, '').toUpperCase();

            return letters ? 'MEJA-' + letters : '';
        };

        const syncKodePreview = () => {
            const formatted = formatKodeMeja(kodeMeja.value);
            kodePreview.textContent = 'Akan disimpan sebagai: ' + (formatted || 'MEJA-01');
        };

        kodeMeja.addEventListener('input', syncKodePreview);

        kodeMeja.addEventListener('blur', () => {
            const formatted = formatKodeMeja(kodeMeja.value);

            if (formatted) {
                kodeMeja.value = formatted;
            }

            syncKodePreview();
        });

        syncKodePreview();

        const keterangan = document.getElementById('keterangan');
        const counter = document.getElementById('ket-counter');

        const updateCounter = () => {
            counter.textContent = keterangan.value.length;
        };

        keterangan.addEventListener('input', updateCounter);
        updateCounter();
    </script>
@endpush
