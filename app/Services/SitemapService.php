<?php

namespace App\Services;

/**
 * Daftar alamat halaman publik untuk sitemap.xml. Hanya halaman yang benar-benar tampil
 * (aktivitas dan kategori berstatus terbit); halaman admin tidak ikut.
 */
class SitemapService
{
    public function __construct(private ActivityService $activities) {}

    /** @return list<string> */
    public function urls(): array
    {
        $urls = [route('home'), route('about'), route('activities'), route('contact')];

        foreach ($this->activities->categories() as $category) {
            $urls[] = route('activities.category', $category['slug']);
        }

        foreach ($this->activities->slugs() as $slug) {
            $urls[] = route('activities.show', $slug);
        }

        return $urls;
    }
}
