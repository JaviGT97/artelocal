<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'prueba@artelocal.local'],
            ['name' => 'Usuario de pruebas', 'password' => Hash::make('password'), 'rol' => 'administrador']
        );

        $this->call(CatalogoSeeder::class);
        $this->call(TiendasSeeder::class);
    }
}
