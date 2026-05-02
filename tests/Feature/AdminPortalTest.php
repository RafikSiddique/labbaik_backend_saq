<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_requires_dummy_credentials(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertRedirect('/admin/competitions');

        $this->assertTrue(session()->has('admin_portal_authenticated'));
    }

    public function test_admin_can_view_users_and_competitions_pages(): void
    {
        User::factory()->create(['name' => 'Ali User']);
        Competition::query()->create([
            ...$this->competitionPayload(),
            'created_by' => User::factory()->admin()->create()->id,
        ]);

        $this->withSession(['admin_portal_authenticated' => true])
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('Users')
            ->assertSee('Ali User')
            ->assertSee('Competitions');

        $this->withSession(['admin_portal_authenticated' => true])
            ->get('/admin/competitions')
            ->assertOk()
            ->assertSee('Competitions')
            ->assertSee('Ramadan Zikar')
            ->assertSee('Users');
    }

    public function test_admin_can_create_competition_from_portal(): void
    {
        User::factory()->admin()->create();

        $this->withSession(['admin_portal_authenticated' => true])
            ->post('/admin/competitions', $this->competitionPayload())
            ->assertRedirect('/admin/competitions');

        $this->assertDatabaseHas('competitions', [
            'name' => 'Ramadan Zikar',
            'type' => Competition::TYPE_ZIKAR,
            'daily_goal' => 500,
            'total_goal' => 10000,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function competitionPayload(): array
    {
        return [
            'type' => Competition::TYPE_ZIKAR,
            'name' => 'Ramadan Zikar',
            'title' => 'Daily Zikar Competition',
            'sub_title' => 'Complete your daily zikar',
            'background_image' => 'https://example.com/zikar.jpg',
            'about' => 'A daily zikar competition.',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'last_day_of_join' => now()->addDays(2)->toDateString(),
            'total_goal' => 10000,
            'daily_goal' => 500,
            'is_enabled' => '1',
        ];
    }
}
