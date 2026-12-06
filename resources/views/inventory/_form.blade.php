@php $isEdit = isset($item); @endphp

<div class="inv-field">
    <label>Nama Item</label>
    <input type="text" name="name" value="{{ old('name', $item->name ?? '') }}"
           class="@error('name') is-bad @enderror" required>
    @error('name') <div class="inv-err">{{ $message }}</div> @enderror
</div>

<div class="inv-two">
    <div class="inv-field">
        <label>SKU</label>
        <input type="text" name="sku" value="{{ old('sku', $item->sku ?? '') }}"
               class="@error('sku') is-bad @enderror" required>
        @error('sku') <div class="inv-err">{{ $message }}</div> @enderror
    </div>
    <div class="inv-field">
        <label>Satuan</label>
        <input type="text" name="unit" value="{{ old('unit', $item->unit ?? '') }}"
               placeholder="pcs, kg, liter" class="@error('unit') is-bad @enderror" required>
        @error('unit') <div class="inv-err">{{ $message }}</div> @enderror
    </div>
</div>

<div class="inv-two">
    @unless($isEdit)
    <div class="inv-field">
        <label>Stok Awal</label>
        <input type="number" name="stock" min="0" value="{{ old('stock', 0) }}"
               class="@error('stock') is-bad @enderror" required>
        @error('stock') <div class="inv-err">{{ $message }}</div> @enderror
    </div>
    @endunless
    <div class="inv-field">
        <label>Batas Stok Minimum</label>
        <input type="number" name="min_stock" min="0" value="{{ old('min_stock', $item->min_stock ?? 0) }}"
               class="@error('min_stock') is-bad @enderror" required>
        @error('min_stock') <div class="inv-err">{{ $message }}</div> @enderror
    </div>
</div>

<div class="inv-field">
    <label>Deskripsi</label>
    <textarea name="description" rows="3">{{ old('description', $item->description ?? '') }}</textarea>
</div>

<button type="submit" class="inv-btn primary block">Simpan</button>