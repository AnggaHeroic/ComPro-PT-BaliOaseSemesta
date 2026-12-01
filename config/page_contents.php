<?php

/*
 * Teks halaman publik yang boleh diubah admin lewat menu "Isi Halaman", beserta teks bawaannya.
 * Tata letak tetap di file Blade; admin hanya mengganti isi teks dan gambar. Hanya fakta yang dikonfirmasi perusahaan
 * (BRD/PRD) yang boleh menjadi teks bawaan; selebihnya placeholder lorem ipsum.
 *
 * Struktur: halaman => label, description, route (halaman publik), view (opsional; bawaannya web.{halaman}, dipakai pratinjau),
 * sections => bagian => label, description, preview (false = tidak tampil di halaman), fields => kunci => kolom.
 *
 * Kolom: label, default, type (text | textarea | title | image | cards), max (panjang), optional, hint.
 *  - title: teks dengan penanda warna *kata* (dirender berwarna oleh PageContentSet::rich()).
 *  - cards: daftar kartu berisi title dan text; juga min_items, max_items, max_title, max_text, item_label.
 * 'preview' => nama bagian lain (mis. 'profile') memakai pratinjau bagian itu, karena tampil di bagian halaman yang sama.
 * Bagian dengan 'preview' => false tidak menampilkan pratinjau; 'note' = keterangan singkat penggantinya.
 * 'title' (opsional) = judul panel bagian bila berbeda dari 'label' (label dipakai pada tab dan riwayat).
 * Bagian boleh dibagi menjadi 'groups' (kunci => label, description, preview); tiap kolom menyebut 'group'-nya dan tiap kelompok punya pratinjau sendiri.
 *  - image: default berupa URL, atau path yang diawali / untuk berkas di folder public; file unggahan disimpan di disk public/pages.
 */
$seoHint = 'Tidak tampil di halaman; dipakai mesin pencari.';
$photoHint = 'JPG, PNG, atau WebP, maksimal 4 MB. Gunakan foto lebar; bagian tepi dapat terpotong.';
$colorHint = 'Enter untuk pindah baris. Blok kata lalu klik Warnai merah (bawaannya baris kedua berwarna merah).';
$seoSection = fn (string $default) => [
    'label' => 'Mesin pencari',
    'preview' => false,
    'note' => 'Bagian ini tidak tampil di halaman; hanya dibaca mesin pencari.',
    'fields' => [
        'seo_description' => ['label' => 'Deskripsi singkat untuk Google', 'type' => 'textarea', 'default' => $default, 'max' => 200, 'hint' => $seoHint],
    ],
];

return [
    'home' => [
        'label' => 'Beranda',
        'description' => 'Teks dan gambar pada halaman utama website.',
        'route' => 'home',
        'sections' => [
            'hero' => [
                'label' => 'Bagian utama',
                'description' => 'Bagian paling atas halaman.',
                'fields' => [
                    'hero_eyebrow' => ['label' => 'Teks kecil di atas judul', 'default' => 'Denpasar, Bali', 'max' => 60],
                    'hero_title' => ['label' => 'Judul', 'type' => 'title', 'rows' => 1, 'default' => 'PT. BALI OASE SEMESTA', 'max' => 60],
                    'hero_description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Perusahaan yang bergerak di bidang perdagangan alat tulis dan barang percetakan, penerbitan buku, reproduksi media rekaman, platform digital, sewa guna usaha, dan penasihat investasi.', 'max' => 400],
                    'hero_button_primary' => ['label' => 'Tombol utama', 'default' => 'Lihat Layanan & Jasa', 'max' => 30, 'hint' => 'Tautan tombol tetap ke halaman Layanan & Jasa.'],
                    'hero_button_secondary' => ['label' => 'Tombol kedua', 'default' => 'Hubungi Kami', 'max' => 30, 'hint' => 'Tautan tombol tetap ke halaman Kontak.'],
                    'hero_image' => ['label' => 'Foto latar', 'type' => 'image', 'default' => 'https://picsum.photos/id/1076/1920/1080', 'hint' => $photoHint],
                ],
            ],
            'about' => [
                'label' => 'Profil singkat',
                'fields' => [
                    'about_eyebrow' => ['label' => 'Label kecil', 'default' => 'Profil Singkat', 'max' => 40],
                    'about_title' => ['label' => 'Judul', 'type' => 'title', 'rows' => 2, 'default' => "Mengenal\n*Bali Oase Semesta*", 'max' => 100, 'hint' => $colorHint],
                    'about_description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'PT. BALI OASE SEMESTA berkedudukan di Denpasar, Bali. Kegiatan usaha perusahaan mencakup tujuh bidang yang dirangkum pada bagian berikut. Informasi lebih lanjut tersedia melalui kontak resmi perusahaan.', 'max' => 400],
                    'about_button' => ['label' => 'Tombol', 'default' => 'Tentang Kami', 'max' => 30, 'hint' => 'Mengarah ke halaman Tentang Kami.'],
                    'about_stat_label' => ['label' => 'Kartu angka: judul', 'default' => 'Bidang Usaha', 'max' => 40, 'hint' => 'Angkanya dihitung otomatis dari menu Aktivitas Usaha.'],
                    'about_stat_description' => ['label' => 'Kartu angka: keterangan', 'type' => 'textarea', 'default' => 'Kegiatan usaha yang dijalankan perusahaan.', 'max' => 140],
                ],
            ],
            'services' => [
                'label' => 'Layanan',
                'description' => 'Judul di atas carousel aktivitas usaha. Kartu aktivitasnya diatur lewat menu Aktivitas Usaha.',
                'fields' => [
                    'services_eyebrow' => ['label' => 'Label kecil', 'default' => 'Layanan & Jasa', 'max' => 40],
                    'services_title' => ['label' => 'Judul', 'type' => 'title', 'rows' => 1, 'default' => '*Aktivitas Usaha* Perusahaan', 'max' => 80],
                    'services_button' => ['label' => 'Tombol', 'default' => 'Lihat Semua', 'max' => 30, 'hint' => 'Mengarah ke halaman Layanan & Jasa.'],
                ],
            ],
            'seo' => $seoSection('PT. BALI OASE SEMESTA, Denpasar, Bali. Perdagangan alat tulis dan barang percetakan, penerbitan buku, media rekaman, platform digital, sewa guna usaha, dan penasihat investasi.'),
        ],
    ],

    'about' => [
        'label' => 'Tentang Kami',
        'description' => 'Teks dan gambar pada halaman Tentang Kami. Profil, visi, misi, dan nilai masih berupa placeholder; ganti dengan teks resmi perusahaan.',
        'route' => 'about',
        'sections' => [
            'hero' => [
                'label' => 'Bagian utama',
                'fields' => [
                    'hero_eyebrow' => ['label' => 'Label kecil', 'default' => 'Tentang Kami', 'max' => 40],
                    'hero_title' => ['label' => 'Judul', 'type' => 'title', 'rows' => 2, 'default' => "Mengenal\n*Bali Oase Semesta*", 'max' => 120, 'hint' => $colorHint],
                    'hero_description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'PT. BALI OASE SEMESTA berkedudukan di Denpasar, Bali dan menjalankan kegiatan usaha di bidang perdagangan, penerbitan, media rekaman, platform digital, sewa guna usaha, serta penasihat investasi.', 'max' => 300],
                    'hero_image' => ['label' => 'Foto latar', 'type' => 'image', 'default' => 'https://picsum.photos/id/1031/1600/1000', 'hint' => 'JPG, PNG, atau WebP, maksimal 4 MB. Gunakan foto lebar.'],
                ],
            ],
            'profile' => [
                'label' => 'Profil perusahaan',
                'fields' => [
                    'profile_label' => ['label' => 'Label kecil', 'default' => 'Profil Perusahaan', 'max' => 40],
                    'profile_title' => ['label' => 'Judul', 'type' => 'title', 'rows' => 2, 'default' => 'Lorem ipsum dolor *sit amet consectetur*', 'max' => 120],
                    'profile_paragraph_1' => ['label' => 'Paragraf 1', 'type' => 'textarea', 'default' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.', 'max' => 1000],
                    'profile_paragraph_2' => ['label' => 'Paragraf 2', 'type' => 'textarea', 'default' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia.', 'max' => 1000, 'optional' => true, 'hint' => 'Boleh dikosongkan; paragraf tidak akan tampil.'],
                    'profile_paragraph_3' => ['label' => 'Paragraf 3', 'type' => 'textarea', 'default' => 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam eaque ipsa quae ab illo inventore.', 'max' => 1000, 'optional' => true, 'hint' => 'Boleh dikosongkan; paragraf tidak akan tampil.'],
                    'profile_button_primary' => ['label' => 'Tombol utama', 'default' => 'Layanan & Jasa', 'max' => 30, 'hint' => 'Mengarah ke halaman Layanan & Jasa.'],
                    'profile_button_secondary' => ['label' => 'Tombol kedua', 'default' => 'Hubungi Kami', 'max' => 30, 'hint' => 'Mengarah ke halaman Kontak.'],
                    'profile_image' => ['label' => 'Foto', 'type' => 'image', 'default' => 'https://picsum.photos/id/1031/1200/900', 'hint' => 'JPG, PNG, atau WebP, maksimal 4 MB. Tampil dengan rasio 4:3; sisi gambar dapat terpotong.'],
                    'profile_image_caption' => ['label' => 'Keterangan foto', 'default' => 'Lorem ipsum dolor sit amet', 'max' => 120, 'hint' => 'Tampil di bawah foto dan dibaca pembaca layar.'],
                    'profile_facts' => [
                        'label' => 'Lembar fakta', 'type' => 'cards', 'item_label' => 'Fakta', 'min_items' => 1, 'max_items' => 8, 'max_title' => 40, 'max_text' => 100,
                        'hint' => 'Judul kecil di atas, isi di bawahnya.',
                        'default' => [
                            ['title' => 'Lorem ipsum', 'text' => 'Dolor sit amet'],
                            ['title' => 'Consectetur', 'text' => 'Adipiscing elit'],
                            ['title' => 'Sed do eiusmod', 'text' => 'Tempor incididunt'],
                            ['title' => 'Ut labore', 'text' => 'Et dolore magna'],
                        ],
                    ],
                ],
            ],
            'direction' => [
                'label' => 'Visi dan misi',
                'fields' => [
                    'vision_label' => ['label' => 'Label visi', 'default' => 'Visi', 'max' => 30],
                    'vision_text' => ['label' => 'Visi', 'type' => 'textarea', 'default' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'max' => 300],
                    'missions_label' => ['label' => 'Label misi', 'default' => 'Misi', 'max' => 30],
                    'missions' => [
                        'label' => 'Daftar misi', 'type' => 'cards', 'item_label' => 'Misi', 'min_items' => 1, 'max_items' => 8, 'max_title' => 60, 'max_text' => 250,
                        'default' => [
                            ['title' => 'Lorem ipsum dolor', 'text' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.'],
                            ['title' => 'Consectetur adipiscing', 'text' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.'],
                            ['title' => 'Sed do eiusmod', 'text' => 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.'],
                            ['title' => 'Tempor incididunt', 'text' => 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.'],
                        ],
                    ],
                ],
            ],
            'values' => [
                'label' => 'Nilai perusahaan',
                'fields' => [
                    'values_eyebrow' => ['label' => 'Label kecil', 'default' => 'Nilai Perusahaan', 'max' => 40],
                    'values_title' => ['label' => 'Judul', 'type' => 'title', 'rows' => 1, 'default' => 'Prinsip yang Kami Pegang', 'max' => 80],
                    'values_items' => [
                        'label' => 'Daftar nilai', 'type' => 'cards', 'item_label' => 'Nilai', 'min_items' => 1, 'max_items' => 4, 'max_title' => 40, 'max_text' => 150,
                        'hint' => 'Tampil berdampingan; empat nilai paling serasi.',
                        'default' => [
                            ['title' => 'Lorem', 'text' => 'Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit.'],
                            ['title' => 'Ipsum', 'text' => 'Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet consectetur.'],
                            ['title' => 'Dolor', 'text' => 'Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit.'],
                            ['title' => 'Amet', 'text' => 'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis.'],
                        ],
                    ],
                ],
            ],
            'seo' => $seoSection('Profil, visi, misi, dan nilai PT. BALI OASE SEMESTA, Denpasar, Bali.'),
        ],
    ],

    'services' => [
        'label' => 'Layanan & Jasa',
        'description' => 'Teks pada halaman Layanan & Jasa. Kategori dan aktivitasnya diatur lewat menu Kategori Layanan dan Aktivitas Usaha.',
        'route' => 'activities',
        'view' => 'web.activities', // view publik yang dirender untuk pratinjau
        'sections' => [
            'hero' => [
                'label' => 'Bagian utama',
                'fields' => [
                    'hero_eyebrow' => ['label' => 'Label kecil', 'default' => 'Layanan & Jasa', 'max' => 40],
                    'hero_title' => ['label' => 'Judul', 'type' => 'title', 'rows' => 2, 'default' => "Beragam Bidang,\n*Satu Perusahaan*", 'max' => 120, 'hint' => $colorHint],
                    'hero_description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'PT. BALI OASE SEMESTA berkedudukan di Denpasar, Bali dan menjalankan kegiatan usaha di bidang perdagangan, penerbitan, media rekaman, platform digital, sewa guna usaha, serta penasihat investasi.', 'max' => 300],
                    'hero_button' => ['label' => 'Tombol', 'default' => 'Jelajahi Layanan', 'max' => 30, 'hint' => 'Menggulir ke daftar aktivitas di halaman ini.'],
                    'hero_image' => ['label' => 'Foto latar', 'type' => 'image', 'default' => 'https://picsum.photos/id/1048/1600/1000', 'hint' => 'JPG, PNG, atau WebP, maksimal 4 MB. Gunakan foto lebar.'],
                ],
            ],
            'list' => [
                'label' => 'Daftar aktivitas',
                'description' => 'Judul di atas daftar saat semua aktivitas ditampilkan. Saat satu kategori dipilih, judulnya mengikuti nama kategori.',
                'preview_max' => 520,
                'fields' => [
                    'list_eyebrow' => ['label' => 'Label kecil', 'default' => 'Aktivitas Usaha', 'max' => 40],
                    'list_title' => ['label' => 'Judul', 'type' => 'title', 'rows' => 1, 'default' => 'Daftar *Aktivitas Usaha* Perusahaan', 'max' => 100],
                    'list_description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Seluruh kegiatan usaha perusahaan, dikelompokkan dalam kategori usaha pada panel di samping.', 'max' => 200],
                ],
            ],
            'seo' => $seoSection('Bidang kegiatan usaha PT. BALI OASE SEMESTA: perdagangan, penerbitan, media rekaman, platform digital, sewa guna usaha, dan penasihat investasi.'),
        ],
    ],

    'contact' => [
        'label' => 'Kontak',
        'description' => 'Teks pada halaman Kontak. Telepon, email, dan alamat diatur lewat menu Umum.',
        'route' => 'contact',
        'sections' => [
            'hero' => [
                'label' => 'Bagian utama',
                'fields' => [
                    'hero_eyebrow' => ['label' => 'Label kecil', 'default' => 'Kontak', 'max' => 40],
                    'hero_title' => ['label' => 'Judul', 'type' => 'title', 'rows' => 1, 'default' => 'Hubungi *Kami*', 'max' => 40, 'hint' => 'Satu baris. Blok kata lalu klik Warnai merah.'],
                    'hero_description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Sampaikan pertanyaan Anda melalui email atau telepon, atau kunjungi kantor kami di Denpasar, Bali.', 'max' => 300],
                    'hero_button_form' => ['label' => 'Tombol ke formulir', 'default' => 'Kirim Pesan', 'max' => 30],
                    'hero_button_map' => ['label' => 'Tombol ke peta', 'default' => 'Lihat Lokasi', 'max' => 30],
                    'hero_image' => ['label' => 'Foto latar', 'type' => 'image', 'default' => 'https://picsum.photos/id/180/1600/1000', 'hint' => 'JPG, PNG, atau WebP, maksimal 4 MB. Gunakan foto lebar.'],
                ],
            ],
            'info' => [
                'label' => 'Informasi kontak',
                'description' => 'Telepon, email, dan alamat pada daftar di bawah judul ini mengikuti menu Umum.',
                'fields' => [
                    'info_eyebrow' => ['label' => 'Label kecil', 'default' => 'Informasi Kontak', 'max' => 40],
                    'info_title' => ['label' => 'Judul', 'type' => 'title', 'rows' => 1, 'default' => 'Jangkau Kami dengan Mudah', 'max' => 80],
                ],
            ],
            'location' => [
                'label' => 'Lokasi',
                'preview_max' => 420,
                'fields' => [
                    'location_eyebrow' => ['label' => 'Label kecil', 'default' => 'Lokasi', 'max' => 40],
                    'location_title' => ['label' => 'Judul', 'type' => 'title', 'rows' => 1, 'default' => 'Kantor Kami', 'max' => 60],
                    'location_link' => ['label' => 'Tautan ke Google Maps', 'default' => 'Buka di Google Maps', 'max' => 40],
                ],
            ],
            'seo' => $seoSection('Hubungi PT. BALI OASE SEMESTA melalui email, telepon, atau kunjungi alamat kantor di Denpasar, Bali.'),
        ],
    ],

    // Data yang tampil di banyak halaman sekaligus (navbar, footer, ajakan menghubungi, halaman Kontak). Menunya "Umum".
    'general' => [
        'label' => 'Umum',
        'description' => 'Identitas, kontak, ajakan menghubungi, dan footer yang tampil di banyak halaman website.',
        'sections' => [
            'identity' => [
                'label' => 'Identitas',
                'description' => 'Logo dan nama perusahaan di navbar, footer, halaman login, menu admin, tab browser, dan hasil pencarian.',
                'preview' => false,
                'note' => 'Perubahan tampil di navbar, footer, halaman login, menu admin, dan tab browser setelah Anda menekan Simpan.',
                'fields' => [
                    'logo' => ['label' => 'Logo perusahaan', 'type' => 'image', 'preview_class' => 'size-28', 'fit' => 'object-contain', 'default' => '/images/logo.png', 'hint' => 'JPG, PNG, atau WebP, maksimal 4 MB. Disarankan berlatar transparan atau putih dan berbentuk persegi. Juga dipakai sebagai ikon tab browser.'],
                    'site_name' => ['label' => 'Nama resmi perusahaan', 'default' => 'PT. BALI OASE SEMESTA', 'max' => 80],
                    'short_name' => ['label' => 'Nama singkat', 'default' => 'Bali Oase Semesta', 'max' => 60, 'hint' => 'Dipakai pada judul besar seperti "Mengenal ..." bila diperlukan.'],
                ],
            ],
            'contact' => [
                'label' => 'Kontak',
                'description' => 'Tampil di footer, ajakan menghubungi, halaman Kontak, dan formulir pesan.',
                'preview' => false,
                'note' => 'Perubahan tampil di footer, ajakan menghubungi, dan halaman Kontak setelah Anda menekan Simpan.',
                'fields' => [
                    'email' => ['label' => 'Email', 'default' => 'balioasesemesta24@gmail.com', 'max' => 100, 'rules' => ['email']],
                    'phone' => ['label' => 'Nomor telepon', 'default' => '085100426891', 'max' => 30, 'rules' => ['regex:/^[0-9+()\s.\-]+$/'], 'hint' => 'Boleh berisi spasi, tanda kurung, dan strip. Nomor berawalan 0 otomatis dipakai sebagai +62 pada tautan telepon.'],
                    'address' => ['label' => 'Alamat', 'type' => 'textarea', 'default' => 'Jalan Moh. Yamin IX No 19, Kel. Sumatra Kelod, Kec. Denpasar Timur, Kota Denpasar, Provinsi Bali.', 'max' => 250, 'hint' => 'Juga dipakai untuk peta di halaman Kontak.'],
                    'maps_url' => ['label' => 'Tautan Google Maps', 'default' => 'https://maps.app.goo.gl/Z66zQH5FvfYzCuMq5', 'max' => 255, 'rules' => ['url:https']],
                    'city' => ['label' => 'Kota dan provinsi', 'default' => 'Denpasar, Bali', 'max' => 60, 'hint' => 'Tampil pada teks pembuka halaman.'],
                ],
            ],
            'cta' => [
                'label' => 'CTA',
                'title' => 'Ajakan menghubungi',
                'description' => 'Ajakan menghubungi punya dua variasi tampilan. Telepon, email, dan alamat pada ajakan mengikuti bagian Kontak.',
                // Satu bagian, dua variasi: tiap kelompok punya pratinjau sendiri (target 'preview' = nama bagian di web/general.blade.php).
                'groups' => [
                    'card' => ['label' => 'Variasi 1: Kartu', 'description' => 'Panel terbagi dengan ringkasan kontak. Tampil di halaman Beranda.', 'preview' => 'cta_card'],
                    'banner' => ['label' => 'Variasi 2: Pita', 'description' => 'Pita navy selebar layar. Tampil di halaman Tentang Kami, Layanan & Jasa, dan detail aktivitas.', 'preview' => 'cta_banner'],
                ],
                'fields' => [
                    'cta_card_eyebrow' => ['group' => 'card', 'label' => 'Label kecil', 'default' => 'Kontak', 'max' => 40],
                    'cta_card_title' => ['group' => 'card', 'label' => 'Judul', 'type' => 'title', 'default' => 'Ada yang ingin *Anda tanyakan?*', 'max' => 100, 'rows' => 2],
                    'cta_card_description' => ['group' => 'card', 'label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Hubungi kami melalui email atau telepon, atau kunjungi alamat perusahaan.', 'max' => 200],
                    'cta_card_button' => ['group' => 'card', 'label' => 'Tombol', 'default' => 'Hubungi Kami', 'max' => 30, 'hint' => 'Mengarah ke halaman Kontak.'],
                    'cta_banner_eyebrow' => ['group' => 'banner', 'label' => 'Label kecil', 'default' => 'Hubungi Kami', 'max' => 40],
                    'cta_banner_title' => ['group' => 'banner', 'label' => 'Judul', 'type' => 'title', 'default' => 'Butuh informasi lebih lanjut *tentang kegiatan usaha kami?*', 'max' => 120, 'rows' => 2],
                    'cta_banner_description' => ['group' => 'banner', 'label' => 'Deskripsi', 'type' => 'textarea', 'default' => 'Sampaikan kebutuhan Anda kepada PT. BALI OASE SEMESTA. Kami siap menanggapi melalui email maupun telepon.', 'max' => 200],
                    'cta_banner_button' => ['group' => 'banner', 'label' => 'Tombol', 'default' => 'Hubungi Kami', 'max' => 30, 'hint' => 'Mengarah ke halaman Kontak.'],
                ],
            ],
            'footer' => [
                'label' => 'Footer',
                'preview' => false,
                'note' => 'Perubahan tampil di footer setelah Anda menekan Simpan.',
                'fields' => [
                    'footer_description' => ['label' => 'Deskripsi perusahaan', 'type' => 'textarea', 'default' => 'PT. BALI OASE SEMESTA berkedudukan di Denpasar, Bali. Silakan lihat halaman Layanan & Jasa untuk mengetahui layanan yang tersedia.', 'max' => 300],
                ],
            ],
        ],
    ],
];
