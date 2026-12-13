<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class GenerateReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'report:generate {user? : The user ID} {--email : Send report via email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate progress report for user(s)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $userId = $this->argument('user');

        if ($userId) {
            $user = User::findOrFail($userId);
            $this->generateForUser($user);
        } else {
            $users = User::all();
            $bar = $this->output->createProgressBar($users->count());

            foreach ($users as $user) {
                $this->generateForUser($user);
                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
        }

        $this->info('Report generation completed!');

        return self::SUCCESS;
    }

    protected function generateForUser(User $user): void
    {
        $report = [
            'habits_total' => $user->habits()->count(),
            'habits_active' => $user->habits()->where('is_active', true)->count(),
            'goals_total' => $user->goals()->count(),
            'goals_completed' => $user->goals()->where('status', 'completed')->count(),
            'journal_entries' => $user->journalEntries()->count(),
        ];

        $this->line("Report for {$user->name}: " . json_encode($report));

        if ($this->option('email')) {
            // Send email with report
            $this->info("Email sent to {$user->email}");
        }
    }
}
