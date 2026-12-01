<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->foreignId('business_activity_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0)->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('business_activity_id');
            $table->dropColumn('sort_order');
        });
    }
};
