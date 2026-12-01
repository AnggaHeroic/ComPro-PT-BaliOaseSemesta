<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\BusinessActivity;
use App\Models\ServiceCategory;
use App\Models\User;
use Database\Seeders\ActivityContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CrudLogicTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(ActivityContentSeeder::class);
        $this->actingAs(User::factory()->create(['name' => 'Budi Admin']));
    }

    public function test_forms_use_status_cards_unsaved_guard_and_danger_zone(): void
    {
        $category = ServiceCategory::first();
        $activity = BusinessActivity::first();

        $this->get(route('admin.categories.create'))->assertOk()->assertSee('data-unsaved-guard', false)->assertSee('Terbit')->assertSee('Draft')->assertSee('Kategori baru akan tampil di urutan terakhir.');
        $this->get(route('admin.categories.edit', $category))->assertOk()->assertSee('Hapus kategori');
        $this->get(route('admin.activities.edit', $activity))->assertOk()->assertSee('Hapus aktivitas')->assertSee('data-unsaved-guard', false);
    }

    public function test_activity_create_preselects_category_from_query(): void
    {
        $category = ServiceCategory::skip(1)->first();

        $this->get(route('admin.activities.create', ['category' => $category->id]))
            ->assertOk()
            ->assertSee('value="'.$category->id.'" selected', false)
            ->assertSee('Aktivitas baru akan tampil di urutan terakhir pada kategorinya.');
    }

    public function test_activity_requires_a_category(): void
    {
        $this->post(route('admin.activities.store'), ['name' => 'Tanpa Kategori', 'status' => 'published'])
            ->assertSessionHasErrors(['service_category_id' => 'Kategori wajib diisi.']);
    }

    public function test_saving_as_draft_redirects_to_draft_tab_with_explanatory_message(): void
    {
        $category = ServiceCategory::first();

        $this->post(route('admin.activities.store'), [
            'name' => 'Aktivitas Draft', 'service_category_id' => $category->id, 'status' => 'draft',
        ])->assertRedirect(route('admin.activities.index', ['status' => 'draft']))
            ->assertSessionHas('success', 'Aktivitas berhasil ditambahkan sebagai draft. Belum tampil di situs.');

        $this->post(route('admin.categories.store'), ['name' => 'Kategori Draft', 'icon' => 'cart', 'status' => 'draft'])
            ->assertRedirect(route('admin.categories.index', ['status' => 'draft']));

        $this->post(route('admin.categories.store'), ['name' => 'Kategori Terbit', 'icon' => 'cart', 'status' => 'published'])
            ->assertRedirect(route('admin.categories.index'))->assertSessionHas('success', 'Kategori berhasil ditambahkan.');
    }

    public function test_images_are_stored_as_webp(): void
    {
        $category = ServiceCategory::first();

        $this->post(route('admin.activities.store'), [
            'name' => 'Dengan Gambar', 'service_category_id' => $category->id, 'status' => 'published',
            'image' => UploadedFile::fake()->image('foto.jpg', 2400, 1200),
        ]);

        $path = BusinessActivity::where('name', 'Dengan Gambar')->value('image');
        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('public')->assertExists($path);
        $this->assertSame(1600, getimagesizefromstring(Storage::disk('public')->get($path))[0]);
    }

    public function test_activity_validation_messages_are_in_indonesian(): void
    {
        $this->post(route('admin.activities.store'), ['status' => 'published', 'icon' => 'web'])
            ->assertSessionHasErrors(['name' => 'Nama aktivitas wajib diisi.']);

        $this->post(route('admin.activities.store'), ['name' => str_repeat('a', 300), 'status' => 'published'])
            ->assertSessionHasErrors(['name' => 'Nama aktivitas maksimal 255 karakter.']);
    }

    public function test_category_delete_is_blocked_with_count_and_name(): void
    {
        $category = ServiceCategory::where('slug', 'penerbitan-media-digital')->first();

        $this->delete(route('admin.categories.destroy', $category))
            ->assertSessionHas('error', 'Kategori "Penerbitan, Media, dan Digital" masih memiliki 3 aktivitas. Pindahkan atau hapus aktivitasnya terlebih dahulu.');
    }

    public function test_deleting_activity_returns_to_the_unfiltered_list(): void
    {
        $activity = BusinessActivity::first();

        $this->delete(route('admin.activities.destroy', $activity))
            ->assertRedirect(route('admin.activities.index'))
            ->assertSessionHas('success', 'Aktivitas berhasil dihapus.');
    }

    public function test_moving_activity_to_another_category_puts_it_last_and_keeps_slug(): void
    {
        $activity = BusinessActivity::first();
        $slug = $activity->slug;
        $target = ServiceCategory::where('id', '!=', $activity->service_category_id)->first();

        $this->put(route('admin.activities.update', $activity), [
            'name' => $activity->name, 'service_category_id' => $target->id, 'status' => 'published',
        ]);

        $activity->refresh();
        $this->assertSame($slug, $activity->slug);
        $this->assertSame($target->id, $activity->service_category_id);
        $this->assertSame(BusinessActivity::max('sort_order'), $activity->sort_order);
    }

    public function test_update_is_logged_with_previous_value_and_shown_as_last_change(): void
    {
        $activity = BusinessActivity::first();
        $old = $activity->name;

        $this->put(route('admin.activities.update', $activity), [
            'name' => 'Nama Baru Aktivitas', 'service_category_id' => $activity->service_category_id, 'status' => 'draft',
        ]);

        $log = ActivityLog::where('action', 'updated')->latest('id')->first();
        $this->assertSame($old, $log->previous['name']);
        $this->assertStringContainsString('Status: Terbit → Draft', $log->detailLines()[2]);

        $this->get(route('admin.activities.edit', $activity))->assertSee('Terakhir diubah')->assertSee('Budi Admin');
        $this->get(route('admin.activity-logs.index'))->assertSee('Mengubah aktivitas usaha')->assertSee('Status: Terbit → Draft');
    }

    public function test_reorder_only_logs_once_and_sort_order_changes_are_not_logged_as_updates(): void
    {
        $ids = ServiceCategory::ordered()->pluck('id')->all();
        $before = ActivityLog::count();

        $this->put(route('admin.categories.reorder'), ['order' => array_reverse($ids)])->assertSessionHas('success');

        $this->assertSame($before + 1, ActivityLog::count());
        $this->assertSame('reordered', ActivityLog::latest('id')->first()->action);

        $category = ServiceCategory::first();
        $category->update(['sort_order' => 99]);
        $this->assertSame($before + 1, ActivityLog::count());
    }

    public function test_activity_reorder_log_names_changed_categories_only(): void
    {
        $category = ServiceCategory::where('slug', 'penerbitan-media-digital')->first();
        $ids = $category->activities()->orderBy('sort_order')->pluck('id')->all();

        $this->put(route('admin.activities.reorder'), ['orders' => [$category->id => array_reverse($ids)]]);

        $this->assertSame('Kategori: Penerbitan, Media, dan Digital', ActivityLog::where('action', 'reordered')->latest('id')->value('subject_label'));
    }

    public function test_category_description_is_saved_and_shown_on_public_category_page(): void
    {
        $category = ServiceCategory::first();

        $this->put(route('admin.categories.update', $category), ['name' => $category->name, 'description' => 'Deskripsi kategori uji.', 'icon' => 'cart', 'status' => 'published']);

        $this->get(route('activities.category', $category->slug))->assertSee('Deskripsi kategori uji.');
    }
}
