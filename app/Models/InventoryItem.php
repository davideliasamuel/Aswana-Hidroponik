<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'unit',
        'stock',
        'min_stock',
        'description',
    ];

    public function logs()
    {
        return $this->hasMany(InventoryLog::class);
    }

    // Item dengan stok di bawah atau sama dengan batas minimum
    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }
}