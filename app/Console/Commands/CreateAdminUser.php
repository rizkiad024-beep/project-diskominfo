<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdminUser extends Command
{
    protected $signature = 'app:create-admin {name : Nama lengkap admin} {email : Email admin} {--password= : Kata sandi admin}';

    protected $description = 'Membuat akun admin tanpa kredensial bawaan';

    public function handle(): int
    {
        $password = $this->option('password') ?: $this->secret('Kata sandi admin (minimal 12 karakter)');

        $validator = Validator::make([
            'name' => $this->argument('name'),
            'email' => $this->argument('email'),
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(12)->mixedCase()->numbers()->symbols()->uncompromised()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::query()->create([
            'name' => $this->argument('name'),
            'email' => $this->argument('email'),
            'password' => $password,
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        $this->info('Akun admin berhasil dibuat. Silakan masuk melalui /admin/login.');

        return self::SUCCESS;
    }
}
