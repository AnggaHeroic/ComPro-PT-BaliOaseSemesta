<?php

namespace Tests\Feature\Auth;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminSessionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['admin.idle_timeout' => 30, 'admin.idle_warning' => 2]);
        RateLimiter::clear('login-attempts|127.0.0.1');
        RateLimiter::clear('login-lock|127.0.0.1');
    }

    public function test_login_form_has_no_remember_me_and_ignores_it(): void
    {
        $this->get(route('login'))->assertOk()->assertDontSee('Ingat saya')->assertDontSee('name="remember"', false);

        $user = User::factory()->create();
        $response = $this->post(route('login'), ['email' => $user->email, 'password' => 'password', 'remember' => '1']);

        $this->assertAuthenticated();
        // Tidak ada cookie "ingat saya" meski field remember dikirim.
        $response->assertCookieMissing(Auth::guard('web')->getRecallerName());
    }

    public function test_failed_login_uses_generic_message_and_locks_after_three_attempts(): void
    {
        $user = User::factory()->create();
        $bad = ['email' => $user->email, 'password' => 'salah'];

        $this->post(route('login'), $bad)->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
        $this->post(route('login'), $bad)->assertSessionHasErrors('email');
        $this->post(route('login'), $bad)->assertSessionHasErrors(['lockout' => 'Terlalu banyak percobaan masuk. Coba lagi dalam beberapa menit.']);

        // Selama terkunci, kredensial benar pun ditolak.
        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('lockout');
        $this->assertGuest();
    }

    public function test_logout_redirects_to_login(): void
    {
        $this->actingAs(User::factory()->create())->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_active_session_is_refreshed_on_admin_request(): void
    {
        $this->actingAs(User::factory()->create())
            ->withSession(['admin_last_activity' => now()->subMinutes(10)->timestamp])
            ->get(route('admin.dashboard'))->assertOk();

        $this->assertGreaterThan(now()->subMinute()->timestamp, session('admin_last_activity'));
    }

    public function test_session_idle_beyond_limit_is_logged_out_with_message_and_log(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['admin_last_activity' => now()->subMinutes(31)->timestamp])
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertDatabaseHas('activity_logs', ['user_id' => $user->id, 'action' => 'timeout']);
        $this->get(route('login'))->assertSee('Anda keluar otomatis karena tidak aktif selama 30 menit.');
    }

    public function test_keep_alive_extends_session_and_clears_warning(): void
    {
        $this->actingAs(User::factory()->create())
            ->withSession(['admin_last_activity' => now()->subMinutes(29)->timestamp, 'admin_idle_warning' => true])
            ->post(route('admin.keep-alive'))->assertNoContent();

        $this->assertFalse(session()->has('admin_idle_warning'));
        $this->assertGreaterThan(now()->subMinute()->timestamp, session('admin_last_activity'));
    }

    public function test_idle_warning_aligns_server_clock_and_blocks_silent_refresh(): void
    {
        $this->actingAs(User::factory()->create())
            ->withSession(['admin_last_activity' => now()->timestamp])
            ->post(route('admin.idle-warning'), ['idle' => 28 * 60])->assertNoContent();

        $this->assertTrue(session('admin_idle_warning'));
        $this->assertEqualsWithDelta(now()->subMinutes(28)->timestamp, session('admin_last_activity'), 5);

        // Selama peringatan tampil, request biasa tidak memperpanjang sesi.
        $this->get(route('admin.dashboard'))->assertOk();
        $this->assertEqualsWithDelta(now()->subMinutes(28)->timestamp, session('admin_last_activity'), 5);
    }

    public function test_idle_warning_requires_a_valid_number(): void
    {
        $this->actingAs(User::factory()->create())->post(route('admin.idle-warning'), ['idle' => 'abc'])->assertSessionHasErrors('idle');
    }

    public function test_idle_logout_refuses_when_user_is_not_really_idle(): void
    {
        $this->actingAs(User::factory()->create())
            ->withSession(['admin_last_activity' => now()->subMinutes(5)->timestamp])
            ->post(route('admin.idle-logout'))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_idle_logout_signs_out_when_really_idle(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['admin_last_activity' => now()->subMinutes(30)->timestamp])
            ->post(route('admin.idle-logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertSame(1, ActivityLog::where('action', 'timeout')->count());
    }

    public function test_admin_pages_embed_the_idle_guard(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))
            ->assertSee('idleGuard(', false)
            ->assertSee('Sesi akan berakhir')
            ->assertSee(route('admin.idle-logout'), false);
    }

    public function test_guest_cannot_use_session_endpoints(): void
    {
        $this->post(route('admin.keep-alive'))->assertRedirect(route('login'));
        $this->post(route('admin.idle-logout'))->assertRedirect(route('login'));
    }
}
