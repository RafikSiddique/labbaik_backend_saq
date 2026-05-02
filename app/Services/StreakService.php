<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;

class StreakService
{
    /**
     * Update the user's streak based on activity for the given date.
     *
     * Rules:
     * - Same day as last_active_date: streak unchanged.
     * - Day immediately after last_active_date: streak += 1.
     * - First-ever activity (last_active_date is null): streak = 1.
     * - Gap of more than one day: streak resets to 1.
     */
    public function recordActivity(User $user, ?Carbon $on = null): User
    {
        $today = ($on ?? Carbon::now())->startOfDay();
        $last = $user->last_active_date?->startOfDay();

        if ($last === null) {
            $user->streak = 1;
        } elseif ($last->isSameDay($today)) {
            // No change in streak; same active day.
        } elseif ($last->copy()->addDay()->isSameDay($today)) {
            $user->streak = $user->streak + 1;
        } else {
            $user->streak = 1;
        }

        $user->last_active_date = $today->toDateString();
        $user->save();

        return $user;
    }
}
