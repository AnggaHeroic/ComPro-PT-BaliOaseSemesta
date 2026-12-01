<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    // Jendela hitung percobaan gagal (detik): kegagalan lama tidak ikut dihitung.
    private const ATTEMPT_WINDOW = 300;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ];
    }

    /**
     * Cocokkan kredensial. Tanpa "ingat saya": sesi berakhir saat browser ditutup atau sesi habis.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotLocked();

        if (! Auth::attempt($this->only('email', 'password'))) {
            $this->registerFailure();

            // Pesan sama untuk email salah maupun kata sandi salah, dan sisa percobaan tidak ditampilkan.
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi tidak sesuai.']);
        }

        RateLimiter::clear($this->attemptsKey());
    }

    /** @throws ValidationException */
    private function ensureIsNotLocked(): void
    {
        if (RateLimiter::tooManyAttempts($this->lockKey(), 1)) {
            $this->lockout();
        }
    }

    /** @throws ValidationException */
    private function registerFailure(): void
    {
        RateLimiter::hit($this->attemptsKey(), self::ATTEMPT_WINDOW);

        if (RateLimiter::attempts($this->attemptsKey()) < config('admin.login.max_attempts')) {
            return;
        }

        RateLimiter::clear($this->attemptsKey());
        RateLimiter::hit($this->lockKey(), config('admin.login.lockout_seconds'));

        $this->lockout();
    }

    /** @throws ValidationException */
    private function lockout(): never
    {
        event(new Lockout($this));

        throw ValidationException::withMessages([
            'lockout' => 'Terlalu banyak percobaan masuk. Coba lagi dalam beberapa menit.',
        ]);
    }

    private function attemptsKey(): string
    {
        return 'login-attempts|'.$this->ip();
    }

    private function lockKey(): string
    {
        return 'login-lock|'.$this->ip();
    }
}
