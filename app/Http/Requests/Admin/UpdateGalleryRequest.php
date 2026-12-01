<?php

namespace App\Http\Requests\Admin;

use App\Helpers\UploadHelper;
use Illuminate\Foundation\Http\FormRequest;

/** Ubah keterangan foto dan/atau ganti gambarnya. */
class UpdateGalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', ...UploadHelper::IMAGE_RULES],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'keterangan', 'image' => 'foto pengganti'];
    }
}
