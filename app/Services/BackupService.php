<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;

class BackupService
{
    /**
     * Create a database backup
     */
    public function createBackup(): string
    {
        $filename = 'backup-' . Carbon::now()->format('Y-m-d-His') . '.sql';
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');

        $command = sprintf(
            'mysqldump -h %s -u %s -p%s %s > %s',
            escapeshellarg($host),
            escapeshellarg($username),
            escapeshellarg($password),
            escapeshellarg($database),
            storage_path('backups/' . $filename)
        );

        exec($command);

        return $filename;
    }

    /**
     * List all backups
     */
    public function listBackups(): array
    {
        $files = Storage::disk('local')->files('backups');
        
        return collect($files)
            ->map(function ($file) {
                return [
                    'name' => basename($file),
                    'size' => Storage::disk('local')->size($file),
                    'date' => Storage::disk('local')->lastModified($file),
                ];
            })
            ->sortByDesc('date')
            ->values()
            ->toArray();
    }

    /**
     * Delete old backups (keep last 7 days)
     */
    public function cleanOldBackups(int $daysToKeep = 7): int
    {
        $threshold = Carbon::now()->subDays($daysToKeep)->timestamp;
        $deleted = 0;

        foreach ($this->listBackups() as $backup) {
            if ($backup['date'] < $threshold) {
                Storage::disk('local')->delete('backups/' . $backup['name']);
                $deleted++;
            }
        }

        return $deleted;
    }
}
