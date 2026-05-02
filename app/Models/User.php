<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable([
    'name',
    'phone',
    'email',
    'password',
    'address',
    'pincode',
    'avatar',
    'total_count',
    'streak',
    'daily_goal',
    'last_active_date',
    'fcm_token',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_active_date' => 'date',
            'total_count' => 'integer',
            'streak' => 'integer',
            'daily_goal' => 'integer',
        ];
    }

    /**
     * @return HasMany<Count, $this>
     */
    public function counts(): HasMany
    {
        return $this->hasMany(Count::class);
    }

    /**
     * @return HasMany<ZikrSession, $this>
     */
    public function zikrSessions(): HasMany
    {
        return $this->hasMany(ZikrSession::class);
    }

    /**
     * @return HasMany<ManualEntry, $this>
     */
    public function manualEntries(): HasMany
    {
        return $this->hasMany(ManualEntry::class);
    }

    /**
     * @return BelongsToMany<Challenge, $this>
     */
    public function challenges(): BelongsToMany
    {
        return $this->belongsToMany(Challenge::class)
            ->withPivot('progress', 'joined_at');
    }
}
