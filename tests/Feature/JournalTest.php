<?php

namespace Tests\Feature;

use App\Models\JournalEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class JournalTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_create_journal_entry()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/journal', [
            'date' => Carbon::today()->toDateString(),
            'content' => 'Today was a good day.',
            'mood' => 'good',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('journal_entries', [
            'user_id' => $user->id,
            'content' => 'Today was a good day.',
            'mood' => 'good',
        ]);
    }

    /** @test */
    public function user_can_update_own_journal_entry()
    {
        $user = User::factory()->create();
        $entry = JournalEntry::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->put("/journal/{$entry->id}", [
            'date' => $entry->date->toDateString(),
            'content' => 'Updated content',
            'mood' => 'excellent',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('journal_entries', [
            'id' => $entry->id,
            'content' => 'Updated content',
            'mood' => 'excellent',
        ]);
    }

    /** @test */
    public function user_cannot_access_others_journal_entries()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $entry = JournalEntry::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->get("/journal/{$entry->id}/edit");

        $response->assertForbidden();
    }

    /** @test */
    public function user_can_delete_own_journal_entry()
    {
        $user = User::factory()->create();
        $entry = JournalEntry::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->delete("/journal/{$entry->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('journal_entries', ['id' => $entry->id]);
    }
}
