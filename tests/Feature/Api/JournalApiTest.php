<?php

namespace Tests\Feature\Api;

use App\Models\JournalEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JournalApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_get_their_journal_entries_via_api()
    {
        $user = User::factory()->create();
        $entries = JournalEntry::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->getJson('/api/journal');

        $response->assertOk()
            ->assertJsonCount(3, 'entries.data');
    }

    /** @test */
    public function user_can_get_single_journal_entry_via_api()
    {
        $user = User::factory()->create();
        $entry = JournalEntry::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->getJson("/api/journal/{$entry->id}");

        $response->assertOk()
            ->assertJsonPath('entry.id', $entry->id)
            ->assertJsonPath('entry.content', $entry->content);
    }

    /** @test */
    public function user_cannot_access_others_entries_via_api()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $entry = JournalEntry::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->getJson("/api/journal/{$entry->id}");

        $response->assertNotFound();
    }
}
