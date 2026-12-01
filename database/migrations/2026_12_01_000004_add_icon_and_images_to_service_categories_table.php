<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_categories', function (Blueprint $table) {
            // Ikon dari daftar (kunci), ikon kustom unggahan (path), dan gambar kategori (path).
            $table->string('icon', 40)->nullable()->after('description');
            $table->string('icon_image')->nullable()->after('icon');
            $table->string('image')->nullable()->after('icon_image');
        });

        // Kategori bawaan seeder diberi ikon awal agar kartu situs tetap berikon; bisa diganti lewat CMS.
        foreach (['perdagangan-besar' => 'cart', 'penerbitan-media-digital' => 'book', 'jasa-usaha' => 'building'] as $slug => $icon) {
            DB::table('service_categories')->where('slug', $slug)->update(['icon' => $icon]);
        }
    }

    public function down(): void
    {
        Schema::table('service_categories', function (Blueprint $table) {
            $table->dropColumn(['icon', 'icon_image', 'image']);
        });
    }
};
