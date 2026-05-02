<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_returns_otp_token_for_existing_phone(): void
    {
        User::factory()->create([
            'phone' => '9876543210',
        ]);

        $response = $this->postJson('/api/auth/password/forgot', [
            'phone' => '9876543210',
        ]);

        $response
            ->assertOk()
            ->assertJsonStructure([
                'message',
                'otp_token',
            ]);
    }

    public function test_forgot_password_rejects_unknown_phone(): void
    {
        $response = $this->postJson('/api/auth/password/forgot', [
            'phone' => '9876543210',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('phone');
    }

    public function test_reset_password_updates_user_password_with_correct_otp(): void
    {
        $user = User::factory()->create([
            'phone' => '9876543210',
            'password' => 'old-password',
        ]);

        $forgotPasswordResponse = $this->postJson('/api/auth/password/forgot', [
            'phone' => '9876543210',
        ]);

        $response = $this->postJson('/api/auth/password/reset', [
            'otp_token' => $forgotPasswordResponse->json('otp_token'),
            'otp' => '0303',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('message', 'Password reset successful.');

        $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
    }

    public function test_reset_password_rejects_wrong_otp(): void
    {
        User::factory()->create([
            'phone' => '9876543210',
            'password' => 'old-password',
        ]);

        $forgotPasswordResponse = $this->postJson('/api/auth/password/forgot', [
            'phone' => '9876543210',
        ]);

        $response = $this->postJson('/api/auth/password/reset', [
            'otp_token' => $forgotPasswordResponse->json('otp_token'),
            'otp' => '1111',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('otp');
    }

    public function test_reset_password_rejects_invalid_otp_token(): void
    {
        $response = $this->postJson('/api/auth/password/reset', [
            'otp_token' => 'invalid-token',
            'otp' => '0303',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('otp_token');
    }
}
