<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class GenerateReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'report:generate {user_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate weekly progress report for users';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $userId = $this->argument('user_id');

        $users = $userId 
            ? User::where('id', $userId)->get()
            : User::all();

        foreach ($users as $user) {
            $this->generateReportForUser($user);
        }

        $this->info("Reports generated for {$users->count()} users");

        return self::SUCCESS;
    }

    private function generateReportForUser(User $user): void
    {
        $startDate = Carbon::now()->subWeek()->startOfWeek();
        $endDate = Carbon::now()->subWeek()->endOfWeek();

        $habits = $user->habits()
            ->withCount([
                'logs' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('completed_at', [$startDate, $endDate]);
                },
            ])
            ->get();

        $completedGoals = $user->goals()
            ->where('status', 'completed')
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->count();

        $journalEntries = $user->journalEntries()
            ->whereBetween('date', [$startDate, $endDate])
            ->count();

        $this->line("Report for {$user->name}:");
        $this->line("- Habits completed: {$habits->sum('logs_count')}");
        $this->line("- Goals completed: {$completedGoals}");
        $this->line("- Journal entries: {$journalEntries}");
    }
}
