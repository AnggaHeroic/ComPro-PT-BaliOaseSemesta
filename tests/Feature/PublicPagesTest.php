<?php

namespace Tests\Feature;

use App\Models\BusinessActivity;
use App\Services\PageContentService;
use Database\Seeders\ActivityContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Konten situs dikelola di database; seeder memindahkan data awal dari config/company.php.
        $this->seed(ActivityContentSeeder::class);
    }

    public function test_public_pages_render_with_company_data(): void
    {
        foreach (['/', '/tentang-kami', '/layanan-jasa', '/kontak'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('PT. BALI OASE SEMESTA')
                ->assertSee('mailto:balioasesemesta24@gmail.com', false)
                ->assertSee('tel:+6285100426891', false);
        }
    }

    public function test_activities_page_lists_all_seven_activities(): void
    {
        $response = $this->get('/layanan-jasa');

        foreach (config('company.activities') as $activity) {
            $response->assertSee($activity);
        }
        $this->assertCount(7, config('company.activities'));
    }

    public function test_activity_categories_cover_every_activity_exactly_once(): void
    {
        $numbers = collect(config('company.activity_categories'))->pluck('items')->flatten()->sort()->values()->all();

        $this->assertSame(range(1, count(config('company.activities'))), $numbers);
    }

    public function test_category_page_hides_other_categories_but_keeps_every_card_for_client_side_filtering(): void
    {
        $category = config('company.activity_categories')[0];

        $html = $this->get(route('activities.category', $category['slug']))->assertOk()->assertSee($category['name'])->getContent();

        foreach (config('company.activities') as $i => $activity) {
            // Semua kartu ada di HTML (untuk filter tanpa reload); yang bukan kategori terpilih disembunyikan sejak awal.
            $this->assertStringContainsString('Lihat detail: '.e($activity), $html);

            $hidden = '/<li[^>]*display: none[^>]*>(?:(?!<\/li>).)*Lihat detail: '.preg_quote(e($activity), '/').'/s';
            in_array($i + 1, $category['items'], true)
                ? $this->assertDoesNotMatchRegularExpression($hidden, $html)
                : $this->assertMatchesRegularExpression($hidden, $html);
        }
    }

    public function test_activities_page_exposes_client_side_filter_with_real_urls_as_fallback(): void
    {
        $response = $this->get('/layanan-jasa')->assertOk()->assertSee('activityFilter(', false);

        foreach (config('company.activity_categories') as $category) {
            $response->assertSee(route('activities.category', $category['slug']), false);
        }

        config(['company.activity_categories_enabled' => false]);
        $this->get('/layanan-jasa')->assertOk()->assertDontSee('activityFilter(', false);
    }

    public function test_contact_page_shows_only_confirmed_contact_data_with_links(): void
    {
        $company = config('company');

        $this->get('/kontak')->assertOk()
            ->assertSee($company['email'])
            ->assertSee($company['phone'])
            ->assertSee($company['address'])
            ->assertSee('mailto:'.$company['email'], false)
            ->assertSee('tel:'.$company['phone_href'], false)
            ->assertSee($company['maps_url'], false);
    }

    public function test_contact_page_has_client_side_form_and_embedded_map(): void
    {
        $html = $this->get('/kontak')->assertOk()
            ->assertSee('contactForm(', false)
            ->assertSee('<iframe', false)
            ->assertSee('output=embed', false)
            ->getContent();

        // Formulir tanpa backend: tidak ada token CSRF karena tidak ada pengiriman ke server.
        $this->assertStringNotContainsString('name="_token"', $html);
    }

    public function test_contact_page_prefills_and_limits_the_subject_from_the_query(): void
    {
        $this->get('/kontak?perihal='.urlencode('Penerbitan Buku'))->assertOk()->assertSee('Penerbitan Buku');

        $html = $this->get('/kontak?perihal='.str_repeat('a', 150))->assertOk()->getContent();
        $this->assertStringContainsString(str_repeat('a', 100), $html);
        $this->assertStringNotContainsString(str_repeat('a', 101), $html);
    }

    public function test_unknown_category_returns_404(): void
    {
        $this->get('/layanan-jasa/tidak-ada')->assertNotFound();
    }

    public function test_sidebar_lists_every_category_when_enabled(): void
    {
        $response = $this->get('/layanan-jasa')->assertOk()->assertSee('Kategori Usaha');

        foreach (config('company.activity_categories') as $category) {
            $response->assertSee($category['name']);
        }
    }

    public function test_sidebar_is_hidden_and_all_cards_shown_when_categories_are_disabled(): void
    {
        config(['company.activity_categories_enabled' => false]);

        $response = $this->get('/layanan-jasa')->assertOk()->assertDontSee('Kategori Usaha');

        foreach (config('company.activities') as $activity) {
            $response->assertSee($activity);
        }

        $this->get(route('activities.category', config('company.activity_categories')[0]['slug']))
            ->assertRedirect(route('activities'));
    }

    public function test_every_activity_has_a_unique_slug(): void
    {
        $slugs = config('company.activity_slugs');

        $this->assertCount(count(config('company.activities')), $slugs);
        $this->assertSame($slugs, array_values(array_unique($slugs)));
    }

    public function test_every_activity_detail_page_renders_its_own_content(): void
    {
        foreach (config('company.activities') as $i => $title) {
            $this->get(route('activities.show', config('company.activity_slugs')[$i]))
                ->assertOk()
                ->assertSee($title)
                ->assertSee(config('company.activity_descriptions')[$i]);
        }
    }

    public function test_activity_list_links_to_each_detail_page(): void
    {
        $response = $this->get('/layanan-jasa')->assertOk();

        foreach (config('company.activity_slugs') as $slug) {
            $response->assertSee(route('activities.show', $slug), false);
        }
    }

    public function test_activity_detail_shows_its_category_and_survives_disabled_categories(): void
    {
        $category = config('company.activity_categories')[0];
        $slug = config('company.activity_slugs')[$category['items'][0] - 1];

        $categoryUrl = route('activities.category', $category['slug']);

        $this->get(route('activities.show', $slug))->assertOk()->assertSee($categoryUrl, false);

        config(['company.activity_categories_enabled' => false]);

        $this->get(route('activities.show', $slug))->assertOk()->assertDontSee($categoryUrl, false);
    }

    public function test_activity_detail_lists_every_activity_and_offers_a_contact_call_to_action(): void
    {
        $slugs = config('company.activity_slugs');
        $response = $this->get(route('activities.show', $slugs[0]))->assertOk();

        foreach ($slugs as $slug) {
            $response->assertSee(route('activities.show', $slug), false);
        }

        $response->assertSee('Seluruh Aktivitas Usaha')
            ->assertSee('Tertarik dengan aktivitas ini?')
            ->assertSee(route('contact'), false);
    }

    public function test_every_activity_has_a_gallery_within_the_limit(): void
    {
        $max = config('images.gallery_max_per_activity');

        foreach (config('company.activity_slugs') as $slug) {
            $count = count(config("company.activity_gallery.{$slug}", []));

            $this->assertGreaterThan(0, $count, "Galeri {$slug} kosong");
            $this->assertLessThanOrEqual($max, $count);
        }
    }

    public function test_detail_page_shows_gallery_and_lightbox_before_the_cta(): void
    {
        $slug = config('company.activity_slugs')[0];
        $ids = config("company.activity_gallery.{$slug}");

        $html = $this->get(route('activities.show', $slug))->assertOk()
            ->assertSee('Dokumentasi')
            ->assertSee('documentationLightbox', false)
            ->assertSee("https://picsum.photos/id/{$ids[0]}/1200/800", false)
            ->getContent();

        $this->assertLessThan(strpos($html, 'Butuh informasi lebih lanjut'), strpos($html, 'judul-dokumentasi'));
    }

    public function test_gallery_is_truncated_to_the_per_activity_limit_and_paged(): void
    {
        $slug = config('company.activity_slugs')[0];
        config([
            'images.gallery_max_per_activity' => 3,
            'images.gallery_per_page' => 2,
        ]);

        $html = $this->get(route('activities.show', $slug))->assertOk()->getContent();

        $this->assertSame(3, substr_count($html, 'aria-label="Lihat dokumentasi '));
        $this->assertStringContainsString('pages: 2', $html);
    }

    public function test_detail_page_hides_the_gallery_when_there_are_no_photos(): void
    {
        $slug = config('company.activity_slugs')[0];
        BusinessActivity::where('slug', $slug)->first()->galleries()->delete();

        $this->get(route('activities.show', $slug))->assertOk()->assertDontSee('judul-dokumentasi', false);
    }

    public function test_unknown_activity_returns_404(): void
    {
        $this->get('/layanan-jasa/aktivitas/tidak-ada')->assertNotFound();
    }

    public function test_carousel_cards_link_to_detail_and_show_category_without_icons(): void
    {
        $activity = BusinessActivity::with('category')->first();

        $this->get('/')->assertOk()
            ->assertSee('data-carousel-item', false)
            ->assertSee(route('activities.show', $activity->slug), false)
            ->assertSee($activity->category->name);
    }

    public function test_about_page_has_no_activity_list_and_no_history(): void
    {
        $response = $this->get('/tentang-kami')->assertOk();

        $response->assertDontSee('judul-bidang-usaha', false);
        // Sejarah belum dikonfirmasi sehingga tidak boleh tampil.
        $response->assertDontSee('Sejarah');
    }

    public function test_about_page_shows_placeholder_profile_vision_mission_and_values(): void
    {
        $defaults = config('page_contents.about.sections');

        $this->get('/tentang-kami')->assertOk()
            ->assertSee($defaults['profile']['fields']['profile_paragraph_1']['default'])
            ->assertSee($defaults['profile']['fields']['profile_facts']['default'][0]['text'])
            ->assertSee($defaults['direction']['fields']['vision_text']['default'])
            ->assertSee($defaults['direction']['fields']['missions']['default'][0]['title'])
            ->assertSee($defaults['values']['fields']['values_items']['default'][0]['text'])
            ->assertSee('Butuh informasi lebih lanjut');
    }

    public function test_optional_profile_paragraph_is_hidden_when_emptied_by_admin(): void
    {
        $default = config('page_contents.about.sections.profile.fields.profile_paragraph_2.default');
        $this->get('/tentang-kami')->assertSee($default);

        app(PageContentService::class)->update(
            app(PageContentService::class)->find('about'),
            ['profile_paragraph_2' => ''],
        );

        $this->get('/tentang-kami')->assertOk()->assertDontSee($default);
    }

    public function test_navigation_links_to_every_page(): void
    {
        $this->get('/')
            ->assertSee(route('about'), false)
            ->assertSee(route('activities'), false)
            ->assertSee(route('contact'), false);
    }
}
