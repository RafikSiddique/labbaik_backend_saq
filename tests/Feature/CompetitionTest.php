<?php

namespace Tests\Feature;

use App\Models\Competition;
use App\Models\CompetitionZikarEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompetitionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_zikar_competition(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->postJson('/api/competitions', $this->competitionPayload());

        $response
            ->assertCreated()
            ->assertJsonPath('competition.type', Competition::TYPE_ZIKAR)
            ->assertJsonPath('competition.is_enabled', true);

        $this->assertDatabaseHas('competitions', [
            'created_by' => $admin->id,
            'type' => Competition::TYPE_ZIKAR,
            'name' => 'Ramadan Zikar',
            'total_goal' => 10000,
            'daily_goal' => 500,
        ]);
    }

    public function test_regular_user_cannot_create_competition(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/competitions', $this->competitionPayload());

        $response->assertForbidden();

        $this->assertDatabaseCount('competitions', 0);
    }

    public function test_future_competition_types_cannot_be_created_yet(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->postJson('/api/competitions', [
            ...$this->competitionPayload(),
            'type' => Competition::TYPE_QURAN,
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('type');
    }

    public function test_last_day_of_join_must_be_between_start_and_end_date(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->postJson('/api/competitions', [
            ...$this->competitionPayload(),
            'start_date' => '2026-05-01',
            'end_date' => '2026-05-10',
            'last_day_of_join' => '2026-05-11',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('last_day_of_join');
    }

    public function test_user_can_join_enabled_zikar_competition(): void
    {
        $competition = Competition::query()->create([
            ...$this->competitionPayload(),
            'created_by' => User::factory()->admin()->create()->id,
        ]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson("/api/competitions/{$competition->id}/join");

        $response
            ->assertOk()
            ->assertJsonPath('competition_id', $competition->id);

        $this->assertDatabaseHas('competition_user', [
            'competition_id' => $competition->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_user_can_get_joined_competitions_list(): void
    {
        $joinedCompetition = Competition::query()->create([
            ...$this->competitionPayload(),
            'name' => 'Joined Competition',
            'created_by' => User::factory()->admin()->create()->id,
        ]);
        Competition::query()->create([
            ...$this->competitionPayload(),
            'name' => 'Not Joined Competition',
            'created_by' => User::factory()->admin()->create()->id,
        ]);
        $user = User::factory()->create();
        $user->competitions()->attach($joinedCompetition->id);

        $response = $this->actingAs($user)->getJson('/api/competitions/joined');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'competitions')
            ->assertJsonPath('competitions.0.id', $joinedCompetition->id)
            ->assertJsonPath('competitions.0.joined', true);
    }

    public function test_user_cannot_join_after_last_day_of_join(): void
    {
        $competition = Competition::query()->create([
            ...$this->competitionPayload(),
            'last_day_of_join' => now()->subDay()->toDateString(),
            'created_by' => User::factory()->admin()->create()->id,
        ]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson("/api/competitions/{$competition->id}/join");

        $response->assertUnprocessable();

        $this->assertDatabaseMissing('competition_user', [
            'competition_id' => $competition->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_joined_user_can_add_daily_zikar_to_competition(): void
    {
        $competition = Competition::query()->create([
            ...$this->competitionPayload(),
            'created_by' => User::factory()->admin()->create()->id,
        ]);
        $user = User::factory()->create();
        $user->competitions()->attach($competition->id);

        $this->actingAs($user)->postJson("/api/competitions/{$competition->id}/zikar", [
            'count' => 40,
        ])->assertOk()->assertJsonPath('entry.count', 40);

        $this->actingAs($user)->postJson("/api/competitions/{$competition->id}/zikar", [
            'count' => 60,
        ])->assertOk()->assertJsonPath('entry.count', 100);

        $this->assertDatabaseHas('competition_zikar_entries', [
            'competition_id' => $competition->id,
            'user_id' => $user->id,
            'count' => 100,
        ]);
    }

    public function test_user_must_join_before_adding_competition_zikar(): void
    {
        $competition = Competition::query()->create([
            ...$this->competitionPayload(),
            'created_by' => User::factory()->admin()->create()->id,
        ]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson("/api/competitions/{$competition->id}/zikar", [
            'count' => 10,
        ]);

        $response->assertForbidden();
    }

    public function test_joined_user_can_get_competition_summary(): void
    {
        $competition = Competition::query()->create([
            ...$this->competitionPayload(),
            'created_by' => User::factory()->admin()->create()->id,
        ]);
        $user = User::factory()->create();
        $user->competitions()->attach($competition->id);

        CompetitionZikarEntry::query()->create([
            'competition_id' => $competition->id,
            'user_id' => $user->id,
            'date' => now()->toDateString(),
            'count' => 600,
        ]);
        CompetitionZikarEntry::query()->create([
            'competition_id' => $competition->id,
            'user_id' => $user->id,
            'date' => now()->subDay()->toDateString(),
            'count' => 500,
        ]);
        CompetitionZikarEntry::query()->create([
            'competition_id' => $competition->id,
            'user_id' => $user->id,
            'date' => now()->subDays(2)->toDateString(),
            'count' => 499,
        ]);
        CompetitionZikarEntry::query()->create([
            'competition_id' => $competition->id,
            'user_id' => $user->id,
            'date' => now()->subDays(3)->toDateString(),
            'count' => 500,
        ]);

        $response = $this->actingAs($user)->getJson("/api/competitions/{$competition->id}/summary");

        $response
            ->assertOk()
            ->assertJsonPath('competition_id', $competition->id)
            ->assertJsonPath('daily_progress.current', 600)
            ->assertJsonPath('daily_progress.total', 500)
            ->assertJsonPath('total_goal.achieved', 2099)
            ->assertJsonPath('total_goal.total', 10000)
            ->assertJsonPath('streak', 2);
    }

    public function test_user_must_join_before_viewing_competition_summary(): void
    {
        $competition = Competition::query()->create([
            ...$this->competitionPayload(),
            'created_by' => User::factory()->admin()->create()->id,
        ]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson("/api/competitions/{$competition->id}/summary");

        $response->assertForbidden();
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
            'is_enabled' => true,
        ];
    }
}
