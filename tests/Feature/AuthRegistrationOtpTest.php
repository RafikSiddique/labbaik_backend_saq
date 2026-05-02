<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRegistrationOtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_returns_otp_token_without_creating_user(): void
    {
        $response = $this->postJson('/api/auth/register', $this->registrationPayload());

        $response
            ->assertOk()
            ->assertJsonStructure([
                'message',
                'otp_token',
            ]);

        $this->assertDatabaseMissing('users', [
            'phone' => '9876543210',
        ]);
    }

    public function test_verify_registration_otp_creates_user_and_returns_token(): void
    {
        $registerResponse = $this->postJson('/api/auth/register', $this->registrationPayload());

        $response = $this->postJson('/api/auth/register/verify-otp', [
            'otp_token' => $registerResponse->json('otp_token'),
            'otp' => '0303',
        ]);

        $response
            ->assertCreated()
            ->assertJsonStructure([
                'message',
                'user' => ['id', 'name', 'phone', 'email'],
                'token',
            ]);

        $this->assertDatabaseHas('users', [
            'phone' => '9876543210',
            'email' => 'ali@example.com',
        ]);
    }

    public function test_verify_registration_otp_rejects_wrong_otp(): void
    {
        $registerResponse = $this->postJson('/api/auth/register', $this->registrationPayload());

        $response = $this->postJson('/api/auth/register/verify-otp', [
            'otp_token' => $registerResponse->json('otp_token'),
            'otp' => '1111',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('otp');

        $this->assertDatabaseMissing('users', [
            'phone' => '9876543210',
        ]);
    }

    public function test_verify_registration_otp_rechecks_unique_phone_before_creating_user(): void
    {
        $registerResponse = $this->postJson('/api/auth/register', $this->registrationPayload());

        User::factory()->create([
            'phone' => '9876543210',
            'email' => 'existing@example.com',
        ]);

        $response = $this->postJson('/api/auth/register/verify-otp', [
            'otp_token' => $registerResponse->json('otp_token'),
            'otp' => '0303',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('phone');
    }

    /**
     * @return array<string, mixed>
     */
    private function registrationPayload(): array
    {
        return [
            'name' => 'Ali',
            'phone' => '9876543210',
            'email' => 'ali@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'address' => 'Mumbai',
            'pincode' => '400001',
            'daily_goal' => 100,
            'device_name' => 'mobile',
        ];
    }
}
