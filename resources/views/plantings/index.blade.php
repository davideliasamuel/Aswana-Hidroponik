@extends('layouts.app')

@section('title', 'Input Data Baru - Aswana Hidroponik')
@section('screen', 'Input Data Baru')
@section('back', route('tables.index'))

@section('content')
    @php
        $varieties = [
            'Selada',
            'Selada Romaine',
            'Cesim',
            'Pakcoy',
            'Kangkung',
            'Bayam',
            'Sawi',
        ];

        $tersedia = $tables
            ->filter(fn ($table) => ($table->kapasitas_lubang - (int) ($table->total_ditanam ?? 0)) > 0)
            ->count();

        $selectedMeja = old('planting_table_id', request('meja'));
    @endphp

    @if ($tables->isEmpty())
        <div class="card empty">
            <span class="soft-icon" style="background: rgba(217,138,31,.12); color: var(--amber)">
                <x-icon name="sprout" />
            </span>
            <h3>Belum ada meja tanam</h3>
            <p>Tambahkan meja tanam terlebih dahulu sebelum mencatat budidaya.</p>
            <a href="{{ route('tables.create') }}" class="btn">
                <x-icon name="plus" />
                Tambah Meja
            </a>
        </div>
    @else
        <form action="{{ route('plantings.store') }}" method="POST" class="form-card">
            @csrf

            <div class="section-title">Input Meja Tanam</div>
            <div class="section-sub" style="margin-bottom: 14px">
                Integrasi bibit siap pindah ke instalasi hidroponik aktif
            </div>

            <div class="field">
                <label for="nama_tanaman">Nama Tanaman <span class="req">*</span></label>
                <div class="input-icon">
                    <x-icon name="sprout" />
                    <select id="nama_tanaman" name="nama_tanaman" required>
                        <option value="" disabled {{ old('nama_tanaman') ? '' : 'selected' }}>
                            Pilih variasi tanaman...
                        </option>
                        @foreach ($varieties as $nama)
                            <option value="{{ $nama }}" {{ old('nama_tanaman') === $nama ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('nama_tanaman')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <div class="row between" style="margin-bottom: 6px">
                    <label for="planting_table_id" style="margin: 0">
                        Meja Tanam <span class="req">*</span>
                    </label>
                    <span class="text-muted" style="font-size: 9.5px; font-weight: 600">
                        Tersedia {{ $tersedia }} Meja
                    </span>
                </div>
                <div class="input-icon">
                    <x-icon name="grid" />
                    <select id="planting_table_id" name="planting_table_id" required>
                        <option value="" disabled {{ $selectedMeja ? '' : 'selected' }}>
                            Pilih meja instalasi
                        </option>
                        @foreach ($tables as $table)
                            @php
                                $sisa = max(0, $table->kapasitas_lubang - (int) ($table->total_ditanam ?? 0));
                            @endphp
                            <option value="{{ $table->id }}" data-sisa="{{ $sisa }}"
                                data-kode="{{ $table->kode_meja }}"
                                {{ (string) $selectedMeja === (string) $table->id ? 'selected' : '' }}
                                {{ $sisa === 0 ? 'disabled' : '' }}>
                                {{ $table->kode_meja }} — {{ $sisa }} lubang tersedia
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('planting_table_id')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>

            <div class="capacity-box">
                <span>Kapasitas Maksimal:</span>
                <b id="kapasitas-info">0 Lubang Netpot</b>
            </div>

            <div class="field">
                <div class="row between" style="margin-bottom: 6px">
                    <label for="jumlah_tanam" style="margin: 0">
                        Jumlah Tanaman <span class="req">*</span>
                    </label>
                    <span class="text-muted" style="font-size: 9.5px; font-weight: 600">
                        Sesuai Netpot
                    </span>
                </div>
                <div class="input-suffix input-icon">
                    <x-icon name="grid" />
                    <input id="jumlah_tanam" type="number" name="jumlah_tanam"
                        value="{{ old('jumlah_tanam') }}" min="1" placeholder="Contoh: 150" required>
                    <span>Netpot</span>
                </div>
                <div class="hint-line">
                    <x-icon name="info" />
                    <span>Sesuai dengan batas sisa kapasitas meja saat ini</span>
                </div>
                @error('jumlah_tanam')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="tanggal_tanam">
                    Tanggal Tanam <span class="req">*</span>
                </label>
                <div class="input-icon">
                    <x-icon name="calendar" />
                    <input id="tanggal_tanam" type="date" name="tanggal_tanam"
                        value="{{ old('tanggal_tanam', now()->toDateString()) }}" required>
                </div>
                @error('tanggal_tanam')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="masa_tanam">
                    Masa Tanam <span class="text-muted" style="font-weight: 600">(opsional)</span>
                </label>
                <div class="input-suffix input-icon">
                    <x-icon name="clock" />
                    <input id="masa_tanam" type="number" name="masa_tanam"
                        value="{{ old('masa_tanam') }}" min="1" max="365" placeholder="Contoh: 40">
                    <span>Hari</span>
                </div>
                <div class="hint-line">
                    <x-icon name="calendar" />
                    <span id="panen-preview">Estimasi panen: -</span>
                </div>
                @error('masa_tanam')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn block">Simpan Data Tanam</button>
        </form>
    @endif

    <div class="section-label">
        <x-icon name="clock" />
        Riwayat Terbaru
    </div>

    @if ($plantings->isEmpty())
        <div class="card empty">
            <span class="soft-icon" style="background: rgba(107,127,114,.12); color: var(--muted)">
                <x-icon name="sprout" />
            </span>
            <h3>Belum ada catatan tanam</h3>
            <p>Gunakan formulir di atas untuk mencatat siklus tanam pertama.</p>
        </div>
    @else
        <div class="history-card">
            @foreach ($plantings as $planting)
                @php
                    $created = $planting->created_at;
                    $when = $created?->isToday()
                        ? 'Hari ini'
                        : ($created?->isYesterday() ? 'Kemarin' : $created?->translatedFormat('d M Y'));
                @endphp

                <div class="history-row">
                    <span class="history-icon">
                        <x-icon name="sprout" />
                    </span>
                    <div class="history-meta">
                        <b>
                            {{ $planting->plantingTable?->kode_meja ?? '—' }}
                            • {{ $planting->nama_tanaman }}
                        </b>
                        <small>
                            {{ number_format($planting->jumlah_tanam, 0, ',', '.') }} tanaman
                            • {{ $when }} {{ $created?->format('H:i') }} WIB
                        </small>
                        <small style="display: block; margin-top: 2px">
                            Estimasi panen:
                            {{ $planting->tanggal_panen?->translatedFormat('d M Y') ?? 'belum diisi' }}
                        </small>
                    </div>
                    @if ($planting->status === 'panen')
                        <span class="pill green">Sudah Panen</span>
                    @else
                        <span class="pill green">Tersimpan</span>
                    @endif
                </div>

                <div class="history-actions">
                    <form action="{{ route('plantings.destroy', $planting) }}" method="POST"
                        onsubmit="return confirm('Hapus catatan tanam ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="danger">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        const meja = document.getElementById('planting_table_id');
        const jumlah = document.getElementById('jumlah_tanam');
        const kapasitasInfo = document.getElementById('kapasitas-info');
        const masaTanam = document.getElementById('masa_tanam');
        const tanggalTanam = document.getElementById('tanggal_tanam');
        const panenPreview = document.getElementById('panen-preview');
        const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        const syncMeja = () => {
            if (!meja) return;

            const option = meja.selectedOptions[0];
            const sisa = parseInt(option?.dataset.sisa ?? '0', 10);

            kapasitasInfo.textContent = sisa + ' Lubang Netpot';

            if (jumlah) {
                jumlah.max = sisa;
            }
        };

        const syncPanenPreview = () => {
            if (!masaTanam || !tanggalTanam || !panenPreview) return;

            const hari = parseInt(masaTanam.value, 10);

            if (!hari || hari < 1 || !tanggalTanam.value) {
                panenPreview.textContent = 'Estimasi panen: -';
                return;
            }

            const panen = new Date(tanggalTanam.value + 'T00:00:00');
            panen.setDate(panen.getDate() + hari);

            panenPreview.textContent = 'Estimasi panen: ' + panen.getDate() + ' ' +
                bulan[panen.getMonth()] + ' ' + panen.getFullYear();
        };

        meja?.addEventListener('change', syncMeja);
        masaTanam?.addEventListener('input', syncPanenPreview);
        tanggalTanam?.addEventListener('change', syncPanenPreview);

        syncMeja();
        syncPanenPreview();
    </script>
@endpush
