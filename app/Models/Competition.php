<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'created_by',
    'type',
    'name',
    'title',
    'sub_title',
    'background_image',
    'about',
    'start_date',
    'end_date',
    'last_day_of_join',
    'total_goal',
    'daily_goal',
    'is_enabled',
])]
class Competition extends Model
{
    public const TYPE_ZIKAR = 'zikar';

    public const TYPE_ROZA = 'roza';

    public const TYPE_QURAN = 'quran';

    public const TYPE_NAMAZ = 'namaz';

    public const TYPE_HAJJ = 'hajj';

    public const TYPE_ZAKAT = 'zakat';

    public const TYPES = [
        self::TYPE_ZIKAR,
        self::TYPE_ROZA,
        self::TYPE_QURAN,
        self::TYPE_NAMAZ,
        self::TYPE_HAJJ,
        self::TYPE_ZAKAT,
    ];

    public const ENABLED_TYPES = [
        self::TYPE_ZIKAR,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'last_day_of_join' => 'date',
            'total_goal' => 'integer',
            'daily_goal' => 'integer',
            'is_enabled' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('joined_at');
    }

    /**
     * @return HasMany<CompetitionZikarEntry, $this>
     */
    public function zikarEntries(): HasMany
    {
        return $this->hasMany(CompetitionZikarEntry::class);
    }

    /**
     * @param  Builder<Competition>  $query
     * @return Builder<Competition>
     */
    public function scopeEnabled(Builder $query): Builder
    {
        return $query->where('is_enabled', true);
    }

    public function isTypeEnabled(): bool
    {
        return in_array($this->type, self::ENABLED_TYPES, true);
    }

    public function canBeJoinedToday(): bool
    {
        return now()->toDateString() <= $this->last_day_of_join->toDateString();
    }
}
