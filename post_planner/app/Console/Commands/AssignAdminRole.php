<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class AssignAdminRole extends Command
{
    protected $signature = 'users:assign-admin {email : Email address of the existing user}';

    protected $description = 'Grant the Admin role to an existing application user';

    public function handle(): int
    {
        $user = User::query()->where('email', strtolower($this->argument('email')))->first();

        if (! $user) {
            $this->error('No user exists with that email address.');

            return self::FAILURE;
        }

        $user->assignRole('Admin');
        $this->info("Admin role granted to {$user->email}.");

        return self::SUCCESS;
    }
}
