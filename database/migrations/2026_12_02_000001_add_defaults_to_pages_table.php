<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // Setelan default kustom: acuan "Reset default" yang ditetapkan admin (bentuk sama dengan content).
            $table->json('defaults')->nullable()->after('content');
            $table->timestamp('defaults_set_at')->nullable()->after('defaults');
        });

        // Format isi berubah (kunci bertitik lama => kunci kolom per bagian di config/page_contents.php); isi lama tidak bisa dipakai lagi.
        DB::table('pages')->delete();
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['defaults', 'defaults_set_at']);
        });
    }
};
