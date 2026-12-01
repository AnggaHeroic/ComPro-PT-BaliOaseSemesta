<?php

namespace Tests\Feature\Admin;

use App\Models\BusinessActivity;
use App\Models\Gallery;
use App\Models\User;
use Database\Seeders\ActivityContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    private BusinessActivity $activity;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(ActivityContentSeeder::class);
        $this->activity = BusinessActivity::first();
        $this->actingAs(User::factory()->create());
    }

    private function emptyActivity(): BusinessActivity
    {
        $this->activity->galleries()->delete();

        return $this->activity;
    }

    public function test_index_lists_activities_with_photo_counts_and_filters(): void
    {
        $this->get(route('admin.galleries.index'))
            ->assertOk()
            ->assertSee($this->activity->name)
            ->assertSee('8 / 24')
            ->assertSee('Kelola galeri');

        $this->get(route('admin.galleries.index', ['q' => 'tidak-ada-aktivitas-ini']))->assertOk()->assertSee('Tidak ada aktivitas yang cocok');
    }

    public function test_show_page_lists_photos_with_upload_form(): void
    {
        $this->get(route('admin.galleries.show', $this->activity))
            ->assertOk()
            ->assertSee('Tambah foto')
            ->assertSee('name="images[]"', false)
            ->assertSee('Foto (8)');

        $this->get(route('admin.galleries.show', $this->emptyActivity()))->assertOk()->assertSee('Galeri masih kosong');
    }

    public function test_multiple_photos_can_be_uploaded_at_once_and_show_on_the_public_detail_page(): void
    {
        $activity = $this->emptyActivity();

        $this->post(route('admin.galleries.store', $activity), [
            'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.png')],
        ])->assertRedirect(route('admin.galleries.show', $activity))->assertSessionHas('success');

        $photos = $activity->galleries()->get();
        $this->assertCount(2, $photos);
        $this->assertSame([1, 2], $photos->pluck('sort_order')->all());
        Storage::disk('public')->assertExists($photos[0]->image);

        $this->get(route('activities.show', $activity->slug))->assertSee('storage/'.$photos[1]->image, false);
    }

    public function test_upload_is_limited_per_request_and_per_activity(): void
    {
        $activity = $this->emptyActivity();
        $files = fn (int $n) => array_map(fn ($i) => UploadedFile::fake()->image("f{$i}.jpg"), range(1, $n));

        $this->post(route('admin.galleries.store', $activity), ['images' => $files(11)])->assertSessionHasErrors('images');

        config(['images.gallery_max_per_activity' => 3]);
        $this->post(route('admin.galleries.store', $activity), ['images' => $files(2)])->assertSessionHas('success');
        $this->post(route('admin.galleries.store', $activity), ['images' => $files(2)])->assertSessionHas('error');
        $this->assertSame(2, $activity->galleries()->count());
    }

    public function test_upload_rejects_non_images(): void
    {
        $this->post(route('admin.galleries.store', $this->activity), ['images' => [UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')]])
            ->assertSessionHasErrors('images.0');
    }

    public function test_caption_and_image_of_a_photo_can_be_changed(): void
    {
        $activity = $this->emptyActivity();
        $this->post(route('admin.galleries.store', $activity), ['images' => [UploadedFile::fake()->image('lama.jpg')]]);
        $photo = $activity->galleries()->first();
        $old = $photo->image;

        $this->put(route('admin.galleries.update', $photo), ['title' => 'Keterangan baru', 'image' => UploadedFile::fake()->image('baru.jpg')])
            ->assertSessionHas('success');

        $photo->refresh();
        $this->assertSame('Keterangan baru', $photo->title);
        $this->assertNotSame($old, $photo->image);
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($photo->image);
    }

    public function test_photo_can_be_deleted_with_its_file(): void
    {
        $activity = $this->emptyActivity();
        $this->post(route('admin.galleries.store', $activity), ['images' => [UploadedFile::fake()->image('x.jpg')]]);
        $photo = $activity->galleries()->first();

        $this->delete(route('admin.galleries.destroy', $photo))->assertSessionHas('success');

        $this->assertModelMissing($photo);
        Storage::disk('public')->assertMissing($photo->image);
    }

    public function test_reorder_saves_new_order_for_one_activity(): void
    {
        $ids = $this->activity->galleries()->pluck('id')->all();
        $new = array_reverse($ids);

        $this->put(route('admin.galleries.reorder', $this->activity), ['order' => $new])
            ->assertRedirect(route('admin.galleries.show', $this->activity))->assertSessionHas('success');

        $this->assertSame($new, $this->activity->galleries()->pluck('id')->all());
    }

    public function test_reorder_with_photos_of_another_activity_is_rejected(): void
    {
        $other = Gallery::where('business_activity_id', '!=', $this->activity->id)->first();
        $ids = $this->activity->galleries()->pluck('id')->all();
        $ids[0] = $other->id;

        $this->put(route('admin.galleries.reorder', $this->activity), ['order' => $ids])->assertSessionHas('error');
    }
}
