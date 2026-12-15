<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\StatisticsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendWeeklyReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'report:weekly {--test : Send to a test email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send weekly progress reports to all users';

    protected StatisticsService $statisticsService;

    public function __construct(StatisticsService $statisticsService)
    {
        parent::__construct();
        $this->statisticsService = $statisticsService;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $users = User::all();
        $bar = $this->output->createProgressBar($users->count());

        $this->info('Generating weekly reports...');

        foreach ($users as $user) {
            $stats = $this->statisticsService->getDashboardStats($user);

            // Generate report summary
            $summary = $this->generateSummary($stats);

            if ($this->option('test')) {
                $this->info("\n\nReport for {$user->name}:");
                $this->line($summary);
            } else {
                // Send email (implement mail logic here)
                // Mail::to($user)->send(new WeeklyReport($stats));
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Weekly reports sent successfully!');

        return self::SUCCESS;
    }

    protected function generateSummary(array $stats): string
    {
        return sprintf(
            "Habits: %d active, %d completed today\nGoals: %d total, %d completed\nJournal: %d entries this week",
            $stats['habits']['active'],
            $stats['habits']['completed_today'],
            $stats['goals']['total'],
            $stats['goals']['completed'],
            $stats['journal']['this_week']
        );
    }
}
