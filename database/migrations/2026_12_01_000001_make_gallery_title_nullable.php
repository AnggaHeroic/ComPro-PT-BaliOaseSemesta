<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Judul foto kini berfungsi sebagai keterangan singkat yang boleh kosong (foto diunggah banyak sekaligus).
    public function up(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->string('title')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->string('title')->nullable(false)->change();
        });
    }
};
