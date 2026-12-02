<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create
        {--name= : Nama administrator}
        {--email= : Email administrator}
        {--password= : Password administrator}
        {--force : Perbarui akun yang sudah ada menjadi admin}';

    protected $description = 'Membuat akun administrator pertama';

    public function handle(): int
    {
        if ($this->option('password')) {
            $this->warn('Password dari argumen CLI dapat tersimpan pada riwayat shell. Gunakan prompt interaktif bila memungkinkan.');
        }

        if ($this->option('force')) {
            $this->warn('Mode --force dapat mengubah peran dan mengaktifkan kembali akun yang sudah ada.');
        }

        $name = (string) ($this->option('name') ?: $this->ask('Nama'));
        $email = Str::lower(trim((string) ($this->option('email') ?: $this->ask('Email'))));
        $password = (string) ($this->option('password') ?: $this->secret('Password (minimal 8 karakter)'));

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', Password::min(8)],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $existing = User::query()->where('email', $email)->first();

        if ($existing && ! $this->option('force')) {
            $this->error('Email tersebut sudah terdaftar. Gunakan --force untuk memperbarui akun.');

            return self::FAILURE;
        }

        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => UserRole::Admin,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $this->info("Admin berhasil dibuat: {$user->email}");

        return self::SUCCESS;
    }
}
