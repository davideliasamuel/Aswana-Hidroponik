<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TablePlanting extends Model
{
    protected $fillable = [
        'planting_table_id',
        'nama_tanaman',
        'jumlah_tanam',
        'tanggal_tanam',
        'tanggal_panen',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_tanam' => 'integer',
            'tanggal_tanam' => 'date',
            'tanggal_panen' => 'date',
        ];
    }

    public function plantingTable(): BelongsTo
    {
        return $this->belongsTo(PlantingTable::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'panen' ? 'Sudah Panen' : 'Aktif';
    }

    public function getUmurHariAttribute(): int
    {
        return max(0, (int) $this->tanggal_tanam->diffInDays(now()));
    }

    public function getProgressAttribute(): float
    {
        if (! $this->tanggal_tanam) {
            return 0;
        }

        $panen = $this->tanggal_panen ?? $this->tanggal_tanam->copy()->addDays(30);
        $siklus = max(1, (int) $this->tanggal_tanam->diffInDays($panen));
        $umur = max(0, (int) $this->tanggal_tanam->diffInDays(now()));

        return min(1, $umur / $siklus);
    }

    public function getStageAttribute(): string
    {
        return match (true) {
            $this->progress < 0.4 => 'semai',
            $this->progress < 0.8 => 'vegetatif',
            default => 'siap_panen',
        };
    }

    public function getStageLabelAttribute(): string
    {
        return match ($this->stage) {
            'semai' => 'Semai',
            'vegetatif' => 'Vegetatif',
            default => 'Siap Panen',
        };
    }

    public function getDaysToHarvestAttribute(): int
    {
        if (! $this->tanggal_panen) {
            return 0;
        }

        $hari = (int) now()->startOfDay()->diffInDays($this->tanggal_panen->copy()->startOfDay(), false);

        return max(0, $hari);
    }

    public function getEstimatedYieldAttribute(): float
    {
        return round($this->jumlah_tanam * 0.15, 1);
    }
}
