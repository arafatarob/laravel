<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class RegisterAdminAccount extends Command
{
    protected $signature = 'pharmacy:register-admin {email : Administrator email address} {--name= : Administrator name}';

    protected $description = 'Create or promote an administrator using a hidden, policy-checked password prompt';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));
        $name = trim((string) $this->option('name'));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Provide a valid administrator email address.');

            return self::FAILURE;
        }

        $existing = User::query()->where('email', $email)->first();
        if ($existing?->hasRole('Super Admin') && $existing->status === 'active') {
            $this->info('An active Super Admin account already exists for this email. No changes were made.');

            return self::SUCCESS;
        }

        if ($existing && ! $this->confirm("Promote and activate the existing {$existing->status} account {$email} as a Super Admin?", false)) {
            $this->warn('No changes were made.');

            return self::SUCCESS;
        }

        if ($name === '') {
            $name = trim((string) $this->ask('Administrator name', $existing?->name));
        }

        if ($name === '') {
            $this->error('An administrator name is required.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('New password (minimum 12 characters)');
        $confirmation = (string) $this->secret('Confirm new password');

        $validPassword = Validator::make(
            ['password' => $password],
            ['password' => [Password::min(12)->letters()->mixedCase()->numbers()]]
        )->passes();

        if (! $validPassword
            || ! hash_equals($password, $confirmation)) {
            $this->error('Password must be at least 12 characters, include uppercase, lowercase and numbers, and match confirmation.');

            return self::FAILURE;
        }

        $user = DB::transaction(function () use ($email, $name, $password, $existing) {
            $branch = Branch::query()->where('is_active', true)
                ->whereKey($existing?->branch_id)->first()
                ?? Branch::firstOrCreate(['code' => 'MAIN'], ['name' => 'Main Pharmacy', 'is_active' => true]);
            $role = Role::findOrCreate('Super Admin', 'web');
            $user = $existing
                ? User::query()->whereKey($existing->id)->lockForUpdate()->firstOrFail()
                : new User;

            $user->fill([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'branch_id' => $branch->id,
                'role' => 'Super Admin',
                'status' => 'active',
            ]);
            $user->save();
            $user->syncRoles([$role]);

            AuditLog::create([
                'user_id' => $user->id,
                'action' => $existing ? 'user.promoted_to_super_admin' : 'user.super_admin_created',
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'metadata' => ['email' => $email, 'branch_id' => $branch->id],
            ]);

            return $user;
        });

        $this->info("Super Admin account {$user->email} is ready for {$user->branch->name}. Sign in at /admin/login.");

        return self::SUCCESS;
    }
}
