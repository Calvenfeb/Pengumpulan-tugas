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
            $table->string('file_jawaban')->nullable()->after('file_tugas');
            $table->string('link_jawaban')->nullable()->after('file_jawaban');
        });
    }

    public function down(): void
    {
        Schema::table('log_tugas', function (Blueprint $table) {
            $table->dropColumn(['file_jawaban', 'link_jawaban']);
        });
    }
};
