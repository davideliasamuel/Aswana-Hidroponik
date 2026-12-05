@extends('layouts.app')

@section('title', 'Meja Tanam - Aswana Hidroponik')
@section('page', 'Meja Tanam')

@section('fab')
    <a href="{{ route('plantings.index') }}" class="fab" aria-label="Input Data Baru">
        <x-icon name="plus" />
    </a>
@endsection

@section('content')
    <div class="row" style="margin-bottom: 14px">
        <span class="chip active">
            Semua Meja
            <span class="count">{{ $tables->count() }}</span>
        </span>
        <div class="spacer"></div>
        <a href="{{ route('tables.create') }}" class="btn sm">
            <x-icon name="plus" />
            Tambah Meja
        </a>
    </div>

    @if ($tables->isEmpty())
        <div class="card empty">
            <span class="soft-icon" style="background: rgba(107,127,114,.12); color: var(--muted)">
                <x-icon name="sprout" />
            </span>
            <h3>Belum ada meja tanam</h3>
            <p>Tambahkan meja tanam untuk mulai memantau siklus tanaman hidroponik.</p>
            <a href="{{ route('tables.create') }}" class="btn">
                <x-icon name="plus" />
                Tambah Meja
            </a>
        </div>
    @else
        @foreach ($tables as $table)
            @php
                $active = $table->plantings->first();
                $terpakai = (int) ($table->total_ditanam ?? 0);
                $kapasitas = (int) $table->kapasitas_lubang;
            @endphp

            <div class="table-card">
                <div class="table-top">
                    <div style="min-width: 0">
                        <div class="table-code">{{ $table->kode_meja }}</div>
                        <div class="table-desc">{{ $table->keterangan ?: 'Deskripsi Lubang' }}</div>
                    </div>
                </div>

                <div class="plant-box">
                    @if ($active)
                        <div class="plant-head">
                            <span class="soft-icon"
                                style="width: 30px; height: 30px; border-radius: 9px; background: #fff; color: var(--green700)">
                                <x-icon name="sprout" />
                            </span>
                            <div style="flex: 1; min-width: 0">
                                <div class="plant-name">{{ $active->nama_tanaman }}</div>
                                <div class="plant-qty">
                                    {{ number_format($active->jumlah_tanam, 0, ',', '.') }} netpot
                                </div>
                            </div>
                        </div>

                        <div class="plant-dates">
                            <x-icon name="calendar" />
                            <span>Tanam {{ $active->tanggal_tanam->translatedFormat('d M Y') }}</span>
                        </div>
                    @else
                        <div class="row between">
                            <div>
                                <div class="plant-name" style="font-size: 11.5px; color: var(--muted)">
                                    Belum ada tanaman
                                </div>
                                <div class="plant-qty">
                                    {{ number_format($terpakai, 0, ',', '.') }} /
                                    {{ number_format($kapasitas, 0, ',', '.') }} lubang terpakai
                                </div>
                            </div>
                            <a href="{{ route('plantings.index') }}" class="btn soft xs">Catat Tanam</a>
                        </div>
                    @endif
                </div>

                <div class="table-actions">
                    <span class="muted">
                        {{ number_format($terpakai, 0, ',', '.') }} /
                        {{ number_format($kapasitas, 0, ',', '.') }} lubang
                    </span>
                    <div class="spacer"></div>
                    <a href="{{ route('tables.edit', $table) }}" class="pill line">Edit</a>
                    <form action="{{ route('tables.destroy', $table) }}" method="POST"
                        onsubmit="return confirm('Hapus meja {{ $table->kode_meja }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="pill red" style="border: 0; cursor: pointer">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    @endif
@endsection
