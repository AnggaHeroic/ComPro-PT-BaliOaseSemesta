<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\BusinessActivity;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.activity-logs.index'))->assertRedirect(route('login'));
    }

    public function test_dashboard_shows_summary_and_navigation(): void
    {
        $user = User::factory()->create(['name' => 'Budi Admin']);
        BusinessActivity::create(['name' => 'Aktivitas Contoh', 'slug' => 'aktivitas-contoh', 'sort_order' => 1, 'is_published' => true]);

        $this->actingAs($user)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Selamat datang, Budi Admin')
            ->assertSee('Aktivitas usaha')
            ->assertSee('Aktivitas Contoh')
            ->assertSee('Unggah foto')
            ->assertSee(route('admin.galleries.index'), false)
            ->assertSee(route('admin.activity-logs.index'), false);
    }

    public function test_activity_log_page_lists_entries_with_labels(): void
    {
        $user = User::factory()->create(['name' => 'Budi Admin']);
        ActivityLog::create(['user_id' => $user->id, 'action' => 'created', 'subject_type' => Gallery::class, 'subject_id' => 7, 'subject_label' => 'Foto Kantor']);

        $this->actingAs($user)->get(route('admin.activity-logs.index'))
            ->assertOk()
            ->assertSee('Budi Admin')
            ->assertSee('Ditambah')
            ->assertSee('Menambah foto galeri')
            ->assertSee('Foto Kantor');
    }

    public function test_login_page_renders_branded_form(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Masuk ke Admin')->assertSee('Kembali ke situs')->assertDontSee('Tampilkan kata sandi')
            ->assertSee('type="password"', false);
    }
}
