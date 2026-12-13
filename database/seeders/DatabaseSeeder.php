<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Career;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Datos mínimos de arranque. Para cargar los datos de demo del sistema
     * original use: php artisan legacy:import --fresh
     */
    public function run(): void
    {
        User::query()->firstOrCreate(['email' => 'admin@demo.test'], [
            'name' => 'Admin',
            'last_name' => 'Sistema',
            'mother_last_name' => 'General',
            'role' => Role::Admin,
            // Cámbiela tras el primer ingreso. En producción defina ADMIN_PASSWORD en el entorno.
            'password' => env('ADMIN_PASSWORD', 'cambiar-esta-clave'),
        ]);

        foreach ([
            ['ICINF1100', 'Ing. en Computación e Informática'],
            ['ICI1200', 'Ing. Civil Industrial'],
            ['ICRI1300', 'Ing. Robótica'],
        ] as [$code, $name]) {
            Career::query()->firstOrCreate(['code' => $code], ['name' => $name]);
        }
    }
}
