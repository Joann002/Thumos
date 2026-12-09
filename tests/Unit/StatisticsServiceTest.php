<?php

namespace Tests\Unit;

use App\Models\Goal;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\JournalEntry;
use App\Models\User;
use App\Services\StatisticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class StatisticsServiceTest extends TestCase
{
    use RefreshDatabase;

    private StatisticsService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new StatisticsService();
    }

    /** @test */
    public function it_calculates_habit_statistics()
    {
        $user = User::factory()->create();
        $habit = Habit::factory()->create(['user_id' => $user->id, 'current_streak' => 5]);
        HabitLog::factory()->count(10)->create([
            'habit_id' => $habit->id,
            'completed_at' => Carbon::now()->subDays(rand(1, 7)),
        ]);

        $stats = $this->service->getUserStatistics(
            $user,
            Carbon::now()->subDays(30),
            Carbon::now()
        );

        $this->assertEquals(1, $stats['habits']['total_habits']);
        $this->assertEquals(10, $stats['habits']['total_completions']);
        $this->assertEquals(5, $stats['habits']['average_streak']);
    }

    /** @test */
    public function it_calculates_goal_statistics()
    {
        $user = User::factory()->create();
        Goal::factory()->create(['user_id' => $user->id, 'status' => 'active']);
        Goal::factory()->create(['user_id' => $user->id, 'status' => 'completed']);

        $stats = $this->service->getUserStatistics(
            $user,
            Carbon::now()->subDays(30),
            Carbon::now()
        );

        $this->assertEquals(2, $stats['goals']['total_goals']);
        $this->assertEquals(1, $stats['goals']['active_goals']);
        $this->assertEquals(1, $stats['goals']['completed_goals']);
        $this->assertEquals(50, $stats['goals']['completion_rate']);
    }

    /** @test */
    public function it_calculates_journal_statistics()
    {
        $user = User::factory()->create();
        JournalEntry::factory()->count(5)->create([
            'user_id' => $user->id,
            'mood' => 'good',
            'date' => Carbon::now()->subDays(rand(1, 7)),
        ]);

        $stats = $this->service->getUserStatistics(
            $user,
            Carbon::now()->subDays(30),
            Carbon::now()
        );

        $this->assertEquals(5, $stats['journal']['total_entries']);
        $this->assertEquals(4.0, $stats['journal']['average_mood']);
    }
}
