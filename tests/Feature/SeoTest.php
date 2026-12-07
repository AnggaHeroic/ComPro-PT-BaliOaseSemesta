<?php

namespace Tests\Feature;

use App\Models\BusinessActivity;
use App\Services\PageContentService;
use Database\Seeders\ActivityContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ActivityContentSeeder::class);
    }

    public function test_every_public_page_has_canonical_open_graph_and_twitter_tags(): void
    {
        foreach (['/', '/tentang-kami', '/layanan-jasa', '/kontak'] as $path) {
            $url = url($path);

            $this->get($path)->assertOk()
                ->assertSee('<link rel="canonical" href="'.$url.'">', false)
                ->assertSee('<meta property="og:url" content="'.$url.'">', false)
                ->assertSee('<meta property="og:site_name"', false)
                ->assertSee('<meta property="og:image" content="http', false)
                ->assertSee('<meta name="twitter:card" content="summary_large_image">', false);
        }
    }

    public function test_home_page_uses_cms_description_and_exposes_organization_schema(): void
    {
        $description = config('page_contents.home.sections.seo.fields.seo_description.default');

        $html = $this->get('/')->assertOk()
            ->assertSee('<meta name="description" content="'.e($description).'">', false)
            ->assertSee('application/ld+json', false)
            ->getContent();

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $match);
        $schema = json_decode($match[1], true);

        $this->assertSame('Organization', $schema['@type']);
        $this->assertSame('PT. BALI OASE SEMESTA', $schema['name']);
        $this->assertSame('balioasesemesta24@gmail.com', $schema['email']);
        $this->assertSame('ID', $schema['address']['addressCountry']);
    }

    public function test_organization_schema_is_only_on_the_home_page(): void
    {
        $this->get('/tentang-kami')->assertOk()->assertDontSee('application/ld+json', false);
    }

    public function test_activity_detail_shares_its_own_photo_and_has_its_own_canonical(): void
    {
        $activity = BusinessActivity::first();

        $this->get(route('activities.show', $activity->slug))->assertOk()
            ->assertSee('<meta property="og:image" content="'.$activity->image_url.'">', false)
            ->assertSee('<link rel="canonical" href="'.route('activities.show', $activity->slug).'">', false);
    }

    public function test_admin_edited_seo_description_replaces_the_default(): void
    {
        $pages = app(PageContentService::class);
        $pages->update($pages->find('home'), ['seo_description' => 'Deskripsi pencarian khusus beranda.']);

        $this->get('/')->assertOk()->assertSee('<meta name="description" content="Deskripsi pencarian khusus beranda.">', false);
    }

    public function test_sitemap_lists_public_pages_and_published_activities_only(): void
    {
        $hidden = BusinessActivity::first();
        $hidden->update(['is_published' => false]);

        $response = $this->get('/sitemap.xml')->assertOk();

        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));

        foreach (['home', 'about', 'activities', 'contact'] as $name) {
            $response->assertSee('<loc>'.route($name).'</loc>', false);
        }

        $response->assertDontSee(route('activities.show', $hidden->slug), false);
        $response->assertDontSee('/admin', false);

        BusinessActivity::published()->get()->each(
            fn (BusinessActivity $activity) => $response->assertSee('<loc>'.route('activities.show', $activity->slug).'</loc>', false),
        );
    }

    public function test_robots_blocks_admin_and_points_to_the_sitemap(): void
    {
        $this->get('/robots.txt')->assertOk()
            ->assertSee('Disallow: /admin', false)
            ->assertSee('Disallow: /login', false)
            ->assertSee('Sitemap: '.route('sitemap'), false);
    }
}
