<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PlantingTable;
use App\Models\TablePlanting;
use Illuminate\Http\JsonResponse;

class PlantingApiController extends Controller
{
    public function tables(): JsonResponse
    {
        $tables = PlantingTable::withSum(
            ['plantings as total_ditanam' => fn ($query) => $query->where('status', 'aktif')],
            'jumlah_tanam'
        )->orderBy('kode_meja')->get()->map(function (PlantingTable $table) {
            $totalDitanam = (int) ($table->total_ditanam ?? 0);

            return [
                'id' => $table->id,
                'kode_meja' => $table->kode_meja,
                'kapasitas_lubang' => $table->kapasitas_lubang,
                'total_ditanam' => $totalDitanam,
                'sisa_lubang' => max(0, $table->kapasitas_lubang - $totalDitanam),
                'keterangan' => $table->keterangan,
                'created_at' => $table->created_at?->toIso8601String(),
            ];
        });

        return response()->json([
            'status' => 'success',
            'total' => $tables->count(),
            'data' => $tables,
        ]);
    }

    public function table(int $id): JsonResponse
    {
        $table = PlantingTable::with('plantings')->find($id);

        if (! $table) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data meja tanam tidak ditemukan.',
            ], 404);
        }

        $totalDitanam = (int) $table->plantings->where('status', 'aktif')->sum('jumlah_tanam');

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $table->id,
                'kode_meja' => $table->kode_meja,
                'kapasitas_lubang' => $table->kapasitas_lubang,
                'total_ditanam' => $totalDitanam,
                'sisa_lubang' => max(0, $table->kapasitas_lubang - $totalDitanam),
                'keterangan' => $table->keterangan,
                'plantings' => $table->plantings->map(fn (TablePlanting $planting) => [
                    'id' => $planting->id,
                    'nama_tanaman' => $planting->nama_tanaman,
                    'jumlah_tanam' => $planting->jumlah_tanam,
                    'tanggal_tanam' => $planting->tanggal_tanam?->toDateString(),
                    'tanggal_panen' => $planting->tanggal_panen?->toDateString(),
                    'status' => $planting->status,
                ])->values(),
            ],
        ]);
    }

    public function plantings(): JsonResponse
    {
        $plantings = TablePlanting::with('plantingTable:id,kode_meja')
            ->orderByDesc('tanggal_tanam')
            ->orderByDesc('id')
            ->get()
            ->map(fn (TablePlanting $planting) => [
                'id' => $planting->id,
                'planting_table_id' => $planting->planting_table_id,
                'kode_meja' => $planting->plantingTable?->kode_meja,
                'nama_tanaman' => $planting->nama_tanaman,
                'jumlah_tanam' => $planting->jumlah_tanam,
                'tanggal_tanam' => $planting->tanggal_tanam?->toDateString(),
                'tanggal_panen' => $planting->tanggal_panen?->toDateString(),
                'status' => $planting->status,
            ]);

        return response()->json([
            'status' => 'success',
            'total' => $plantings->count(),
            'data' => $plantings,
        ]);
    }
}
