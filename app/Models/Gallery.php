<?php

namespace App\Models;

use App\Helpers\UploadHelper;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    use LogsActivity;

    protected $fillable = ['business_activity_id', 'title', 'description', 'image', 'sort_order'];

    public function activity(): BelongsTo
    {
        return $this->belongsTo(BusinessActivity::class, 'business_activity_id');
    }

    public function activityLabel(): string
    {
        return $this->title ?: 'Foto '.($this->activity?->name ?? '#'.$this->getKey());
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => UploadHelper::url($this->image));
    }
}
