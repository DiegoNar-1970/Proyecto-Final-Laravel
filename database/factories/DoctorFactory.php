<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Doctor>
 */
class DoctorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    // Asegúrate de importar Str arriba: use Illuminate\Support\Str;

public function definition(): array
{
    $name = 'Dr. ' . $this->faker->firstName . ' ' . $this->faker->lastName;
    return [
        'name' => $name,
        'slug' => Str::slug($name), // Convierte "Dr. Juan" en "dr-juan"
        'specialty' => 'Traumatología y ortopedia', // Requisito fijo del proyecto
        'bio' => $this->faker->text(200), // Texto de relleno
        'user_id' => null, // Por ahora sin usuario administrador asociado
    ];
}
}
