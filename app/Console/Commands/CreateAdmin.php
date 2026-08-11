<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\CrmPermissions;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin
        {--email= : Administrator email address}
        {--first-name=Admin : Administrator first name}
        {--last-name=User : Administrator last name}
        {--password= : Password (omit to enter it securely)}';

    protected $description = 'Create the first CRM super administrator';

    public function handle(): int
    {
        $email = (string) ($this->option('email') ?: $this->ask('Email address'));
        $password = (string) ($this->option('password') ?: $this->secret('Password'));
        $attributes = [
            'email' => $email,
            'first_name' => (string) $this->option('first-name'),
            'last_name' => (string) $this->option('last-name'),
            'password' => $password,
        ];

        $validator = Validator::make($attributes, [
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'password' => ['required', Password::min(12)->letters()->numbers()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $role = CrmPermissions::sync();
        $user = User::query()->create([
            ...$validator->validated(),
            'password' => $password,
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);
        $user->assignRole($role);

        $this->info("Super administrator {$user->email} created.");

        return self::SUCCESS;
    }
}
