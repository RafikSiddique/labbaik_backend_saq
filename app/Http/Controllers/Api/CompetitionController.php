<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Competition\JoinCompetitionRequest;
use App\Http\Requests\Competition\StoreCompetitionRequest;
use App\Http\Requests\Competition\StoreCompetitionZikarRequest;
use App\Models\Competition;
use App\Models\CompetitionZikarEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CompetitionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $competitions = Competition::query()
            ->enabled()
            ->withCount('users')
            ->withSum('zikarEntries', 'count')
            ->with(['users' => function ($query) use ($userId) {
                $query->where('users.id', $userId);
            }])
            ->latest()
            ->get();

        return response()->json([
            'competitions' => $competitions->map(fn (Competition $competition) => [
                ...$competition->toArray(),
                'joined' => $competition->users->isNotEmpty(),
                'zikar_total' => (int) ($competition->zikar_entries_sum_count ?? 0),
            ]),
        ]);
    }

    public function store(StoreCompetitionRequest $request): JsonResponse
    {
        $competition = Competition::query()->create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
            'is_enabled' => $request->boolean('is_enabled', true),
        ]);

        return response()->json([
            'message' => 'Competition created.',
            'competition' => $competition,
        ], 201);
    }

    public function joined(Request $request): JsonResponse
    {
        $competitions = $request->user()
            ->competitions()
            ->enabled()
            ->withCount('users')
            ->withSum('zikarEntries', 'count')
            ->latest()
            ->get();

        return response()->json([
            'competitions' => $competitions->map(fn (Competition $competition) => [
                ...$competition->toArray(),
                'joined' => true,
                'zikar_total' => (int) ($competition->zikar_entries_sum_count ?? 0),
            ]),
        ]);
    }

    public function show(Request $request, Competition $competition): JsonResponse
    {
        $userId = $request->user()->id;

        $competition->loadCount('users');
        $competition->loadSum('zikarEntries', 'count');
        $competition->load(['users' => function ($query) use ($userId) {
            $query->where('users.id', $userId);
        }]);

        $userZikarTotal = CompetitionZikarEntry::query()
            ->where('competition_id', $competition->id)
            ->where('user_id', $userId)
            ->sum('count');

        return response()->json([
            'competition' => $competition,
            'joined' => $competition->users->isNotEmpty(),
            'zikar_total' => (int) ($competition->zikar_entries_sum_count ?? 0),
            'user_zikar_total' => (int) $userZikarTotal,
        ]);
    }

    public function join(JoinCompetitionRequest $request, Competition $competition): JsonResponse
    {
        abort_unless($competition->is_enabled && $competition->isTypeEnabled(), 422, 'This competition is not enabled.');
        abort_unless($competition->canBeJoinedToday(), 422, 'The last day to join this competition has passed.');

        $request->user()->competitions()->syncWithoutDetaching([
            $competition->id => ['joined_at' => now()],
        ]);

        return response()->json([
            'message' => 'Joined competition.',
            'competition_id' => $competition->id,
        ]);
    }

    public function storeZikar(StoreCompetitionZikarRequest $request, Competition $competition): JsonResponse
    {
        abort_unless($competition->is_enabled && $competition->type === Competition::TYPE_ZIKAR, 422, 'Zikar is not enabled for this competition.');
        abort_unless($competition->users()->where('users.id', $request->user()->id)->exists(), 403, 'Join this competition before adding zikar.');

        $today = Carbon::today()->toDateString();
        $amount = (int) $request->input('count');

        $entry = DB::transaction(function () use ($competition, $request, $today, $amount): CompetitionZikarEntry {
            /** @var CompetitionZikarEntry $entry */
            $entry = CompetitionZikarEntry::query()->firstOrCreate(
                [
                    'competition_id' => $competition->id,
                    'user_id' => $request->user()->id,
                    'date' => $today,
                ],
                ['count' => 0],
            );

            $entry->increment('count', $amount);

            return $entry->fresh();
        });

        return response()->json([
            'message' => 'Competition zikar updated.',
            'entry' => $entry,
            'competition_zikar_total' => (int) $competition->zikarEntries()->sum('count'),
        ]);
    }

    public function summary(Request $request, Competition $competition): JsonResponse
    {
        abort_unless($competition->users()->where('users.id', $request->user()->id)->exists(), 403, 'Join this competition before viewing summary.');

        $today = Carbon::today()->toDateString();
        $userId = $request->user()->id;

        $todayCount = (int) CompetitionZikarEntry::query()
            ->where('competition_id', $competition->id)
            ->where('user_id', $userId)
            ->where('date', $today)
            ->sum('count');

        $totalCount = (int) CompetitionZikarEntry::query()
            ->where('competition_id', $competition->id)
            ->where('user_id', $userId)
            ->sum('count');

        return response()->json([
            'competition_id' => $competition->id,
            'joined' => true,
            'daily_progress' => [
                'current' => $todayCount,
                'total' => (int) $competition->daily_goal,
            ],
            'total_goal' => [
                'achieved' => $totalCount,
                'total' => (int) $competition->total_goal,
            ],
            'streak' => $this->dailyGoalStreak($competition, $userId),
        ]);
    }

    private function dailyGoalStreak(Competition $competition, int $userId): int
    {
        $entries = CompetitionZikarEntry::query()
            ->where('competition_id', $competition->id)
            ->where('user_id', $userId)
            ->where('date', '<=', Carbon::today()->toDateString())
            ->pluck('count', 'date');

        $streak = 0;
        $date = Carbon::today();

        while ((int) ($entries[$date->toDateString()] ?? 0) >= $competition->daily_goal) {
            $streak++;
            $date->subDay();
        }

        return $streak;
    }
}
