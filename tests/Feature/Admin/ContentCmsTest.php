<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\BusinessActivity;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Services\PageContentService;
use Database\Seeders\ActivityContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(ActivityContentSeeder::class);
    }

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_seeder_moves_config_data_to_database_and_is_repeatable(): void
    {
        $this->seed(ActivityContentSeeder::class);

        $this->assertSame(7, BusinessActivity::count());
        $this->assertSame(3, ServiceCategory::count());
        $this->assertSame(7 * 8, Gallery::count());
    }

    public function test_guest_cannot_open_cms_pages(): void
    {
        foreach (['admin.categories.index', 'admin.activities.index', 'admin.galleries.index'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
        $this->get(route('admin.pages.edit', 'about'))->assertRedirect(route('login'));
    }

    public function test_cms_list_pages_render(): void
    {
        $this->actingAs($this->admin());

        $this->get(route('admin.categories.index'))->assertOk()->assertSee('Perdagangan Besar');
        $this->get(route('admin.activities.index'))->assertOk()->assertSee('Penerbitan Buku');
        $this->get(route('admin.activities.index', ['status' => 'draft']))->assertOk()->assertDontSee('Penerbitan Buku');
        $this->get(route('admin.galleries.index'))->assertOk()->assertSee('Kelola galeri');
        $this->get(route('admin.activities.create'))->assertOk();
        $this->get(route('admin.categories.create'))->assertOk();
    }

    public function test_admin_can_create_activity_and_it_appears_on_the_public_site(): void
    {
        $category = ServiceCategory::first();

        $this->actingAs($this->admin())->post(route('admin.activities.store'), [
            'name' => 'Jasa Konsultasi Baru',
            'service_category_id' => $category->id,
            'summary' => 'Ringkasan baru.',
            'detail' => "Paragraf satu.\n\nParagraf dua.",
            'status' => 'published',
            'image' => UploadedFile::fake()->image('foto.jpg'),
        ])->assertRedirect(route('admin.activities.index'));

        $activity = BusinessActivity::where('name', 'Jasa Konsultasi Baru')->firstOrFail();
        $this->assertSame('jasa-konsultasi-baru', $activity->slug);
        $this->assertSame(8, $activity->sort_order);
        Storage::disk('public')->assertExists($activity->image);

        $this->get('/layanan-jasa')->assertSee('Jasa Konsultasi Baru');
        $this->get(route('activities.show', $activity->slug))->assertOk()->assertSee('Paragraf satu.')->assertSee('Paragraf dua.');
    }

    public function test_draft_activity_is_hidden_from_public_site(): void
    {
        $activity = BusinessActivity::first();
        $activity->update(['is_published' => false]);

        $this->get('/layanan-jasa')->assertDontSee($activity->name);
        $this->get(route('activities.show', $activity->slug))->assertNotFound();
    }

    public function test_admin_can_update_activity_keeping_the_slug(): void
    {
        $activity = BusinessActivity::first();
        $slug = $activity->slug;

        $this->actingAs($this->admin())->put(route('admin.activities.update', $activity), [
            'name' => 'Nama Diubah',
            'service_category_id' => $activity->service_category_id,
            'status' => 'published',
            'remove_image' => '1',
        ])->assertRedirect(route('admin.activities.index'));

        $activity->refresh();
        $this->assertSame('Nama Diubah', $activity->name);
        $this->assertSame($slug, $activity->slug);
        $this->assertNull($activity->image);
    }

    public function test_activity_list_filter_is_kept_through_edit_update_and_delete(): void
    {
        $this->actingAs($this->admin());
        $activity = BusinessActivity::first();
        $other = ServiceCategory::where('id', '!=', $activity->service_category_id)->first();
        $filter = ['category' => $other->id, 'q' => 'abc'];

        // Tanpa filter: tautan ke form tidak membawa filter apa pun.
        $this->get(route('admin.activities.index'))->assertOk()
            ->assertSee(route('admin.activities.edit', $activity), false);

        // Dengan filter: tautan Ubah, Batal, dan aksi form membawa filter yang sama.
        $this->get(route('admin.activities.edit', [$activity, ...$filter]))->assertOk()
            ->assertSee(e(route('admin.activities.update', [$activity, ...$filter])), false)
            ->assertSee(e(route('admin.activities.index', $filter)), false);

        $payload = ['name' => 'Nama Baru', 'service_category_id' => $activity->service_category_id, 'status' => 'published'];
        $this->put(route('admin.activities.update', [$activity, ...$filter]), $payload)
            ->assertRedirect(route('admin.activities.index', $filter));
        $this->delete(route('admin.activities.destroy', [$activity, ...$filter]))
            ->assertRedirect(route('admin.activities.index', $filter));
    }

    public function test_reorder_mode_renders_with_handles_for_each_list(): void
    {
        $this->actingAs($this->admin());
        $activity = BusinessActivity::first();

        $this->get(route('admin.categories.index', ['reorder' => 1]))->assertOk()->assertSee('Simpan urutan')->assertSee('data-drag-handle', false);
        $this->get(route('admin.activities.index', ['reorder' => 1]))->assertOk()->assertSee('Simpan urutan')->assertSee('orders[', false);
        $this->get(route('admin.galleries.show', [$activity, 'reorder' => 1]))->assertOk()->assertSee('data-drag-handle', false)->assertSee('Simpan urutan');

        // Saat daftar disaring, mode atur urutan tidak aktif.
        $this->get(route('admin.activities.index', ['reorder' => 1, 'status' => 'draft']))->assertOk()->assertDontSee('Simpan urutan');
    }

    public function test_category_reorder_saves_new_order(): void
    {
        $ids = ServiceCategory::ordered()->pluck('id')->all();
        $new = [$ids[2], $ids[0], $ids[1]];

        $this->actingAs($this->admin())->put(route('admin.categories.reorder'), ['order' => $new])
            ->assertRedirect(route('admin.categories.index'))->assertSessionHas('success');

        $this->assertSame($new, ServiceCategory::ordered()->pluck('id')->all());
    }

    public function test_activity_reorder_keeps_other_categories_and_global_order_consistent(): void
    {
        $category = ServiceCategory::where('slug', 'penerbitan-media-digital')->first();
        $ids = $category->activities()->orderBy('sort_order')->pluck('id')->all();
        $others = BusinessActivity::where('service_category_id', '!=', $category->id)->orderBy('sort_order')->pluck('id', 'sort_order')->all();

        $this->actingAs($this->admin())
            ->put(route('admin.activities.reorder'), ['orders' => [$category->id => [$ids[2], $ids[1], $ids[0]]]])
            ->assertSessionHas('success');

        $this->assertSame([$ids[2], $ids[1], $ids[0]], $category->activities()->orderBy('sort_order')->pluck('id')->all());
        $this->assertSame($others, BusinessActivity::where('service_category_id', '!=', $category->id)->orderBy('sort_order')->pluck('id', 'sort_order')->all());
    }

    public function test_reorder_with_stale_list_is_rejected(): void
    {
        $ids = ServiceCategory::ordered()->pluck('id')->all();

        $this->actingAs($this->admin())->put(route('admin.categories.reorder'), ['order' => [$ids[0], $ids[1]]])
            ->assertSessionHas('error');

        $this->assertSame($ids, ServiceCategory::ordered()->pluck('id')->all());
    }

    public function test_reorder_validates_payload(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.categories.reorder'), ['order' => ['x', 'x']])
            ->assertSessionHasErrors(['order.0', 'order.1']);
    }

    public function test_sidebar_groups_menu_by_section(): void
    {
        $this->actingAs($this->admin())->get(route('admin.dashboard'))
            ->assertSeeInOrder(['Utama', 'Dashboard', 'Konten', 'Kategori Layanan', 'Aktivitas Usaha', 'Galeri', 'Isi Halaman', 'Beranda', 'Tentang Kami', 'Layanan & Jasa', 'Kontak', 'Umum', 'Sistem', 'Riwayat Aktivitas']);
    }

    public function test_category_with_activities_cannot_be_deleted_but_empty_one_can(): void
    {
        $this->actingAs($this->admin());
        $used = ServiceCategory::first();

        $this->delete(route('admin.categories.destroy', $used))->assertSessionHas('error');
        $this->assertModelExists($used);

        $empty = ServiceCategory::create(['name' => 'Kosong', 'slug' => 'kosong', 'sort_order' => 9]);
        $this->delete(route('admin.categories.destroy', $empty))->assertSessionHas('success');
        $this->assertModelMissing($empty);
    }

    public function test_deleting_activity_removes_its_gallery(): void
    {
        $activity = BusinessActivity::first();

        $this->actingAs($this->admin())->delete(route('admin.activities.destroy', $activity))->assertRedirect();

        $this->assertModelMissing($activity);
        $this->assertSame(0, Gallery::where('business_activity_id', $activity->id)->count());
    }

    public function test_page_content_edit_overrides_public_page_and_reset_restores_default(): void
    {
        $this->actingAs($this->admin());
        $default = config('page_contents.about.sections.direction.fields.vision_text.default');

        $this->get(route('admin.pages.edit', 'about'))->assertOk()->assertSee('Visi dan misi')->assertSee('Pratinjau di website');

        $this->put(route('admin.pages.update', 'about'), $this->aboutPayload(['vision_text' => 'Visi baru perusahaan yang diubah admin.']))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.pages.edit', 'about'));

        $this->get('/tentang-kami')->assertSee('Visi baru perusahaan yang diubah admin.');
        $this->assertTrue(ActivityLog::where('action', 'updated')->where('subject_type', Page::class)->exists());

        $this->delete(route('admin.pages.reset', 'about'))->assertRedirect();
        $this->get('/tentang-kami')->assertDontSee('Visi baru perusahaan yang diubah admin.')->assertSee($default);
        $this->assertTrue(ActivityLog::where('action', 'reset')->exists());
    }

    public function test_set_default_makes_saved_content_the_reset_target_and_can_be_cleared(): void
    {
        $this->actingAs($this->admin());
        $factory = config('page_contents.about.sections.direction.fields.vision_text.default');

        $this->put(route('admin.pages.update', 'about'), $this->aboutPayload(['vision_text' => 'Visi acuan baru.']))->assertSessionHasNoErrors();
        $this->post(route('admin.pages.default.set', 'about'))->assertRedirect();

        $this->put(route('admin.pages.update', 'about'), $this->aboutPayload(['vision_text' => 'Visi sementara.']))->assertSessionHasNoErrors();
        $this->get('/tentang-kami')->assertSee('Visi sementara.');

        $this->delete(route('admin.pages.reset', 'about'))->assertRedirect();
        $this->get('/tentang-kami')->assertSee('Visi acuan baru.')->assertDontSee('Visi sementara.');

        $this->delete(route('admin.pages.default.clear', 'about'))->assertRedirect();
        $this->get('/tentang-kami')->assertSee('Visi acuan baru.');

        $this->delete(route('admin.pages.reset', 'about'))->assertRedirect();
        $this->get('/tentang-kami')->assertSee($factory);
    }

    public function test_general_page_updates_contact_links_across_the_site(): void
    {
        $this->actingAs($this->admin())->put(route('admin.pages.update', 'general'), $this->generalPayload([
            'email' => 'baru@example.com',
            'phone' => '081234567890',
            'address' => 'Alamat baru',
        ]))->assertSessionHasNoErrors()->assertRedirect();

        $this->get('/kontak')
            ->assertSee('mailto:baru@example.com', false)
            ->assertSee('tel:+6281234567890', false);
        $this->get('/')->assertSee('baru@example.com');
    }

    public function test_company_logo_can_be_replaced_and_restored_across_the_site(): void
    {
        $this->actingAs($this->admin());
        $this->get('/')->assertSee('images/logo.png', false);

        $payload = $this->generalPayload();
        $payload['image_logo'] = UploadedFile::fake()->image('logo-baru.png', 200, 200);
        $this->put(route('admin.pages.update', 'general'), $payload)->assertSessionHasNoErrors();

        $path = Page::where('slug', 'general')->firstOrFail()->content['logo'];
        Storage::disk('public')->assertExists($path);
        $this->get('/')->assertSee($path, false)->assertDontSee('images/logo.png', false);
        $this->get(route('admin.dashboard'))->assertSee($path, false);

        $reset = $this->generalPayload();
        $reset['remove_image_logo'] = '1';
        $this->put(route('admin.pages.update', 'general'), $reset)->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($path);
        $this->get('/')->assertSee('images/logo.png', false);
    }

    public function test_page_content_validates_fields_and_unknown_page_is_404(): void
    {
        $this->actingAs($this->admin());

        $this->put(route('admin.pages.update', 'general'), $this->generalPayload(['email' => 'bukan-email']))->assertSessionHasErrors('content.email');
        $this->put(route('admin.pages.update', 'about'), $this->aboutPayload(['hero_title' => 'Judul *tidak berpasangan']))->assertSessionHasErrors('content.hero_title');
        $this->get('/admin/pages/tidak-ada')->assertNotFound();
    }

    public function test_section_preview_renders_unsaved_input_without_saving(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.pages.preview', ['page' => 'about', 'section' => 'direction']), ['content' => ['vision_text' => 'Visi hanya pratinjau.']])
            ->assertOk()
            ->assertSee('Visi hanya pratinjau.')
            ->assertSee('data-cms-section="direction"', false);

        $this->get('/tentang-kami')->assertDontSee('Visi hanya pratinjau.');
        $this->post(route('admin.pages.preview', ['page' => 'about', 'section' => 'bukan-bagian']))->assertNotFound();
    }

    public function test_every_page_editor_and_preview_target_renders(): void
    {
        $this->actingAs($this->admin());

        foreach (array_keys(config('page_contents')) as $page) {
            $this->get(route('admin.pages.edit', $page))->assertOk();

            foreach (app(PageContentService::class)->previewTargets($page) as $section) {
                $this->post(route('admin.pages.preview', compact('page', 'section')), ['content' => []])->assertOk();
            }
        }
    }

    /** Isian lengkap halaman Tentang Kami dari teks bawaan, dengan beberapa nilai ditimpa. */
    private function aboutPayload(array $override = []): array
    {
        return $this->payload('about', $override);
    }

    private function generalPayload(array $override = []): array
    {
        return $this->payload('general', $override);
    }

    private function payload(string $page, array $override): array
    {
        $content = [];

        foreach (app(PageContentService::class)->fields($page) as $key => $field) {
            if (($field['type'] ?? 'text') !== 'image') {
                $content[$key] = $field['default'] ?? '';
            }
        }

        return ['content' => [...$content, ...$override]];
    }
}
