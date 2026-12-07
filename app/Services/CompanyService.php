<?php

namespace App\Services;

/**
 * Data publik perusahaan. Dasarnya config('company'); identitas dan kontak diambil dari isi halaman "Umum"
 * (PageContentService, bisa diubah admin). View tidak boleh membaca config langsung.
 */
class CompanyService
{
    public function __construct(private PageContentService $pages, private ActivityService $activities) {}

    public function profile(): array
    {
        $general = $this->pages->resolve('general');

        $company = [
            ...config('company'),
            'name' => $general('site_name'),
            'short_name' => $general('short_name'),
            'email' => $general('email'),
            'phone' => $general('phone'),
            'address' => $general('address'),
            'maps_url' => $general('maps_url'),
            'city' => $general('city'),
            'activities' => $this->activities->titles(),
        ];

        return [
            ...$company,
            // Diturunkan dari nomor telepon terkini, sehingga harus menimpa nilai bawaan config.
            'phone_href' => $this->phoneHref($company['phone']),
            'maps_embed_url' => 'https://www.google.com/maps?q='.urlencode($company['address']).'&output=embed',
            'default_description' => $company['name'].', '.$company['city'].'. Profil perusahaan, bidang usaha, dan informasi kontak.',
        ];
    }

    /**
     * Identitas perusahaan sebagai data terstruktur schema.org untuk mesin pencari. Data yang kosong tidak disertakan.
     *
     * @return array<string, mixed>
     */
    public function organizationSchema(): array
    {
        $profile = $this->profile();

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $profile['name'],
            'url' => url('/'),
            'logo' => url($this->pages->resolve('general')->image('logo')),
            'description' => $profile['default_description'],
            'email' => $profile['email'],
            'telephone' => $profile['phone_href'],
            'address' => $profile['address'] === '' ? null : array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $profile['address'],
                'addressLocality' => $profile['city'],
                'addressCountry' => 'ID',
            ]),
        ]);
    }

    /**
     * Data tambahan (di luar isi teks yang diatur admin) yang dibutuhkan view tiap halaman; dipakai pratinjau di admin.
     *
     * @return array<string, mixed>
     */
    public function pageData(string $slug): array
    {
        return match ($slug) {
            'home' => ['activities' => $this->activities->cards()],
            'services' => $this->activities->listing(null),
            'contact' => ['subject' => ''],
            default => [],
        };
    }

    /** Nomor telepon lokal (08...) diubah ke format internasional (+628...) untuk tautan tel:. */
    private function phoneHref(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        return str_starts_with(trim($phone), '+') ? '+'.$digits : '+62'.ltrim($digits, '0');
    }
}
