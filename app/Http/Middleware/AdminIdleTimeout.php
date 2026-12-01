<?php

namespace App\Http\Middleware;

use App\Services\IdleSessionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Keluarkan admin yang melewati batas tidak aktif; setiap request admin lainnya menyegarkan waktu aktif. */
class AdminIdleTimeout
{
    public function __construct(private IdleSessionService $idleSession) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return $next($request);
        }

        if ($this->idleSession->isExpired($request->session())) {
            $this->idleSession->expire($user, $request->session());

            return redirect()->route('login');
        }

        $this->idleSession->touch($request->session());

        return $next($request);
    }
}
