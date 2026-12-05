<?php

namespace App\Http\Controllers;

use App\Models\PlantingTable;
use App\Models\TablePlanting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TablePlantingController extends Controller
{
    public function index()
    {
        $tables = PlantingTable::withSum(
            ['plantings as total_ditanam' => fn ($query) => $query->where('status', 'aktif')],
            'jumlah_tanam'
        )->orderBy('kode_meja')->get();

        $plantings = TablePlanting::with('plantingTable')
            ->orderByDesc('tanggal_tanam')
            ->orderByDesc('id')
            ->get();

        $totalAktif = $plantings->where('status', 'aktif')->count();
        $totalPanen = $plantings->where('status', 'panen')->count();
        $totalTanamanAktif = (int) $plantings->where('status', 'aktif')->sum('jumlah_tanam');

        return view('plantings.index', compact(
            'tables',
            'plantings',
            'totalAktif',
            'totalPanen',
            'totalTanamanAktif'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'planting_table_id' => ['required', 'exists:planting_tables,id'],
            'nama_tanaman' => ['required', 'string', 'max:100'],
            'jumlah_tanam' => ['required', 'integer', 'min:1'],
            'tanggal_tanam' => ['required', 'date'],
            'masa_tanam' => ['nullable', 'integer', 'min:1', 'max:365'],
            'tanggal_panen' => ['nullable', 'date', 'after_or_equal:tanggal_tanam'],
        ], [
            'planting_table_id.required' => 'Pilih meja tanam terlebih dahulu.',
            'planting_table_id.exists' => 'Meja tanam tidak ditemukan.',
            'nama_tanaman.required' => 'Nama tanaman wajib diisi.',
            'jumlah_tanam.required' => 'Jumlah tanam wajib diisi.',
            'jumlah_tanam.min' => 'Jumlah tanam minimal 1.',
            'tanggal_tanam.required' => 'Tanggal tanam wajib diisi.',
            'masa_tanam.integer' => 'Masa tanam harus berupa angka hari.',
            'masa_tanam.min' => 'Masa tanam minimal 1 hari.',
            'masa_tanam.max' => 'Masa tanam maksimal 365 hari.',
            'tanggal_panen.after_or_equal' => 'Tanggal panen tidak boleh sebelum tanggal tanam.',
        ]);

        $tanggalPanen = $validated['tanggal_panen'] ?? null;

        if (! $tanggalPanen && ! empty($validated['masa_tanam'])) {
            $tanggalPanen = Carbon::parse($validated['tanggal_tanam'])
                ->addDays((int) $validated['masa_tanam'])
                ->toDateString();
        }

        $table = null;

        DB::transaction(function () use ($validated, &$table, $tanggalPanen) {
            $table = PlantingTable::whereKey($validated['planting_table_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $terpakai = (int) $table->plantingsAktif()->sum('jumlah_tanam');
            $sisa = max(0, $table->kapasitas_lubang - $terpakai);

            if ($validated['jumlah_tanam'] > $sisa) {
                throw ValidationException::withMessages([
                    'jumlah_tanam' => "Kapasitas {$table->kode_meja} tidak cukup. Sisa lubang saat ini: {$sisa}.",
                ]);
            }

            TablePlanting::create([
                'planting_table_id' => $table->id,
                'nama_tanaman' => $validated['nama_tanaman'],
                'jumlah_tanam' => $validated['jumlah_tanam'],
                'tanggal_tanam' => $validated['tanggal_tanam'],
                'tanggal_panen' => $tanggalPanen,
                'status' => 'aktif',
            ]);
        });

        return redirect()->route('tables.index')
            ->with('success', "Data tanam {$validated['nama_tanaman']} di {$table->kode_meja} berhasil disimpan.");
    }

    public function harvest(TablePlanting $planting)
    {
        if ($planting->status === 'panen') {
            return back()->with('error', 'Tanaman ini sudah tercatat panen.');
        }

        $planting->update([
            'status' => 'panen',
            'tanggal_panen' => now()->toDateString(),
        ]);

        return back()->with(
            'success',
            "Panen {$planting->nama_tanaman} di {$planting->plantingTable->kode_meja} berhasil dicatat."
        );
    }

    public function destroy(TablePlanting $planting)
    {
        $planting->delete();

        return back()->with('success', 'Catatan tanam berhasil dihapus.');
    }
}
