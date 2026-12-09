<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AreaSeeder::class);

        User::updateOrCreate(
            ['usuario' => 'admin'],
            [
                'name' => 'Administrador',
                'email' => 'admin@aramacao.org',
                'password' => 'Admin123!',
                'rol' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['usuario' => 'voluntario1'],
            [
                'name' => 'Juan Perez',
                'email' => 'voluntario@aramacao.org',
                'password' => 'Voluntario1!',
                'rol' => 'voluntario',
            ]
        );
    }
}