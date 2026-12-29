<?php

namespace App\Console\Commands;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class BootstrapAdmin extends Command
{
    protected $signature = 'pharmacy:bootstrap-admin';

    protected $description = 'Create the first pharmacy Super Admin using interactive prompts';

    public function handle(): int
    {
        if (User::role('Super Admin')->exists()) {
            $this->error('A Super Admin already exists. Use the staff account manager instead.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Administrator name'));
        $email = strtolower(trim((string) $this->ask('Administrator email')));
        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || User::where('email', $email)->exists()) {
            $this->error('Provide a name and a valid email address that is not already registered.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password (minimum 12 characters)');
        $confirmation = (string) $this->secret('Confirm password');
        if (strlen($password) < 12 || ! preg_match('/[A-Z]/', $password) || ! preg_match('/[a-z]/', $password)
            || ! preg_match('/[0-9]/', $password) || ! hash_equals($password, $confirmation)) {
            $this->error('Password must be at least 12 characters, include uppercase, lowercase and numbers, and match confirmation.');

            return self::FAILURE;
        }

        $user = DB::transaction(function () use ($name, $email, $password) {
            $branch = Branch::firstOrCreate(['code' => 'MAIN'], ['name' => 'Main Pharmacy', 'is_active' => true]);
            $role = Role::findOrCreate('Super Admin', 'web');
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'branch_id' => $branch->id,
                'role' => 'Super Admin',
                'status' => 'active',
            ]);
            $user->assignRole($role);

            return $user;
        });

        $this->info("Super Admin {$user->email} created for {$user->branch->name}.");

        return self::SUCCESS;
    }
}
