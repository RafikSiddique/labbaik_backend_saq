<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ManualEntry\StoreManualEntryRequest;
use App\Models\ManualEntry;
use Illuminate\Http\JsonResponse;

class ManualEntryController extends Controller
{
    public function store(StoreManualEntryRequest $request): JsonResponse
    {
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('manual-entries', [
                'disk' => config('filesystems.default'),
                'visibility' => 'public',
            ]);
        }

        /** @var ManualEntry $entry */
        $entry = ManualEntry::query()->create([
            'user_id' => $request->user()->id,
            'count' => (int) $request->input('count'),
            'image' => $imagePath,
            'status' => ManualEntry::STATUS_PENDING,
        ]);

        return response()->json([
            'message' => 'Manual entry submitted for review.',
            'entry' => $entry,
        ], 201);
    }
}
