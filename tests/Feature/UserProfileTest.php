<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_profile_can_update_language_preference(): void
    {
        $user = User::factory()->create([
            'language_preference' => 'english',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/update-profile', [
            'language_preference' => 'urdu',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('user.language_preference', 'urdu');

        $this->assertSame('urdu', $user->refresh()->language_preference);
    }

    public function test_update_profile_rejects_invalid_language_preference(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/update-profile', [
            'language_preference' => 'spanish',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('language_preference');
    }

    public function test_authenticated_user_can_update_language_preference(): void
    {
        $user = User::factory()->create([
            'language_preference' => 'english',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/user/language-preference', [
            'language_preference' => 'arabic',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('message', 'Language preference updated.')
            ->assertJsonPath('user.language_preference', 'arabic');

        $this->assertSame('arabic', $user->refresh()->language_preference);
    }

    public function test_language_preference_update_rejects_invalid_language(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/user/language-preference', [
            'language_preference' => 'french',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('language_preference');
    }
}
