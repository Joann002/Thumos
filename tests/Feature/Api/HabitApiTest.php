<?php

namespace Tests\Feature\Api;

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HabitApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_get_their_habits_via_api()
    {
        $user = User::factory()->create();
        Habit::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->getJson('/api/habits');

        $response->assertOk()
            ->assertJsonCount(3, 'habits');
    }

    /** @test */
    public function user_can_get_single_habit_via_api()
    {
        $user = User::factory()->create();
        $habit = Habit::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->getJson("/api/habits/{$habit->id}");

        $response->assertOk()
            ->assertJsonPath('habit.id', $habit->id)
            ->assertJsonPath('habit.name', $habit->name);
    }

    /** @test */
    public function user_can_get_habit_statistics_via_api()
    {
        $user = User::factory()->create();
        $habit = Habit::factory()->create([
            'user_id' => $user->id,
            'current_streak' => 5,
            'longest_streak' => 10,
        ]);

        HabitLog::factory()->count(15)->create(['habit_id' => $habit->id]);

        $response = $this->actingAs($user)->getJson("/api/habits/{$habit->id}/statistics");

        $response->assertOk()
            ->assertJsonPath('current_streak', 5)
            ->assertJsonPath('longest_streak', 10)
            ->assertJsonPath('total_completions', 15);
    }

    /** @test */
    public function user_cannot_access_others_habits_via_api()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $habit = Habit::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->getJson("/api/habits/{$habit->id}");

        $response->assertNotFound();
    }
}
