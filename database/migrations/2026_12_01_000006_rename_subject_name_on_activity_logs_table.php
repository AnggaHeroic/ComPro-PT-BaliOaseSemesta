<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            // Nama objek saat dicatat; juga dipakai catatan non-model (keluar otomatis, atur urutan) untuk keterangan singkatnya.
            $table->renameColumn('subject_name', 'subject_label');
            $table->string('action', 20)->change();
            $table->index(['subject_type', 'subject_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex(['subject_type', 'subject_id']);
            $table->dropIndex(['created_at']);
            $table->string('action')->change();
            $table->renameColumn('subject_label', 'subject_name');
        });
    }
};
