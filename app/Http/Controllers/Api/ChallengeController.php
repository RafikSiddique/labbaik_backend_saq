<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Challenge\JoinChallengeRequest;
use App\Models\Challenge;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChallengeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $challenges = Challenge::query()
            ->active()
            ->withCount('users')
            ->with(['users' => function ($query) use ($userId) {
                $query->where('users.id', $userId);
            }])
            ->orderBy('end_date')
            ->get();

        return response()->json([
            'challenges' => $challenges,
        ]);
    }

    public function show(Request $request, Challenge $challenge): JsonResponse
    {
        $userId = $request->user()->id;

        $challenge->loadCount('users');
        $challenge->load(['users' => function ($query) use ($userId) {
            $query->where('users.id', $userId);
        }]);

        return response()->json([
            'challenge' => $challenge,
            'joined' => $challenge->users->isNotEmpty(),
            'progress' => $challenge->users->first()?->pivot->progress ?? 0,
        ]);
    }

    public function join(JoinChallengeRequest $request): JsonResponse
    {
        $user = $request->user();
        $challengeId = (int) $request->input('challenge_id');

        $user->challenges()->syncWithoutDetaching([
            $challengeId => ['joined_at' => now()],
        ]);

        return response()->json([
            'message' => 'Joined challenge.',
            'challenge_id' => $challengeId,
        ]);
    }
}
