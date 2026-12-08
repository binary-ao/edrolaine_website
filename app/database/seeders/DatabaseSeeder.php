<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Instalação inicial: perfis e permissões, Super Administrador e conteúdos institucionais.
     * Pode ser executado mais do que uma vez: os seeders não duplicam registos existentes.
     */
    public function run(): void
    {
        $this->call([
            AccessControlSeeder::class,
            AdminUserSeeder::class,
            InitialContentSeeder::class,
        ]);
    }
}
