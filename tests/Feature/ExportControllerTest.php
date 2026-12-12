<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_export_their_data()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/export');

        $response->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename="thumos-export.json"')
            ->assertJsonStructure([
                'user',
                'goals',
                'habits',
                'journal_entries',
                'exported_at',
            ]);
    }

    /** @test */
    public function guest_cannot_export_data()
    {
        $response = $this->get('/export');

        $response->assertRedirect('/login');
    }
}
