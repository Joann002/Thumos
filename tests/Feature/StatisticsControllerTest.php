<?php

namespace Tests\Feature;

use App\Models\Goal;
use App\Models\Habit;
use App\Models\JournalEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatisticsControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_access_statistics_page()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/statistics');

        $response->assertOk();
    }

    /** @test */
    public function statistics_page_shows_habit_data()
    {
        $user = User::factory()->create();
        Habit::factory()->create([
            'user_id' => $user->id,
            'current_streak' => 10,
        ]);

        $response = $this->actingAs($user)->get('/statistics');

        $response->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Statistics/Index')
                ->has('statistics.habits')
            );
    }

    /** @test */
    public function statistics_page_accepts_period_parameter()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/statistics?period=90');

        $response->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('period', '90')
            );
    }
}
