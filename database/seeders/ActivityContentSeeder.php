<?php

namespace Database\Seeders;

use App\Models\BusinessActivity;
use App\Models\Gallery;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

/**
 * Memindahkan kategori, aktivitas usaha, dan galeri placeholder dari config/company.php ke database.
 * Aman dijalankan ulang: data yang sudah ada (berdasarkan slug) tidak ditimpa, galeri hanya dibuat bila aktivitasnya belum punya foto.
 */
class ActivityContentSeeder extends Seeder
{
    public function run(): void
    {
        $company = config('company');
        $categoryOf = [];

        foreach ($company['activity_categories'] as $order => $item) {
            $category = ServiceCategory::firstOrCreate(
                ['slug' => $item['slug']],
                ['name' => $item['name'], 'sort_order' => $order + 1, 'is_published' => true],
            );

            foreach ($item['items'] as $number) {
                $categoryOf[$number] = $category->id;
            }
        }

        foreach ($company['activities'] as $i => $name) {
            $slug = $company['activity_slugs'][$i];

            $activity = BusinessActivity::firstOrCreate(['slug' => $slug], [
                'service_category_id' => $categoryOf[$i + 1] ?? null,
                'name' => $name,
                'summary' => $company['activity_descriptions'][$i],
                'detail' => $company['activity_detail_placeholder'],
                // Foto PLACEHOLDER (Picsum); ganti lewat CMS dengan foto resmi.
                'image' => 'https://picsum.photos/id/'.$company['activity_images'][$i].'/1600/1000',
                'sort_order' => $i + 1,
                'is_published' => true,
            ]);

            if ($activity->galleries()->exists()) {
                continue;
            }

            foreach (($company['activity_gallery'][$slug] ?? []) as $n => $photoId) {
                Gallery::create([
                    'business_activity_id' => $activity->id,
                    'title' => 'Dokumentasi '.($n + 1),
                    'image' => 'https://picsum.photos/id/'.$photoId.'/1200/800',
                    'sort_order' => $n + 1,
                ]);
            }
        }
    }
}
