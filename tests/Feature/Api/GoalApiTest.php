<?php

namespace Tests\Feature\Api;

use App\Models\Goal;
use App\Models\GoalTask;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GoalApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_get_their_goals_via_api()
    {
        $user = User::factory()->create();
        Goal::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->getJson('/api/goals');

        $response->assertOk()
            ->assertJsonCount(3, 'goals');
    }

    /** @test */
    public function user_can_filter_goals_by_status()
    {
        $user = User::factory()->create();
        Goal::factory()->create(['user_id' => $user->id, 'status' => 'active']);
        Goal::factory()->create(['user_id' => $user->id, 'status' => 'completed']);

        $response = $this->actingAs($user)->getJson('/api/goals?status=active');

        $response->assertOk()
            ->assertJsonCount(1, 'goals');
    }

    /** @test */
    public function user_can_get_single_goal_with_tasks()
    {
        $user = User::factory()->create();
        $goal = Goal::factory()->create(['user_id' => $user->id]);
        GoalTask::factory()->count(2)->create(['goal_id' => $goal->id]);

        $response = $this->actingAs($user)->getJson("/api/goals/{$goal->id}");

        $response->assertOk()
            ->assertJsonPath('goal.id', $goal->id)
            ->assertJsonCount(2, 'goal.tasks');
    }

    /** @test */
    public function user_cannot_access_others_goals_via_api()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $goal = Goal::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->getJson("/api/goals/{$goal->id}");

        $response->assertNotFound();
    }
}
