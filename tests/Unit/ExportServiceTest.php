<?php

namespace Tests\Unit;

use App\Models\Goal;
use App\Models\Habit;
use App\Models\JournalEntry;
use App\Models\User;
use App\Services\ExportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportServiceTest extends TestCase
{
    use RefreshDatabase;

    private ExportService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ExportService();
    }

    /** @test */
    public function it_exports_user_data_with_all_relationships()
    {
        $user = User::factory()->create(['name' => 'John Doe']);
        Goal::factory()->create(['user_id' => $user->id, 'title' => 'Test Goal']);
        Habit::factory()->create(['user_id' => $user->id, 'name' => 'Test Habit']);
        JournalEntry::factory()->create(['user_id' => $user->id]);

        $data = $this->service->exportUserData($user);

        $this->assertEquals('John Doe', $data['user']['name']);
        $this->assertCount(1, $data['goals']);
        $this->assertCount(1, $data['habits']);
        $this->assertCount(1, $data['journal_entries']);
        $this->assertArrayHasKey('exported_at', $data);
    }

    /** @test */
    public function it_exports_empty_arrays_for_users_without_data()
    {
        $user = User::factory()->create();

        $data = $this->service->exportUserData($user);

        $this->assertEmpty($data['goals']);
        $this->assertEmpty($data['habits']);
        $this->assertEmpty($data['journal_entries']);
    }
}
