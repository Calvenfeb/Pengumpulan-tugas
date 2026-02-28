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
        $table->foreignId('mapel_id')->after('id')->constrained('mapels')->cascadeOnDelete();
        $table->foreignId('user_id')->after('mapel_id')->constrained('users')->cascadeOnDelete();
    });
}

public function down(): void
{
    Schema::table('log_tugas', function (Blueprint $table) {
        $table->dropForeign(['mapel_id']);
        $table->dropForeign(['user_id']);
        $table->dropColumn(['mapel_id', 'user_id']);
    });
}
};
