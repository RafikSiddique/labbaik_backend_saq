<?php

namespace App\Services;

use App\Models\Count;
use App\Models\User;
use App\Models\ZikrSession;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CounterService
{
    public function __construct(private readonly StreakService $streakService) {}

    /**
     * Increment the user's daily counter.
     *
     * @return array{count: Count, today_total: int, total_count: int, streak: int}
     */
    public function increment(User $user, int $amount = 1, ?string $zikrType = null): array
    {
        $today = Carbon::today()->toDateString();

        return DB::transaction(function () use ($user, $amount, $zikrType, $today) {
            /** @var Count $count */
            $count = Count::query()->firstOrCreate(
                ['user_id' => $user->id, 'date' => $today],
                ['count' => 0, 'manual_count' => 0],
            );

            $count->increment('count', $amount);

            $user->increment('total_count', $amount);

            if ($zikrType !== null) {
                ZikrSession::query()->create([
                    'user_id' => $user->id,
                    'zikr_type' => $zikrType,
                    'count' => $amount,
                ]);
            }

            $user = $this->streakService->recordActivity($user->fresh());

            return [
                'count' => $count->fresh(),
                'today_total' => $count->fresh()->count + $count->fresh()->manual_count,
                'total_count' => (int) $user->total_count,
                'streak' => (int) $user->streak,
            ];
        });
    }

    /**
     * Reset today's counter for the user. The user's lifetime total_count is not affected.
     */
    public function resetToday(User $user): Count
    {
        $today = Carbon::today()->toDateString();

        /** @var Count $count */
        $count = Count::query()->firstOrCreate(
            ['user_id' => $user->id, 'date' => $today],
            ['count' => 0, 'manual_count' => 0],
        );

        $count->update(['count' => 0]);

        return $count->fresh();
    }

    public function todaysCount(User $user): Count
    {
        $today = Carbon::today()->toDateString();

        /** @var Count $count */
        $count = Count::query()->firstOrCreate(
            ['user_id' => $user->id, 'date' => $today],
            ['count' => 0, 'manual_count' => 0],
        );

        return $count;
    }

    /**
     * Add a manual count entry to today's row and the user's lifetime total.
     */
    public function applyManualCount(User $user, int $amount): Count
    {
        $today = Carbon::today()->toDateString();

        return DB::transaction(function () use ($user, $amount, $today) {
            /** @var Count $count */
            $count = Count::query()->firstOrCreate(
                ['user_id' => $user->id, 'date' => $today],
                ['count' => 0, 'manual_count' => 0],
            );

            $count->increment('manual_count', $amount);
            $user->increment('total_count', $amount);

            $this->streakService->recordActivity($user->fresh());

            return $count->fresh();
        });
    }
}
