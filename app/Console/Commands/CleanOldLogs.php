<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CleanOldLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'logs:clean {--days=90}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean old log entries older than specified days';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = $this->option('days');
        $date = Carbon::now()->subDays($days);

        $this->info("Cleaning logs older than {$days} days (before {$date->toDateString()})...");

        $deletedHabitLogs = DB::table('habit_logs')
            ->where('completed_at', '<', $date)
            ->delete();

        $this->line("Deleted {$deletedHabitLogs} habit log entries");

        $this->info('Cleanup completed successfully');

        return self::SUCCESS;
    }
}
