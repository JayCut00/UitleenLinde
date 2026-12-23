<?php

namespace App\Models;

use App\Enums\ToolStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

#[Fillable([
    'category_id',
    'sticker_number',
    'name',
    'photo_path',
    'description',
    'loan_period_days',
    'safety_warning',
    'status',
])]
class Tool extends Model
{
    use SoftDeletes;

    public const MAX_NAME_LENGTH = 255;
    public const MAX_DESCRIPTION_LENGTH = 255;
    public const MAX_SAFETY_WARNING_LENGTH = 1000;
    public const MIN_LOAN_PERIOD_DAYS = 1;
    public const MAX_LOAN_PERIOD_DAYS = 30;
    public const MAX_PHOTO_KB = 5120;

    /**@var list<string> */
    protected $appends = ['status_label'];

    /**@return Attribute<string, never> */
    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn(): string => $this->status->label());
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ToolStatus::class,
        ];
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return HasMany<Accessory, $this> */
    public function accessories(): HasMany
    {
        return $this->hasMany(Accessory::class);
    }
}
