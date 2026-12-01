<?php

namespace App\Helpers;

use Illuminate\Http\RedirectResponse;

class RedirectHelper
{
    public static function success(string $route, string $message, array $params = []): RedirectResponse
    {
        return redirect()->route($route, $params)->with('success', $message);
    }

    /** Kembali ke halaman sebelumnya dengan pesan sukses (mis. aksi per baris di halaman yang sama). */
    public static function successBack(string $message): RedirectResponse
    {
        return back()->with('success', $message);
    }

    /**
     * Ke halaman tertentu (bukan kembali) dengan pesan galat.
     *
     * @param  array<string, mixed>  $params  parameter route tujuan
     */
    public static function failureTo(string $route, string $message, array $params = []): RedirectResponse
    {
        return redirect()->route($route, $params)->with('error', $message);
    }

    /** Kembali ke halaman sebelumnya dengan pesan galat; $keepInput mempertahankan isian form. */
    public static function failure(string $message, bool $keepInput = false): RedirectResponse
    {
        $response = back();

        return ($keepInput ? $response->withInput() : $response)->with('error', $message);
    }

    /**
     * Setelah menyimpan: bila berstatus Terbit, pesan apa adanya. Bila Draft, pesan menjelaskan belum tampil di situs
     * dan daftar dibuka pada tab Draft agar data barunya langsung terlihat.
     */
    public static function afterSave(string $route, bool $published, string $message, array $params = []): RedirectResponse
    {
        if ($published) {
            return self::success($route, $message, $params);
        }

        return self::success($route, rtrim($message, '.').' sebagai draft. Belum tampil di situs.', [...$params, 'status' => 'draft']);
    }
}
