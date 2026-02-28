<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mapels', function (Blueprint $table) {
            $table->id();
            $table->string('nama');              // contoh: Matematika, Bahasa Indo
            $table->foreignId('kelas_id')        // mapel ini milik kelas mana
                ->constrained('kelas')
                ->cascadeOnDelete();
            $table->foreignId('guru_id')         // mapel ini dibuat oleh guru siapa
                ->constrained('users')
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mapels');
    }
};
