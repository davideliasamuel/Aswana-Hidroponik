@extends('layouts.app')

@section('title', 'Inventaris - Aswana Hidroponik')
@section('page', 'Inventaris')

@section('content')
@include('inventory._styles')

<div class="inv">
    <div class="inv-bar">
        <a href="{{ route('inventory.logs') }}" class="inv-btn">Mutasi Stok</a>
        <a href="{{ route('inventory.create') }}" class="inv-btn primary">+ Tambah Item</a>
    </div>

    <div class="inv-grid">
        <div class="inv-stat"><small>Total Item</small><b>{{ $summary['total_items'] }}</b></div>
        <div class="inv-stat low"><small>Stok Minim</small><b>{{ $summary['low_stock'] }}</b></div>
        <div class="inv-stat in"><small>Masuk Bulan Ini</small><b>{{ $summary['in_month'] }}</b></div>
        <div class="inv-stat out"><small>Keluar Bulan Ini</small><b>{{ $summary['out_month'] }}</b></div>
    </div>

    @if($lowStockItems->count())
        <div class="inv-warn">
            <strong>Peringatan stok minim</strong>
            @foreach($lowStockItems as $low)
                <span class="inv-chip">{{ $low->name }} ({{ $low->stock }} {{ $low->unit }})</span>
            @endforeach
        </div>
    @endif

    @forelse($items as $item)
        <div class="inv-card">
            <div class="inv-row">
                <div>
                    <p class="inv-name">{{ $item->name }}</p>
                    <div class="inv-sku">{{ $item->sku }}</div>
                </div>
                <div class="inv-stock">
                    <b>{{ $item->stock }}</b>
                    <small>{{ $item->unit }}</small>
                </div>
            </div>

            <div class="inv-meta">
                <span>Batas minimum: {{ $item->min_stock }} {{ $item->unit }}</span>
                @if($item->stock <= $item->min_stock)
                    <span class="inv-badge low">Stok Minim</span>
                @else
                    <span class="inv-badge ok">Aman</span>
                @endif
            </div>

            <div class="inv-actions">
                <a href="{{ route('inventory.edit', $item) }}" class="inv-btn warn">Edit</a>
                <form action="{{ route('inventory.destroy', $item) }}" method="POST"
                      onsubmit="return confirm('Hapus item ini beserta riwayat mutasinya?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inv-btn danger">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <div class="inv-empty">Belum ada item inventaris.</div>
    @endforelse

    @include('inventory._pager', ['paginator' => $items])
</div>
@endsection