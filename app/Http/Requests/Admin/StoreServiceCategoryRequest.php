<?php

namespace App\Http\Requests\Admin;

use App\Helpers\UploadHelper;
use App\Http\Requests\Admin\Concerns\IndonesianMessages;
use App\Models\ServiceCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceCategoryRequest extends FormRequest
{
    use IndonesianMessages;

    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    protected function prepareForValidation(): void
    {
        $description = is_string($this->description) ? trim($this->description) : null;
        $icon = is_string($this->icon) ? trim($this->icon) : null;

        $this->merge([
            'is_published' => $this->input('status') === 'published',
            'description' => $description === '' ? null : $description,
            'icon' => $icon === '' ? null : $icon,
            'remove_image' => $this->boolean('remove_image'),
            'remove_icon_image' => $this->boolean('remove_icon_image'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            // Ikon dari daftar wajib kecuali kategori memakai ikon kustom.
            'icon' => [Rule::requiredIf(! $this->hasCustomIcon()), 'nullable', 'string', Rule::in(array_keys(ServiceCategory::ICONS))],
            'status' => ['required', 'in:published,draft'],
            'is_published' => ['boolean'],
            'image' => ['nullable', ...UploadHelper::IMAGE_RULES],
            'remove_image' => ['boolean'],
            'icon_image' => ['nullable', ...UploadHelper::IMAGE_RULES],
            'remove_icon_image' => ['boolean'],
        ];
    }

    /** Ada ikon kustom yang akan dipakai: berkas baru diunggah, atau yang tersimpan tidak dihapus. */
    private function hasCustomIcon(): bool
    {
        $category = $this->route('category');

        return $this->hasFile('icon_image')
            || ($category instanceof ServiceCategory && $category->icon_image && ! $this->boolean('remove_icon_image'));
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama kategori',
            'description' => 'Deskripsi',
            'icon' => 'Ikon',
            'status' => 'Status',
            'image' => 'Gambar',
            'icon_image' => 'Ikon kustom',
        ];
    }
}
