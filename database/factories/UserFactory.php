<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'curp' => $this->generateCurp(),
            'telefono' => fake()->numerify('##########'),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Generar una CURP aleatoria que cumpla con el formato general.
     */
    protected function generateCurp(): string
    {
        $estados = [
            'AS', 'BC', 'BS', 'CC', 'CL', 'CM', 'CS', 'CH', 'DF', 'DG',
            'GT', 'GR', 'HG', 'JC', 'MC', 'MN', 'MS', 'NT', 'NL', 'OC',
            'PL', 'QT', 'QR', 'SP', 'SL', 'SR', 'TC', 'TS', 'TL', 'VZ',
            'YN', 'ZS', 'NE',
        ];

        $letras = Str::upper(fake()->lexify('????'));
        $fecha = fake()->date('ymd');
        $genero = fake()->randomElement(['H', 'M']);
        $estado = fake()->randomElement($estados);
        $internos = Str::upper(fake()->lexify('???'));
        $homoclave = strtoupper(fake()->bothify('?##'));

        return $letras . $fecha . $genero . $estado . $internos . $homoclave;
    }
}
