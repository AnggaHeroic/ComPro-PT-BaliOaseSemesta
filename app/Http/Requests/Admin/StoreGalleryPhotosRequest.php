<?php

namespace App\Http\Requests\Admin;

use App\Helpers\UploadHelper;
use Illuminate\Foundation\Http\FormRequest;

/** Unggah beberapa foto galeri sekaligus (images[]). */
class StoreGalleryPhotosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    public function rules(): array
    {
        return [
            'images' => ['required', 'array', 'min:1', 'max:'.config('images.gallery_max_per_upload')],
            'images.*' => ['required', ...UploadHelper::IMAGE_RULES],
        ];
    }

    public function attributes(): array
    {
        return ['images' => 'foto', 'images.*' => 'foto'];
    }

    public function messages(): array
    {
        return ['images.max' => 'Maksimal :max foto sekali unggah.'];
    }
}
