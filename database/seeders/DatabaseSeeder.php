<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear un usuario administrador para TI (para entrar al panel)
        User::factory()->create([
            'name' => 'Admin Cristian',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'), // La contraseña es "password"
        ]);

        // 2. Crear Médicos Fijos para la sustentación
        $doctors = [
            'Dr. Cristian Echeverri',
            'Dra. Ana Gracia',
            'Dr. House',
            'Dr. Strange'
        ];

        foreach ($doctors as $docName) {
            $doctor = Doctor::create([
                'name' => $docName,
                'slug' => Str::slug($docName),
                'specialty' => 'Traumatología y ortopedia',
                'bio' => 'Especialista con más de 10 años de experiencia en lesiones deportivas.',
            ]);

            // 3. A cada médico le creamos 5 citas de prueba
            Appointment::factory(5)->create([
                'doctor_id' => $doctor->id
            ]);
        }
    }
}