<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use App\Models\InventoryLog;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Kertas A4',        'sku' => 'ATK-001', 'unit' => 'rim',  'stock' => 50,  'min_stock' => 10],
            ['name' => 'Pulpen Hitam',     'sku' => 'ATK-002', 'unit' => 'pcs',  'stock' => 8,   'min_stock' => 20],
            ['name' => 'Tinta Printer',    'sku' => 'ATK-003', 'unit' => 'botol','stock' => 5,   'min_stock' => 5],
            ['name' => 'Beras',            'sku' => 'BHN-001', 'unit' => 'kg',   'stock' => 100, 'min_stock' => 25],
            ['name' => 'Gula Pasir',       'sku' => 'BHN-002', 'unit' => 'kg',   'stock' => 40,  'min_stock' => 15],
            ['name' => 'Minyak Goreng',    'sku' => 'BHN-003', 'unit' => 'liter','stock' => 12,  'min_stock' => 20],
        ];

        foreach ($items as $data) {
            $item = InventoryItem::create($data);

            InventoryLog::create([
                'inventory_item_id' => $item->id,
                'type'              => 'in',
                'quantity'          => $item->stock,
                'note'              => 'Stok awal (seeder)',
                'user_id'           => null,
            ]);
        }
    }
}