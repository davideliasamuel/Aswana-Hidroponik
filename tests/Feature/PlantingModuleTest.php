<?php

namespace Tests\Feature;

use App\Models\PlantingTable;
use App\Models\TablePlanting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PlantingModuleTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        return User::create([
            'name' => 'Tester Meja',
            'password' => 'password',
            'role' => 'owner',
        ]);
    }

    public function test_meja_tanam_bisa_dibuat_dan_diedit(): void
    {
        $user = $this->user();

        $response = $this->actingAs($user)->post(route('tables.store'), [
            'kode_meja' => 'MEJA-99',
            'kapasitas_lubang' => 200,
            'keterangan' => 'Meja pengujian',
        ]);

        $table = PlantingTable::where('kode_meja', 'MEJA-99')->firstOrFail();

        $response->assertRedirect(route('plantings.index', ['meja' => $table->id]));
        $this->assertSame(200, $table->kapasitas_lubang);

        $this->actingAs($user)->put(route('tables.update', $table->id), [
            'kode_meja' => 'MEJA-99',
            'kapasitas_lubang' => 250,
            'keterangan' => 'Kapasitas diperbarui',
        ])->assertRedirect(route('tables.index'));

        $this->assertSame(250, $table->fresh()->kapasitas_lubang);
    }

    public function test_catat_tanam_dan_panen_mengubah_status(): void
    {
        $user = $this->user();
        $table = PlantingTable::create([
            'kode_meja' => 'MEJA-01',
            'kapasitas_lubang' => 300,
        ]);

        $this->actingAs($user)->post(route('plantings.store'), [
            'planting_table_id' => $table->id,
            'nama_tanaman' => 'Selada',
            'jumlah_tanam' => 250,
            'tanggal_tanam' => now()->toDateString(),
            'tanggal_panen' => now()->addDays(30)->toDateString(),
        ])->assertRedirect(route('tables.index'));

        $planting = TablePlanting::firstOrFail();
        $this->assertSame('aktif', $planting->status);

        $this->actingAs($user)
            ->post(route('plantings.harvest', $planting->id))
            ->assertRedirect();

        $planting->refresh();
        $this->assertSame('panen', $planting->status);
        $this->assertNotNull($planting->tanggal_panen);
    }

    public function test_kapasitas_lubang_tidak_boleh_dilewati(): void
    {
        $user = $this->user();
        $table = PlantingTable::create([
            'kode_meja' => 'MEJA-01',
            'kapasitas_lubang' => 100,
        ]);

        TablePlanting::create([
            'planting_table_id' => $table->id,
            'nama_tanaman' => 'Selada',
            'jumlah_tanam' => 80,
            'tanggal_tanam' => now()->toDateString(),
            'status' => 'aktif',
        ]);

        $this->actingAs($user)
            ->from(route('plantings.index'))
            ->post(route('plantings.store'), [
                'planting_table_id' => $table->id,
                'nama_tanaman' => 'Cesim',
                'jumlah_tanam' => 30,
                'tanggal_tanam' => now()->toDateString(),
            ])
            ->assertRedirect(route('plantings.index'))
            ->assertSessionHasErrors('jumlah_tanam');

        $this->assertSame(1, TablePlanting::count());
    }

    public function test_meja_dengan_tanaman_aktif_tidak_bisa_dihapus(): void
    {
        $user = $this->user();
        $table = PlantingTable::create([
            'kode_meja' => 'MEJA-01',
            'kapasitas_lubang' => 100,
        ]);

        TablePlanting::create([
            'planting_table_id' => $table->id,
            'nama_tanaman' => 'Selada',
            'jumlah_tanam' => 10,
            'tanggal_tanam' => now()->toDateString(),
            'status' => 'aktif',
        ]);

        $this->actingAs($user)
            ->delete(route('tables.destroy', $table->id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('planting_tables', ['id' => $table->id]);
    }

    public function test_api_meja_tanaman_mengembalikan_sisa_lubang(): void
    {
        $user = $this->user();
        $table = PlantingTable::create([
            'kode_meja' => 'MEJA-01',
            'kapasitas_lubang' => 300,
        ]);

        TablePlanting::create([
            'planting_table_id' => $table->id,
            'nama_tanaman' => 'Selada',
            'jumlah_tanam' => 120,
            'tanggal_tanam' => now()->toDateString(),
            'status' => 'aktif',
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/planting-tables')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.0.sisa_lubang', 180);

        $this->getJson('/api/table-plantings')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.0.nama_tanaman', 'Selada');
    }
}
