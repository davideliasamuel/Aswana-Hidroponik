<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_plantings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planting_table_id')
                ->constrained('planting_tables')
                ->cascadeOnDelete();
            $table->string('nama_tanaman');
            $table->unsignedInteger('jumlah_tanam');
            $table->date('tanggal_tanam');
            $table->date('tanggal_panen')->nullable();
            $table->enum('status', ['aktif', 'panen'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_plantings');
    }
};
