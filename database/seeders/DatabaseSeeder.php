<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            EstadosSeeder::class,
        ]);

        User::updateOrCreate(
            ['curp' => 'TEST010101HDFRRLA9'],
            [
                'name' => 'Administrador',
                'telefono' => '5512345678',
                'password' => Hash::make('Password123'),
                'is_admin' => true,
                'numero_empleado' => 'ADMIN001',
            ]
        );
    }
}
