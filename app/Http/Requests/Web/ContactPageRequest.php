<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class ContactPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // halaman publik
    }

    // Perihal datang dari tautan (mis. tombol di halaman detail aktivitas), jadi dipangkas diam-diam, bukan ditolak.
    protected function prepareForValidation(): void
    {
        $subject = $this->query('perihal');

        $this->merge(['perihal' => is_string($subject) ? Str::limit(trim($subject), 100, '') : null]);
    }

    public function rules(): array
    {
        return ['perihal' => ['nullable', 'string', 'max:100']];
    }
}
