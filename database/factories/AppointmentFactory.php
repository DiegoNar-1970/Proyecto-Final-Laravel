<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    // Generar una fecha aleatoria en los próximos 7 días entre las 8am y 5pm
    $date = $this->faker->dateTimeBetween('now', '+7 days');
    $date->setTime(rand(8, 17), 0); // Hora en punto

    return [
        'slug' => $this->faker->uuid,
        'doctor_id' => \App\Models\Doctor::factory(), // Crea un médico si no existe
        'patient_name' => $this->faker->name,
        'patient_email' => $this->faker->email,
        'patient_phone' => $this->faker->phoneNumber,
        'scheduled_at' => $date,
        'scheduled_end' => (clone $date)->modify('+20 minutes'), // Duración de 20 mins
        'status' => $this->faker->randomElement(['pending', 'confirmed', 'rejected']),
    ];
}
}
