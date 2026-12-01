<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** Urutan aktivitas per kategori: orders[id_kategori][] berisi id aktivitas dari atas ke bawah (0 = tanpa kategori). */
class ReorderActivitiesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    public function rules(): array
    {
        return [
            'orders' => ['required', 'array', 'min:1'],
            'orders.*' => ['array', 'min:1'],
            'orders.*.*' => ['integer', 'distinct'],
        ];
    }
}
