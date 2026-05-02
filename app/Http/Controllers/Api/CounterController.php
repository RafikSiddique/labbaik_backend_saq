<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Counter\IncrementCounterRequest;
use App\Services\CounterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CounterController extends Controller
{
    public function __construct(private readonly CounterService $counter) {}

    public function increment(IncrementCounterRequest $request): JsonResponse
    {
        $result = $this->counter->increment(
            $request->user(),
            (int) $request->input('count', 1),
            $request->input('zikr_type'),
        );

        return response()->json([
            'message' => 'Counter updated.',
            ...$result,
        ]);
    }

    public function reset(Request $request): JsonResponse
    {
        $count = $this->counter->resetToday($request->user());

        return response()->json([
            'message' => "Today's counter reset.",
            'count' => $count,
        ]);
    }

    public function today(Request $request): JsonResponse
    {
        $count = $this->counter->todaysCount($request->user());

        return response()->json([
            'count' => $count,
            'today_total' => $count->count + $count->manual_count,
            'daily_goal' => (int) $request->user()->daily_goal,
            'streak' => (int) $request->user()->streak,
        ]);
    }
}
