<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EstadosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $estados = [
            ['nombre' => 'Aguascalientes', 'clave' => 'AGU'],
            ['nombre' => 'Baja California', 'clave' => 'BCN'],
            ['nombre' => 'Baja California Sur', 'clave' => 'BCS'],
            ['nombre' => 'Campeche', 'clave' => 'CAM'],
            ['nombre' => 'Chiapas', 'clave' => 'CHP'],
            ['nombre' => 'Chihuahua', 'clave' => 'CHH'],
            ['nombre' => 'Ciudad de México', 'clave' => 'CMX'],
            ['nombre' => 'Coahuila', 'clave' => 'COA'],
            ['nombre' => 'Colima', 'clave' => 'COL'],
            ['nombre' => 'Durango', 'clave' => 'DUR'],
            ['nombre' => 'Guanajuato', 'clave' => 'GUA'],
            ['nombre' => 'Guerrero', 'clave' => 'GRO'],
            ['nombre' => 'Hidalgo', 'clave' => 'HID'],
            ['nombre' => 'Jalisco', 'clave' => 'JAL'],
            ['nombre' => 'México', 'clave' => 'MEX'],
            ['nombre' => 'Michoacán', 'clave' => 'MIC'],
            ['nombre' => 'Morelos', 'clave' => 'MOR'],
            ['nombre' => 'Nayarit', 'clave' => 'NAY'],
            ['nombre' => 'Nuevo León', 'clave' => 'NLE'],
            ['nombre' => 'Oaxaca', 'clave' => 'OAX'],
            ['nombre' => 'Puebla', 'clave' => 'PUE'],
            ['nombre' => 'Querétaro', 'clave' => 'QUE'],
            ['nombre' => 'Quintana Roo', 'clave' => 'ROO'],
            ['nombre' => 'San Luis Potosí', 'clave' => 'SLP'],
            ['nombre' => 'Sinaloa', 'clave' => 'SIN'],
            ['nombre' => 'Sonora', 'clave' => 'SON'],
            ['nombre' => 'Tabasco', 'clave' => 'TAB'],
            ['nombre' => 'Tamaulipas', 'clave' => 'TAM'],
            ['nombre' => 'Tlaxcala', 'clave' => 'TLA'],
            ['nombre' => 'Veracruz', 'clave' => 'VER'],
            ['nombre' => 'Yucatán', 'clave' => 'YUC'],
            ['nombre' => 'Zacatecas', 'clave' => 'ZAC'],
        ];

        \DB::table('estados')->delete();

        foreach ($estados as $estado) {
            \DB::table('estados')->insert([
                'nombre' => $estado['nombre'],
                'clave' => $estado['clave'],
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
