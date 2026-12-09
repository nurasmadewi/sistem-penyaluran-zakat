<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ResetPassword extends Command
{
    protected $signature = 'zakat:reset-password {--password= : Kata sandi baru (minimal 8 karakter)}';

    protected $description = 'Mengganti kata sandi pengurus bila lupa';

    public function handle(): int
    {
        $user = User::query()->first();
        if (! $user) {
            $this->error('Belum ada pengguna. Buka aplikasi di browser untuk membuat kata sandi.');

            return self::FAILURE;
        }
        $sandi = $this->option('password') ?: $this->secret('Kata sandi baru (minimal 8 karakter)');
        if (! is_string($sandi) || mb_strlen($sandi) < 8) {
            $this->error('Kata sandi minimal 8 karakter.');

            return self::FAILURE;
        }
        $user->update(['password' => $sandi]);
        $this->info('Kata sandi berhasil diganti.');

        return self::SUCCESS;
    }
}
