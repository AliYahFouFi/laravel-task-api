<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class TasksPerUser extends Command
{
    protected $signature = 'tasks:per-user';

    protected $description = 'List number of tasks per user';

    public function handle(): int
    {
        $this->info('Tasks per user:');

        $users = User::withCount('tasks')->get();

        $rows = $users->map(function ($user) {
            return [
                'User ID'     => $user->id,
                'Name'        => $user->name,
                'Tasks Count' => $user->tasks_count,
            ];
        })->toArray();

        $this->table(
            ['User ID', 'Name', 'Tasks Count'],
            $rows
        );

        return Command::SUCCESS;
    }
}
