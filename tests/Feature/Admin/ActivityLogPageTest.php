<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\ServiceCategory;
use App\Models\User;
use Database\Seeders\ActivityContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ActivityLogPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('login-attempts|127.0.0.1');
        RateLimiter::clear('login-lock|127.0.0.1');
    }

    public function test_login_logout_and_idle_logout_are_recorded_without_duplicate_logout(): void
    {
        $user = User::factory()->create(['password' => 'rahasia-123']);

        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia-123']);
        $this->assertSame(1, ActivityLog::where('action', 'login')->where('user_id', $user->id)->count());

        $this->post('/logout');
        $this->assertSame(1, ActivityLog::where('action', 'logout')->count());

        config(['admin.idle_timeout' => 30]);
        $this->actingAs($user)
            ->withSession(['admin_last_activity' => now()->subMinutes(31)->timestamp])
            ->get(route('admin.dashboard'));

        $this->assertSame(1, ActivityLog::where('action', 'timeout')->count());
        $this->assertSame(1, ActivityLog::where('action', 'logout')->count(), 'Keluar otomatis tidak boleh ikut tercatat sebagai Keluar biasa.');
    }

    public function test_tabs_menu_action_search_and_date_filters_narrow_the_list(): void
    {
        $this->seed(ActivityContentSeeder::class);
        $user = User::factory()->create(['name' => 'Budi Admin']);
        $this->actingAs($user);
        ServiceCategory::first()->update(['name' => 'Kategori Diubah Admin']);
        ActivityLog::create(['user_id' => $user->id, 'action' => 'login', 'subject_type' => User::class, 'subject_id' => $user->id, 'subject_label' => 'Budi Admin']);

        $this->get(route('admin.activity-logs.index'))->assertOk()->assertSee('Mengubah kategori usaha')->assertSee('Masuk ke dashboard');

        $this->get(route('admin.activity-logs.index', ['jenis' => 'akses']))->assertOk()->assertSee('Masuk ke dashboard')->assertDontSee('Mengubah kategori usaha');
        $this->get(route('admin.activity-logs.index', ['jenis' => 'konten', 'menu' => 'Kategori Usaha']))->assertSee('Mengubah kategori usaha');
        $this->get(route('admin.activity-logs.index', ['action' => 'login']))->assertSee('Masuk ke dashboard')->assertDontSee('Mengubah kategori usaha');
        $this->get(route('admin.activity-logs.index', ['q' => 'Kategori Diubah']))->assertSee('Mengubah kategori usaha');
        $this->get(route('admin.activity-logs.index', ['dari' => now()->addDays(2)->toDateString()]))->assertSee('Tidak ada catatan yang cocok');
        $this->get(route('admin.activity-logs.index', ['dari' => 'bukan-tanggal']))->assertSessionHasErrors('dari');
    }
}
