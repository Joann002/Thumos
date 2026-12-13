<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:database {--clean : Clean old backups after creating new one}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a backup of the database';

    /**
     * Execute the console command.
     */
    public function handle(BackupService $backupService): int
    {
        $this->info('Creating database backup...');

        try {
            $filename = $backupService->createBackup();
            $this->info("Backup created successfully: {$filename}");

            if ($this->option('clean')) {
                $this->info('Cleaning old backups...');
                $deleted = $backupService->cleanOldBackups();
                $this->info("Deleted {$deleted} old backup(s)");
            }

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Backup failed: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
