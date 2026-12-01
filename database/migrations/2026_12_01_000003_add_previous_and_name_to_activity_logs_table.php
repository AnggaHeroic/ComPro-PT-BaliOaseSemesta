<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            // Nilai sebelum diubah (untuk menampilkan "lama -> baru") dan nama objek saat dicatat (tetap terbaca setelah dihapus).
            $table->json('previous')->nullable()->after('changes');
            $table->string('subject_name')->nullable()->after('subject_id');
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn(['previous', 'subject_name']);
        });
    }
};
