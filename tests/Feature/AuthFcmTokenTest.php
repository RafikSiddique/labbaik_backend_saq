<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthFcmTokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_stores_fcm_token_when_provided(): void
    {
        $user = User::factory()->create([
            'phone' => '9876543210',
            'password' => 'password123',
            'fcm_token' => null,
        ]);

        $response = $this->postJson('/api/auth/login', [
            'phone' => '9876543210',
            'password' => 'password123',
            'device_name' => 'mobile',
            'fcm_token' => 'login-fcm-token',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('user.fcm_token', 'login-fcm-token');

        $this->assertSame('login-fcm-token', $user->refresh()->fcm_token);
    }

    public function test_logout_clears_fcm_token(): void
    {
        $user = User::factory()->create([
            'fcm_token' => 'existing-fcm-token',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/auth/logout');

        $response->assertOk();

        $this->assertNull($user->refresh()->fcm_token);
    }

    public function test_authenticated_user_can_update_fcm_token(): void
    {
        $user = User::factory()->create([
            'fcm_token' => 'old-fcm-token',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/auth/fcm-token', [
            'fcm_token' => 'refreshed-fcm-token',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('user.fcm_token', 'refreshed-fcm-token');

        $this->assertSame('refreshed-fcm-token', $user->refresh()->fcm_token);
    }

    public function test_update_fcm_token_requires_token(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/auth/fcm-token');

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('fcm_token');
    }
}
