@php
    $isEdit = isset($item);
    $input  = 'w-full rounded border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500';
@endphp

<div class="space-y-4">
    <div>
        <label class="mb-1 block text-sm font-medium">Nama Item</label>
        <input type="text" name="name" value="{{ old('name', $item->name ?? '') }}" required
               class="{{ $input }} @error('name') border-red-500 @else border-slate-300 @enderror">
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">SKU</label>
            <input type="text" name="sku" value="{{ old('sku', $item->sku ?? '') }}" required
                   class="{{ $input }} @error('sku') border-red-500 @else border-slate-300 @enderror">
            @error('sku') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Satuan</label>
            <input type="text" name="unit" value="{{ old('unit', $item->unit ?? '') }}"
                   placeholder="pcs, kg, liter" required
                   class="{{ $input }} @error('unit') border-red-500 @else border-slate-300 @enderror">
            @error('unit') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        @unless($isEdit)
        <div>
            <label class="mb-1 block text-sm font-medium">Stok Awal</label>
            <input type="number" name="stock" min="0" value="{{ old('stock', 0) }}" required
                   class="{{ $input }} @error('stock') border-red-500 @else border-slate-300 @enderror">
            @error('stock') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        @endunless
        <div>
            <label class="mb-1 block text-sm font-medium">Batas Stok Minimum</label>
            <input type="number" name="min_stock" min="0" value="{{ old('min_stock', $item->min_stock ?? 0) }}" required
                   class="{{ $input }} @error('min_stock') border-red-500 @else border-slate-300 @enderror">
            @error('min_stock') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">Deskripsi</label>
        <textarea name="description" rows="3" class="{{ $input }} border-slate-300">{{ old('description', $item->description ?? '') }}</textarea>
    </div>

    <div class="flex gap-2 pt-2">
        <button type="submit"
                class="rounded bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
            Simpan
        </button>
        <a href="{{ route('inventory.index') }}"
           class="rounded border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            Batal
        </a>
    </div>
</div>