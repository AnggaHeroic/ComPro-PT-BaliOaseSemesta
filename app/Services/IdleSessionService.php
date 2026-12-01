<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;

/**
 * Logout otomatis admin yang tidak aktif. Sesi diberikan lewat parameter (middleware/controller yang memegang request);
 * service ini tidak memanggil session() sendiri.
 */
class IdleSessionService
{
    private const LAST_ACTIVITY_KEY = 'admin_last_activity';

    private const WARNING_KEY = 'admin_idle_warning';

    // Toleransi (detik) selisih jam browser dan server saat browser meminta logout.
    private const CLOCK_TOLERANCE = 60;

    public function __construct(private ActivityLogService $logs) {}

    public function timeoutMinutes(): int
    {
        return max(1, config('admin.idle_timeout'));
    }

    public function warningMinutes(): int
    {
        return max(1, min(config('admin.idle_warning'), $this->timeoutMinutes()));
    }

    /** Sudah melewati batas tidak aktif? Sesi tanpa catatan aktivitas dianggap baru. */
    public function isExpired(Session $session): bool
    {
        $idle = $this->idleSeconds($session);

        return $idle !== null && $idle >= $this->limit();
    }

    /** Catat aktivitas. Saat peringatan tampil, hanya tombol "Tetap masuk" yang memperpanjang sesi. */
    public function touch(Session $session): void
    {
        if (! $session->get(self::WARNING_KEY)) {
            $session->put(self::LAST_ACTIVITY_KEY, now()->timestamp);
        }
    }

    public function keepAlive(Session $session): void
    {
        $session->forget(self::WARNING_KEY);
        $session->put(self::LAST_ACTIVITY_KEY, now()->timestamp);
    }

    /** Browser menampilkan peringatan: samakan jam aktivitas server dengan hitungan browser. */
    public function markWarning(Session $session, int $idleSeconds): void
    {
        $session->put(self::LAST_ACTIVITY_KEY, now()->timestamp - min($this->limit(), $idleSeconds));
        $session->put(self::WARNING_KEY, true);
    }

    /** Layak di-logout atas permintaan browser (dengan toleransi selisih jam)? */
    public function reallyIdle(Session $session): bool
    {
        $idle = $this->idleSeconds($session);

        return $idle === null || $idle >= $this->limit() - self::CLOCK_TOLERANCE;
    }

    /** Catat, keluarkan akun, dan siapkan pesan untuk halaman login. */
    public function expire(User $user, Session $session): void
    {
        $minutes = $this->timeoutMinutes();
        $this->logs->record(ActivityLog::ACTION_TIMEOUT, User::class, $user->getKey(), $user->name, ['minutes' => $minutes], $user->getKey());

        // Penanda untuk listener Logout: catatan "Keluar" biasa tidak perlu menyusul catatan keluar otomatis.
        $session->put('admin_idle_logout', true);

        Auth::guard('web')->logout();
        $session->invalidate();
        $session->regenerateToken();
        $session->flash('status', 'Anda keluar otomatis karena tidak aktif selama '.$minutes.' menit. Silakan masuk kembali.');
    }

    private function limit(): int
    {
        return $this->timeoutMinutes() * 60;
    }

    private function idleSeconds(Session $session): ?int
    {
        $last = $session->get(self::LAST_ACTIVITY_KEY);

        return $last === null ? null : max(0, now()->timestamp - (int) $last);
    }
}
