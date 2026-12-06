<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlantingTable extends Model
{
    protected $fillable = [
        'kode_meja',
        'kapasitas_lubang',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas_lubang' => 'integer',
        ];
    }

    public function plantings(): HasMany
    {
        return $this->hasMany(TablePlanting::class);
    }

    public static function formatKodeMeja(?string $value): string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return '';
        }

        if (preg_match_all('/\d+/', $value, $matches) && $matches[0] !== []) {
            $number = (int) end($matches[0]);

            return 'MEJA-' . str_pad((string) $number, 2, '0', STR_PAD_LEFT);
        }

        $letters = preg_replace('/^meja[\s\-_]*/i', '', $value);
        $letters = preg_replace('/[^A-Za-z0-9]/', '', (string) $letters);

        return $letters !== '' ? 'MEJA-' . strtoupper($letters) : '';
    }

    public function plantingsAktif(): HasMany
    {
        return $this->hasMany(TablePlanting::class)->where('status', 'aktif');
    }

    public function getSisaLubangAttribute(): int
    {
        return max(0, $this->kapasitas_lubang - (int) ($this->total_ditanam ?? 0));
    }

    public function getTerpakaiPersenAttribute(): int
    {
        if ($this->kapasitas_lubang <= 0) {
            return 0;
        }

        return (int) round(($this->total_ditanam / $this->kapasitas_lubang) * 100);
    }
}
