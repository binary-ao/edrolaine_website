<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Primeiro Super Administrador, a partir de ADMIN_NAME / ADMIN_EMAIL / ADMIN_PASSWORD no .env.
 * Se ADMIN_PASSWORD estiver vazio, é gerada uma password aleatória e mostrada uma única vez.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = mb_strtolower(trim((string) env('ADMIN_EMAIL')));
        if ($email === '') {
            $this->command?->warn('ADMIN_EMAIL não definido no .env: nenhum Super Administrador foi criado.');

            return;
        }
        if (User::where('email', $email)->exists()) {
            $this->command?->info("O utilizador $email já existe.");

            return;
        }

        $password = (string) env('ADMIN_PASSWORD');
        $generated = $password === '';
        if ($generated) {
            $password = Str::password(16, symbols: false);
        }

        User::create([
            'name' => env('ADMIN_NAME', 'Super Administrador'),
            'email' => $email,
            'password' => $password,
            'role_id' => Role::where('slug', config('permissions.super_admin_role'))->value('id'),
            'is_active' => true,
        ]);

        $this->command?->info("Super Administrador criado: $email");
        if ($generated) {
            $this->command?->warn("Password gerada (guarde-a agora e altere-a após o primeiro acesso): $password");
        }
    }
}
