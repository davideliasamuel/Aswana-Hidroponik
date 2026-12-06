<?php

namespace App\Http\Controllers;

use App\Models\PlantingTable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlantingTableController extends Controller
{
    public function index()
    {
        $tables = PlantingTable::with([
            'plantings' => fn ($query) => $query
                ->where('status', 'aktif')
                ->orderByDesc('tanggal_tanam')
                ->orderByDesc('id'),
        ])
            ->withSum(
                ['plantings as total_ditanam' => fn ($query) => $query->where('status', 'aktif')],
                'jumlah_tanam'
            )
            ->orderBy('kode_meja')
            ->get();

        $totalKapasitas = $tables->sum('kapasitas_lubang');
        $totalDitanam = $tables->sum('total_ditanam');
        $totalSisa = max(0, $totalKapasitas - $totalDitanam);

        return view('tables.index', compact(
            'tables',
            'totalKapasitas',
            'totalDitanam',
            'totalSisa'
        ));
    }

    public function create()
    {
        return view('tables.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'kode_meja' => PlantingTable::formatKodeMeja($request->input('kode_meja')),
        ]);

        $validated = $request->validate([
            'kode_meja' => ['required', 'string', 'max:50', 'unique:planting_tables,kode_meja'],
            'kapasitas_lubang' => ['required', 'integer', 'min:1', 'max:100000'],
            'keterangan' => ['nullable', 'string', 'max:100'],
        ], [
            'kode_meja.required' => 'Kode meja wajib diisi.',
            'kode_meja.unique' => 'Kode meja sudah digunakan.',
            'kapasitas_lubang.required' => 'Kapasitas lubang wajib diisi.',
            'kapasitas_lubang.integer' => 'Kapasitas lubang harus berupa angka.',
            'kapasitas_lubang.min' => 'Kapasitas lubang minimal 1.',
        ]);

        $table = PlantingTable::create($validated);

        return redirect()
            ->route('plantings.index', ['meja' => $table->id])
            ->with('success', "Meja {$table->kode_meja} berhasil ditambahkan. Lanjut isi data tanam.");
    }

    public function edit(PlantingTable $table)
    {
        return view('tables.edit', compact('table'));
    }

    public function update(Request $request, PlantingTable $table)
    {
        $request->merge([
            'kode_meja' => PlantingTable::formatKodeMeja($request->input('kode_meja')),
        ]);

        $validated = $request->validate([
            'kode_meja' => [
                'required',
                'string',
                'max:50',
                Rule::unique('planting_tables', 'kode_meja')->ignore($table->id),
            ],
            'kapasitas_lubang' => ['required', 'integer', 'min:1', 'max:100000'],
            'keterangan' => ['nullable', 'string', 'max:100'],
        ], [
            'kode_meja.required' => 'Kode meja wajib diisi.',
            'kode_meja.unique' => 'Kode meja sudah digunakan.',
            'kapasitas_lubang.required' => 'Kapasitas lubang wajib diisi.',
            'kapasitas_lubang.min' => 'Kapasitas lubang minimal 1.',
        ]);

        $totalDitanam = (int) $table->plantingsAktif()->sum('jumlah_tanam');

        if ($validated['kapasitas_lubang'] < $totalDitanam) {
            return back()
                ->withErrors([
                    'kapasitas_lubang' => "Kapasitas tidak boleh lebih kecil dari jumlah tanaman aktif ({$totalDitanam} lubang).",
                ])
                ->withInput();
        }

        $table->update($validated);

        return redirect()->route('tables.index')
            ->with('success', 'Data meja tanam berhasil diperbarui.');
    }

    public function destroy(PlantingTable $table)
    {
        $totalDitanam = (int) $table->plantingsAktif()->sum('jumlah_tanam');

        if ($totalDitanam > 0) {
            return back()->with(
                'error',
                "Meja {$table->kode_meja} masih memiliki {$totalDitanam} tanaman aktif. Panen atau hapus catatan tanam terlebih dahulu."
            );
        }

        $table->delete();

        return redirect()->route('tables.index')
            ->with('success', 'Meja tanam berhasil dihapus.');
    }
}
