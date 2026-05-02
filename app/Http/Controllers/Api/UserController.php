<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateLanguagePreferenceRequest;
use App\Http\Requests\User\UpdateProfileRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            // Delete the previous avatar if it lives in our storage.
            if (! empty($user->avatar)) {
                Storage::disk(config('filesystems.default'))->delete($user->avatar);
            }

            $data['avatar'] = $request->file('avatar')->store('avatars', [
                'disk' => config('filesystems.default'),
                'visibility' => 'public',
            ]);
        }

        $user->fill($data)->save();

        return response()->json([
            'message' => 'Profile updated.',
            'user' => $user->fresh(),
        ]);
    }

    public function updateLanguagePreference(UpdateLanguagePreferenceRequest $request): JsonResponse
    {
        $user = $request->user();

        $user->fill($request->validated())->save();

        return response()->json([
            'message' => 'Language preference updated.',
            'user' => $user->fresh(),
        ]);
    }
}
