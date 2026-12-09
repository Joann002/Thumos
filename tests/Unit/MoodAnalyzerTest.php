<?php

namespace Tests\Unit;

use App\Models\JournalEntry;
use App\Models\User;
use App\Services\MoodAnalyzer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class MoodAnalyzerTest extends TestCase
{
    use RefreshDatabase;

    private MoodAnalyzer $analyzer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->analyzer = new MoodAnalyzer();
    }

    /** @test */
    public function it_analyzes_mood_distribution()
    {
        $user = User::factory()->create();
        $entries = collect([
            JournalEntry::factory()->create(['user_id' => $user->id, 'mood' => 'excellent']),
            JournalEntry::factory()->create(['user_id' => $user->id, 'mood' => 'excellent']),
            JournalEntry::factory()->create(['user_id' => $user->id, 'mood' => 'good']),
            JournalEntry::factory()->create(['user_id' => $user->id, 'mood' => 'neutral']),
        ]);

        $distribution = $this->analyzer->analyzeMoodDistribution($entries);

        $this->assertEquals(2, $distribution['excellent']);
        $this->assertEquals(1, $distribution['good']);
        $this->assertEquals(1, $distribution['neutral']);
        $this->assertEquals(0, $distribution['bad']);
    }

    /** @test */
    public function it_calculates_average_mood_score()
    {
        $user = User::factory()->create();
        $entries = collect([
            JournalEntry::factory()->create(['user_id' => $user->id, 'mood' => 'excellent']), // 5
            JournalEntry::factory()->create(['user_id' => $user->id, 'mood' => 'good']), // 4
            JournalEntry::factory()->create(['user_id' => $user->id, 'mood' => 'neutral']), // 3
        ]);

        $average = $this->analyzer->calculateAverageMood($entries);

        $this->assertEquals(4.0, $average);
    }

    /** @test */
    public function it_detects_improving_mood_trend()
    {
        $user = User::factory()->create();
        
        // Older entries (bad mood)
        for ($i = 14; $i >= 7; $i--) {
            JournalEntry::factory()->create([
                'user_id' => $user->id,
                'mood' => 'bad',
                'date' => Carbon::now()->subDays($i),
            ]);
        }

        // Recent entries (excellent mood)
        for ($i = 6; $i >= 0; $i--) {
            JournalEntry::factory()->create([
                'user_id' => $user->id,
                'mood' => 'excellent',
                'date' => Carbon::now()->subDays($i),
            ]);
        }

        $entries = $user->journalEntries()->get();
        $trend = $this->analyzer->getMoodTrend($entries);

        $this->assertEquals('improving', $trend);
    }
}
