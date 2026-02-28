<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('log_tugas', function (Blueprint $table) {
            $table->id();
            $table->string('judul_tugas');
            $table->string('nama_siswa');
            $table->enum('status', ['Selesai', 'Belum'])->default('Belum');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_tugas');
    }
};
