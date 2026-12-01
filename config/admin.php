<?php

/*
 * Pengaturan admin. Akun awal untuk seeder diisi lewat .env (jangan ditulis di sini atau di-commit).
 */
return [
    'name' => env('ADMIN_NAME', 'Administrator'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),

    // Logout otomatis bila tidak ada aktivitas (menit), dan berapa menit sebelumnya peringatan hitung mundur muncul.
    'idle_timeout' => (int) env('ADMIN_IDLE_TIMEOUT', 30),
    'idle_warning' => (int) env('ADMIN_IDLE_WARNING', 2),

    // Pembatasan percobaan masuk (per alamat IP): setelah gagal sebanyak max_attempts, login dikunci selama lockout_seconds.
    'login' => [
        'max_attempts' => 3,
        'lockout_seconds' => 60,
    ],
];
