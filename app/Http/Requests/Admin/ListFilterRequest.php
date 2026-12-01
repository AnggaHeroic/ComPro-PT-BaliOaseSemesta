<?php

namespace App\Http\Requests\Admin;

use App\Models\ActivityLog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer'],
            'activity' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:published,draft'],
            'reorder' => ['nullable', 'boolean'],
            'action' => ['nullable', Rule::in(array_keys(ActivityLog::actions()))],
            'jenis' => ['nullable', Rule::in(array_keys(ActivityLog::groups()))],
            'menu' => ['nullable', Rule::in(ActivityLog::menus())],
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d'],
        ];
    }
}
