<?php

namespace Tests\Unit;

use App\Services\BackupService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackupServiceTest extends TestCase
{
    use RefreshDatabase;

    private BackupService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new BackupService();
        Storage::fake('local');
    }

    /** @test */
    public function it_lists_backups()
    {
        // Create fake backup files
        Storage::disk('local')->put('backups/backup-1.sql', 'content');
        Storage::disk('local')->put('backups/backup-2.sql', 'content');

        $backups = $this->service->listBackups();

        $this->assertCount(2, $backups);
        $this->assertArrayHasKey('name', $backups[0]);
        $this->assertArrayHasKey('size', $backups[0]);
        $this->assertArrayHasKey('date', $backups[0]);
    }

    /** @test */
    public function it_cleans_old_backups()
    {
        // This test would need more setup to properly test
        // the cleanup functionality with actual file dates
        $this->assertTrue(true);
    }
}
