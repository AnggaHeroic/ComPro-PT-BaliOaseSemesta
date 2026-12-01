<?php

namespace App\Http\Requests\Admin;

use App\Helpers\UploadHelper;
use App\Http\Requests\Admin\Concerns\IndonesianMessages;
use Illuminate\Foundation\Http\FormRequest;

class StoreBusinessActivityRequest extends FormRequest
{
    use IndonesianMessages;

    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    protected function prepareForValidation(): void
    {
        $clean = fn ($value) => is_string($value) && trim($value) !== '' ? trim($value) : null;

        $this->merge([
            'is_published' => $this->input('status') === 'published',
            'summary' => $clean($this->summary),
            'detail' => $clean($this->detail),
        ]);
    }

    public function rules(): array
    {
        return [
            'service_category_id' => ['required', 'integer', 'exists:service_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:500'],
            'detail' => ['nullable', 'string', 'max:10000'],
            'status' => ['required', 'in:published,draft'],
            'is_published' => ['boolean'],
            'image' => ['nullable', ...UploadHelper::IMAGE_RULES],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'service_category_id' => 'Kategori',
            'name' => 'Nama aktivitas',
            'summary' => 'Ringkasan',
            'detail' => 'Detail',
            'status' => 'Status',
            'image' => 'Gambar',
        ];
    }
}
