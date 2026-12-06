<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\InventoryLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InventoryController extends Controller
{
    public function index()
    {
        $items = InventoryItem::orderBy('name')->paginate(10);

        $summary = [
            'total_items' => InventoryItem::count(),
            'low_stock'   => InventoryItem::lowStock()->count(),
            'in_month'    => InventoryLog::where('type', 'in')
                                ->whereMonth('created_at', now()->month)
                                ->whereYear('created_at', now()->year)
                                ->sum('quantity'),
            'out_month'   => InventoryLog::where('type', 'out')
                                ->whereMonth('created_at', now()->month)
                                ->whereYear('created_at', now()->year)
                                ->sum('quantity'),
        ];

        $lowStockItems = InventoryItem::lowStock()->get();

        return view('inventory.index', compact('items', 'summary', 'lowStockItems'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'sku'         => 'required|string|max:100|unique:inventory_items,sku',
            'unit'        => 'required|string|max:50',
            'stock'       => 'required|integer|min:0',
            'min_stock'   => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data) {
            $item = InventoryItem::create($data);

            // Catat stok awal sebagai mutasi masuk
            if ($item->stock > 0) {
                InventoryLog::create([
                    'inventory_item_id' => $item->id,
                    'type'              => 'in',
                    'quantity'          => $item->stock,
                    'note'              => 'Stok awal',
                    'user_id'           => auth()->id(),
                ]);
            }
        });

        return redirect()->route('inventory.index')
            ->with('success', 'Item inventaris berhasil ditambahkan.');
    }

    public function edit(InventoryItem $inventory)
    {
        return view('inventory.edit', ['item' => $inventory]);
    }

    public function update(Request $request, InventoryItem $inventory)
    {
        // Stok tidak diubah di sini, hanya lewat mutasi stok (logs)
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'sku'         => ['required', 'string', 'max:100',
                              Rule::unique('inventory_items', 'sku')->ignore($inventory->id)],
            'unit'        => 'required|string|max:50',
            'min_stock'   => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $inventory->update($data);

        return redirect()->route('inventory.index')
            ->with('success', 'Data item berhasil diperbarui.');
    }

    public function destroy(InventoryItem $inventory)
    {
        $inventory->delete(); // log ikut terhapus (cascadeOnDelete)

        return redirect()->route('inventory.index')
            ->with('success', 'Item inventaris berhasil dihapus.');
    }
}