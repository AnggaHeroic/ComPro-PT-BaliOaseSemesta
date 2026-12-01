<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Ikon kini dimiliki kategori; aktivitas mengikuti ikon kategorinya.
    public function up(): void
    {
        Schema::table('business_activities', function (Blueprint $table) {
            $table->dropColumn('icon');
        });
    }

    public function down(): void
    {
        Schema::table('business_activities', function (Blueprint $table) {
            $table->string('icon')->default('rental')->after('detail');
        });
    }
};
