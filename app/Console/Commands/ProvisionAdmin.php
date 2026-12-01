<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProvisionAdmin extends Command
{
    protected $signature = 'admin:provision {email}';

    protected $description = 'Create an administrator or grant administrator access to an existing account';

    public function handle(): int
    {
        $email = trim((string) $this->argument('email'));
        if (Validator::make(['email' => $email], ['email' => ['required', 'email', 'max:255']])->fails()) {
            $this->error('Provide a valid email address.');

            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();
        if ($user && ! $this->confirm('Activate this existing account and grant administrator access?')) {
            return self::FAILURE;
        }

        $password = null;
        if (! $user || ! $user->password) {
            $password = $this->secret('Password (8 to 72 characters)');
            if (Validator::make(['password' => $password], ['password' => ['required', 'string', 'min:8', 'max:72']])->fails()
                || $password !== $this->secret('Confirm password')) {
                $this->error('The password is invalid or the confirmation does not match.');

                return self::FAILURE;
            }
        }

        DB::transaction(function () use ($email, $password): void {
            $user = User::query()->firstOrNew(['email' => $email]);
            $user->status = 'activated';
            if ($password !== null) {
                $user->password = $password;
            }
            $user->save();

            $role = Role::query()->where('role_name->en', 'Administrator')->first()
                ?? Role::create(['role_name' => ['fr' => 'Administrateur', 'en' => 'Administrator']]);
            $user->roles()->syncWithoutDetaching([$role->id]);
        });

        $this->info('Administrator access granted.');

        return self::SUCCESS;
    }
}
