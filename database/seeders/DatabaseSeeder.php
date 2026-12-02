<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->crearUsuarios();

        // Productos de ejemplo: en local siempre, en producción solo si SEED_DEMO_DATA=true
        if (! app()->environment('production') || env('SEED_DEMO_DATA', false)) {
            $this->call(DemoProductsSeeder::class);
        }
    }

    private function crearUsuarios(): void
    {
        $esProduccion = app()->environment('production');

        // En local, "password" para probar. En producción la contraseña viene
        // de variables de entorno y, si no está puesta, no se crea la cuenta.
        $cuentas = [
            ['admin@almacen.test', 'Administrador', User::ROLE_ADMIN, env('ADMIN_PASSWORD')],
            ['empleado@almacen.test', 'Empleado', User::ROLE_EMPLOYEE, env('EMPLOYEE_PASSWORD')],
        ];

        foreach ($cuentas as [$email, $name, $role, $password]) {
            $password = $password ?: ($esProduccion ? null : 'password');

            if (! $password) {
                $this->command?->warn("Sin contraseña en el entorno para {$email}: no se crea.");
                continue;
            }

            User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => $password, 'role' => $role]
            );
        }
    }
}
