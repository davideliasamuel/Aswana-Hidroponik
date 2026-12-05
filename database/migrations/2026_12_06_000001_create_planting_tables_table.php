<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planting_tables', function (Blueprint $table) {
            $table->id();
            $table->string('kode_meja')->unique();
            $table->unsignedInteger('kapasitas_lubang');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planting_tables');
    }
};
