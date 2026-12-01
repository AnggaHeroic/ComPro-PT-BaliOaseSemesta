<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\IdleWarningRequest;
use App\Services\IdleSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Titik komunikasi komponen idle-guard (browser) dengan sesi di server. */
class SessionActivityController extends Controller
{
    public function __construct(private IdleSessionService $idleSession) {}

    /** Denyut dari browser (pengguna masih aktif atau menekan "Tetap masuk"). */
    public function keepAlive(Request $request): Response
    {
        $this->idleSession->keepAlive($request->session());

        return response()->noContent();
    }

    /** Browser mulai menampilkan peringatan; lama tidak aktif dikirim agar jam server ikut selaras. */
    public function idleWarning(IdleWarningRequest $request): Response
    {
        $this->idleSession->markWarning($request->session(), $request->validated('idle'));

        return response()->noContent();
    }

    /** Hitung mundur selesai di browser. Server memastikan memang sudah tidak aktif sebelum mengeluarkan. */
    public function idleLogout(Request $request): RedirectResponse
    {
        if (! $this->idleSession->reallyIdle($request->session())) {
            return redirect()->back(fallback: route('admin.dashboard'));
        }

        $this->idleSession->expire($request->user(), $request->session());

        return redirect()->route('login');
    }
}
