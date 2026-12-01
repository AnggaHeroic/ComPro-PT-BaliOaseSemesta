<?php

namespace App\Services;

/** Merangkai ringkasan untuk dashboard admin dari service modul lain (tanpa query sendiri). */
class DashboardService
{
    public function __construct(
        private BusinessActivityService $activities,
        private ServiceCategoryService $categories,
        private GalleryService $galleries,
        private ActivityLogService $logs,
        private PageContentService $pages,
    ) {}

    public function summary(): array
    {
        $activities = $this->activities->count();
        $categories = $this->categories->count();

        return [
            'stats' => [
                ['label' => 'Aktivitas usaha', 'value' => $activities, 'hint' => $this->activities->countPublished().' terbit, '.($activities - $this->activities->countPublished()).' draft', 'icon' => 'briefcase', 'href' => route('admin.activities.index')],
                ['label' => 'Kategori layanan', 'value' => $categories, 'hint' => $this->categories->countPublished().' terbit, '.($categories - $this->categories->countPublished()).' draft', 'icon' => 'tag', 'href' => route('admin.categories.index')],
                ['label' => 'Foto galeri', 'value' => $this->galleries->count(), 'hint' => 'Dokumentasi per aktivitas', 'icon' => 'image', 'href' => route('admin.galleries.index')],
                ['label' => 'Halaman konten', 'value' => count($this->pages->menu()), 'hint' => 'Teks dan foto bisa diubah', 'icon' => 'pencil', 'href' => route('admin.pages.edit', array_key_first($this->pages->menu()))],
            ],
            'shortcuts' => $this->shortcuts(),
            'latest_activities' => $this->activities->latest(4),
            'latest_logs' => $this->logs->latest(5),
        ];
    }

    /**
     * Pintasan dashboard: aksi tambah cepat dan halaman publik yang bisa diubah (label dan penjelasan dari config/page_contents.php).
     *
     * @return array{create: list<array<string, string>>, pages: list<array<string, string>>}
     */
    private function shortcuts(): array
    {
        $icons = ['home' => 'home', 'about' => 'building', 'services' => 'briefcase', 'contact' => 'phone', 'general' => 'settings'];

        return [
            'create' => [
                ['label' => 'Tambah aktivitas', 'hint' => 'Bidang usaha baru', 'icon' => 'briefcase', 'href' => route('admin.activities.create')],
                ['label' => 'Tambah kategori', 'hint' => 'Kelompok layanan', 'icon' => 'layers', 'href' => route('admin.categories.create')],
                ['label' => 'Unggah foto', 'hint' => 'Dokumentasi aktivitas', 'icon' => 'image', 'href' => route('admin.galleries.index')],
            ],
            'pages' => collect($this->pages->menu())->map(fn (string $label, string $slug) => [
                'label' => $label,
                'hint' => config("page_contents.{$slug}.description", ''),
                'icon' => $icons[$slug] ?? 'pencil',
                'href' => route('admin.pages.edit', $slug),
            ])->values()->all(),
        ];
    }
}
