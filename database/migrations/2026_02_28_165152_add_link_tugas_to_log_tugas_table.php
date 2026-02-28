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
        Schema::table('log_tugas', function (Blueprint $table) {
            $table->string('link_tugas')->nullable()->after('judul_tugas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('log_tugas', function (Blueprint $table) {
            $table->dropColumn('link_tugas');
        });
    }
};
