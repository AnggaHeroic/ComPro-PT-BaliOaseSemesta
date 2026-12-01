<?php

namespace Tests\Feature\Admin;

use App\Models\BusinessActivity;
use App\Models\ServiceCategory;
use App\Models\User;
use Database\Seeders\ActivityContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CategoryIconTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(ActivityContentSeeder::class);
        $this->actingAs(User::factory()->create());
    }

    public function test_form_shows_icon_picker_with_all_icons_and_custom_icon_upload(): void
    {
        $this->get(route('admin.categories.create'))
            ->assertOk()
            ->assertSee('Ikon dari daftar')
            ->assertSee('Ikon kustom (opsional)')
            ->assertSee('title="Elektronik"', false)
            ->assertSee('title="Paket Barang"', false)
            ->assertSee('name="icon"', false)
            ->assertSee('name="icon_image"', false)
            ->assertSee('name="image"', false);
    }

    public function test_category_needs_a_list_icon_or_a_custom_icon(): void
    {
        $this->post(route('admin.categories.store'), ['name' => 'Tanpa Ikon', 'status' => 'published'])
            ->assertSessionHasErrors(['icon' => 'Ikon wajib diisi.']);

        $this->post(route('admin.categories.store'), ['name' => 'Ikon Salah', 'icon' => 'tidak-ada', 'status' => 'published'])
            ->assertSessionHasErrors('icon');

        $this->post(route('admin.categories.store'), [
            'name' => 'Ikon Kustom', 'status' => 'published', 'icon_image' => UploadedFile::fake()->image('ikon.png', 600, 600),
        ])->assertSessionHasNoErrors();

        $category = ServiceCategory::where('name', 'Ikon Kustom')->firstOrFail();
        $this->assertNull($category->icon);
        $this->assertStringEndsWith('.webp', $category->icon_image);
        $this->assertSame(256, getimagesizefromstring(Storage::disk('public')->get($category->icon_image))[0]);
    }

    public function test_category_image_is_stored_and_replaced_cleanly(): void
    {
        $this->post(route('admin.categories.store'), [
            'name' => 'Dengan Gambar', 'icon' => 'cart', 'status' => 'published', 'image' => UploadedFile::fake()->image('a.jpg', 2000, 1000),
        ]);
        $category = ServiceCategory::where('name', 'Dengan Gambar')->firstOrFail();
        $old = $category->image;
        Storage::disk('public')->assertExists($old);

        $this->put(route('admin.categories.update', $category), [
            'name' => 'Dengan Gambar', 'icon' => 'cart', 'status' => 'published', 'image' => UploadedFile::fake()->image('b.jpg'),
        ]);

        $category->refresh();
        $this->assertNotSame($old, $category->image);
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($category->image);

        $this->put(route('admin.categories.update', $category), [
            'name' => 'Dengan Gambar', 'icon' => 'cart', 'status' => 'published', 'remove_image' => '1',
        ]);
        $this->assertNull($category->fresh()->image);
    }

    public function test_choosing_a_list_icon_replaces_the_custom_icon(): void
    {
        $this->post(route('admin.categories.store'), ['name' => 'Ganti Ikon', 'status' => 'published', 'icon_image' => UploadedFile::fake()->image('x.png')]);
        $category = ServiceCategory::where('name', 'Ganti Ikon')->firstOrFail();
        $custom = $category->icon_image;

        $this->put(route('admin.categories.update', $category), [
            'name' => 'Ganti Ikon', 'icon' => 'book', 'status' => 'published', 'remove_icon_image' => '1',
        ])->assertSessionHasNoErrors();

        $category->refresh();
        $this->assertSame('book', $category->icon);
        $this->assertNull($category->icon_image);
        Storage::disk('public')->assertMissing($custom);
    }

    public function test_edit_keeps_custom_icon_valid_without_list_icon(): void
    {
        $this->post(route('admin.categories.store'), ['name' => 'Tetap Kustom', 'status' => 'published', 'icon_image' => UploadedFile::fake()->image('x.png')]);
        $category = ServiceCategory::where('name', 'Tetap Kustom')->firstOrFail();

        $this->get(route('admin.categories.edit', $category))->assertOk()->assertSee('Kustom');
        $this->put(route('admin.categories.update', $category), ['name' => 'Tetap Kustom Baru', 'status' => 'published'])->assertSessionHasNoErrors();
        $this->assertNotNull($category->fresh()->icon_image);
    }

    public function test_activity_form_has_no_icon_and_public_pages_use_the_category_icon(): void
    {
        $activity = BusinessActivity::with('category')->first();
        $activity->category->update(['icon' => 'cart']);

        $this->get(route('admin.activities.edit', $activity))->assertOk()->assertDontSee('name="icon"', false);

        $this->get(route('activities.show', $activity->slug))->assertOk()->assertSee('viewBox="0 0 48 48"', false);
    }
}
