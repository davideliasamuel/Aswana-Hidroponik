@extends('layouts.app')

@section('title', 'Inventaris - Aswana Hidroponik')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold text-emerald-800">Inventaris</h1>
    <div class="flex gap-2">
        <a href="{{ route('inventory.logs') }}"
           class="rounded border border-emerald-600 bg-white px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50">
            Mutasi Stok
        </a>
        <a href="{{ route('inventory.create') }}"
           class="rounded bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
            + Tambah Item
        </a>
    </div>
</div>

@if($lowStockItems->count())
    <div class="mb-5 rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-800">
        <p class="mb-2 font-semibold">Peringatan stok minim</p>
        <div class="flex flex-wrap gap-2">
            @foreach($lowStockItems as $low)
                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                    {{ $low->name }} ({{ $low->stock }} {{ $low->unit }})
                </span>
            @endforeach
        </div>
    </div>
@endif

{{-- Ringkasan --}}
<div class="mb-6 grid grid-cols-2 gap-4 md:grid-cols-4">
    <div class="rounded-lg border border-emerald-100 bg-white p-4 shadow-sm">
        <p class="text-xs text-slate-500">Total Item</p>
        <p class="mt-1 text-2xl font-bold text-slate-800">{{ $summary['total_items'] }}</p>
    </div>
    <div class="rounded-lg border border-emerald-100 bg-white p-4 shadow-sm">
        <p class="text-xs text-slate-500">Stok Minim</p>
        <p class="mt-1 text-2xl font-bold text-red-600">{{ $summary['low_stock'] }}</p>
    </div>
    <div class="rounded-lg border border-emerald-100 bg-white p-4 shadow-sm">
        <p class="text-xs text-slate-500">Masuk Bulan Ini</p>
        <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $summary['in_month'] }}</p>
    </div>
    <div class="rounded-lg border border-emerald-100 bg-white p-4 shadow-sm">
        <p class="text-xs text-slate-500">Keluar Bulan Ini</p>
        <p class="mt-1 text-2xl font-bold text-amber-600">{{ $summary['out_month'] }}</p>
    </div>
</div>

{{-- Tabel --}}
<div class="overflow-x-auto rounded-lg border border-emerald-100 bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-emerald-50 text-left text-xs uppercase tracking-wide text-emerald-800">
            <tr>
                <th class="px-4 py-3">SKU</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Stok</th>
                <th class="px-4 py-3">Min</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($items as $item)
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-mono text-xs">{{ $item->sku }}</td>
                <td class="px-4 py-3 font-medium">{{ $item->name }}</td>
                <td class="px-4 py-3">{{ $item->stock }} {{ $item->unit }}</td>
                <td class="px-4 py-3">{{ $item->min_stock }}</td>
                <td class="px-4 py-3">
                    @if($item->stock <= $item->min_stock)
                        <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">Stok Minim</span>
                    @else
                        <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Aman</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('inventory.edit', $item) }}"
                           class="rounded bg-amber-500 px-3 py-1 text-xs font-semibold text-white hover:bg-amber-600">Edit</a>
                        <form action="{{ route('inventory.destroy', $item) }}" method="POST"
                              onsubmit="return confirm('Hapus item ini beserta riwayat mutasinya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="rounded bg-red-500 px-3 py-1 text-xs font-semibold text-white hover:bg-red-600">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $items->links() }}</div>
@endsection