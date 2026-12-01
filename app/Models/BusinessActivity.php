<?php

namespace App\Models;

use App\Helpers\UploadHelper;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessActivity extends Model
{
    use LogsActivity;

    protected $fillable = ['service_category_id', 'name', 'slug', 'summary', 'detail', 'image', 'sort_order', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** URL gambar: URL penuh dipakai apa adanya, path upload lewat disk public, kosong memakai foto placeholder. */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => UploadHelper::url($this->image) ?? 'https://picsum.photos/id/1048/1600/1000');
    }
}
