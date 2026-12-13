<?php

namespace App\Console\Commands;

use App\Models\HabitLog;
use App\Models\JournalEntry;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class CleanupOldData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cleanup:old-data {--days=365 : Number of days to keep}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up old habit logs and journal entries';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = $this->option('days');
        $threshold = Carbon::now()->subDays($days);

        $this->info("Cleaning up data older than {$days} days...");

        // Clean up old habit logs
        $habitLogsDeleted = HabitLog::where('logged_at', '<', $threshold)->delete();
        $this->info("Deleted {$habitLogsDeleted} old habit logs");

        // Clean up old journal entries
        $journalEntriesDeleted = JournalEntry::where('entry_date', '<', $threshold)->delete();
        $this->info("Deleted {$journalEntriesDeleted} old journal entries");

        $this->info('Cleanup completed successfully!');

        return self::SUCCESS;
    }
}
