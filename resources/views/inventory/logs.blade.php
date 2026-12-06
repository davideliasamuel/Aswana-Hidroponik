@extends('layouts.app')

@section('title', 'Mutasi Stok - Aswana Hidroponik')
@section('screen', 'Mutasi Stok')
@section('back', route('inventory.index'))

@section('content')
@include('inventory._styles')

<div class="inv">
    <div class="inv-grid">
        <div class="inv-stat in"><small>Masuk Bulan Ini</small><b>{{ $summary['in_month'] }}</b></div>
        <div class="inv-stat out"><small>Keluar Bulan Ini</small><b>{{ $summary['out_month'] }}</b></div>
        <div class="inv-stat low"><small>Item Stok Minim</small><b>{{ $summary['low_stock'] }}</b></div>
    </div>

    <form action="{{ route('inventory.logs.store') }}" method="POST" class="inv-form">
        @csrf
        <h2>Catat Stok Masuk / Keluar</h2>

        <div class="inv-field">
            <label>Item</label>
            <select name="inventory_item_id" class="@error('inventory_item_id') is-bad @enderror" required>
                <option value="">-- Pilih item --</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" @selected(old('inventory_item_id') == $item->id)>
                        {{ $item->name }} (stok: {{ $item->stock }} {{ $item->unit }})
                    </option>
                @endforeach
            </select>
            @error('inventory_item_id') <div class="inv-err">{{ $message }}</div> @enderror
        </div>

        <div class="inv-two">
            <div class="inv-field">
                <label>Tipe</label>
                <select name="type" required>
                    <option value="in"  @selected(old('type') === 'in')>Masuk</option>
                    <option value="out" @selected(old('type') === 'out')>Keluar</option>
                </select>
            </div>
            <div class="inv-field">
                <label>Jumlah</label>
                <input type="number" name="quantity" min="1" value="{{ old('quantity') }}"
                       class="@error('quantity') is-bad @enderror" required>
                @error('quantity') <div class="inv-err">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="inv-field">
            <label>Catatan</label>
            <input type="text" name="note" value="{{ old('note') }}">
        </div>

        <button type="submit" class="inv-btn primary block">Simpan Mutasi</button>
    </form>

    @forelse($logs as $log)
        <div class="inv-card">
            <div class="inv-row">
                <div>
                    <p class="inv-name">{{ $log->item->name ?? '-' }}</p>
                    <div class="inv-sku">{{ $log->created_at->format('d/m/Y H:i') }} &middot; {{ $log->user->name ?? '-' }}</div>
                </div>
                <div class="inv-stock">
                    <b>{{ $log->type === 'in' ? '+' : '-' }}{{ $log->quantity }}</b>
                    @if($log->type === 'in')
                        <span class="inv-badge in">Masuk</span>
                    @else
                        <span class="inv-badge out">Keluar</span>
                    @endif
                </div>
            </div>
            @if($log->note)
                <div class="inv-meta"><span>{{ $log->note }}</span></div>
            @endif
        </div>
    @empty
        <div class="inv-empty">Belum ada mutasi stok.</div>
    @endforelse

    @include('inventory._pager', ['paginator' => $logs])
</div>
@endsection