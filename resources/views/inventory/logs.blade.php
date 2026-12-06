@extends('layouts.app')

@section('title', 'Mutasi Stok - Aswana Hidroponik')

@section('content')
@php $input = 'w-full rounded border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500'; @endphp

<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold text-emerald-800">Mutasi Stok</h1>
    <a href="{{ route('inventory.index') }}"
       class="rounded border border-emerald-600 bg-white px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50">
        &larr; Kembali ke Inventaris
    </a>
</div>

{{-- Ringkasan --}}
<div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
    <div class="rounded-lg border border-emerald-100 bg-white p-4 shadow-sm">
        <p class="text-xs text-slate-500">Masuk Bulan Ini</p>
        <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $summary['in_month'] }}</p>
    </div>
    <div class="rounded-lg border border-emerald-100 bg-white p-4 shadow-sm">
        <p class="text-xs text-slate-500">Keluar Bulan Ini</p>
        <p class="mt-1 text-2xl font-bold text-amber-600">{{ $summary['out_month'] }}</p>
    </div>
    <div class="rounded-lg border border-emerald-100 bg-white p-4 shadow-sm">
        <p class="text-xs text-slate-500">Item Stok Minim</p>
        <p class="mt-1 text-2xl font-bold text-red-600">{{ $summary['low_stock'] }}</p>
    </div>
</div>

{{-- Form mutasi --}}
<div class="mb-6 rounded-lg border border-emerald-100 bg-white p-6 shadow-sm">
    <h2 class="mb-4 text-lg font-semibold text-slate-800">Catat Stok Masuk / Keluar</h2>

    <form action="{{ route('inventory.logs.store') }}" method="POST" class="grid gap-4 md:grid-cols-12">
        @csrf

        <div class="md:col-span-4">
            <label class="mb-1 block text-sm font-medium">Item</label>
            <select name="inventory_item_id" required
                    class="{{ $input }} @error('inventory_item_id') border-red-500 @else border-slate-300 @enderror">
                <option value="">-- Pilih item --</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" @selected(old('inventory_item_id') == $item->id)>
                        {{ $item->name }} (stok: {{ $item->stock }} {{ $item->unit }})
                    </option>
                @endforeach
            </select>
            @error('inventory_item_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label class="mb-1 block text-sm font-medium">Tipe</label>
            <select name="type" required class="{{ $input }} border-slate-300">
                <option value="in"  @selected(old('type') === 'in')>Masuk</option>
                <option value="out" @selected(old('type') === 'out')>Keluar</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="mb-1 block text-sm font-medium">Jumlah</label>
            <input type="number" name="quantity" min="1" value="{{ old('quantity') }}" required
                   class="{{ $input }} @error('quantity') border-red-500 @else border-slate-300 @enderror">
            @error('quantity') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-4">
            <label class="mb-1 block text-sm font-medium">Catatan</label>
            <input type="text" name="note" value="{{ old('note') }}" class="{{ $input }} border-slate-300">
        </div>

        <div class="md:col-span-12">
            <button type="submit"
                    class="rounded bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                Simpan Mutasi
            </button>
        </div>
    </form>
</div>

{{-- Riwayat --}}
<div class="overflow-x-auto rounded-lg border border-emerald-100 bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-emerald-50 text-left text-xs uppercase tracking-wide text-emerald-800">
            <tr>
                <th class="px-4 py-3">Waktu</th>
                <th class="px-4 py-3">Item</th>
                <th class="px-4 py-3">Tipe</th>
                <th class="px-4 py-3">Jumlah</th>
                <th class="px-4 py-3">Catatan</th>
                <th class="px-4 py-3">Oleh</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        @forelse($logs as $log)
            <tr class="hover:bg-slate-50">
                <td class="whitespace-nowrap px-4 py-3">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-4 py-3 font-medium">{{ $log->item->name ?? '-' }}</td>
                <td class="px-4 py-3">
                    @if($log->type === 'in')
                        <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Masuk</span>
                    @else
                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Keluar</span>
                    @endif
                </td>
                <td class="px-4 py-3">{{ $log->quantity }}</td>
                <td class="px-4 py-3">{{ $log->note ?? '-' }}</td>
                <td class="px-4 py-3">{{ $log->user->name ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada mutasi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $logs->links() }}</div>
@endsection