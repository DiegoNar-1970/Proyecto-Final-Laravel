<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class PublicDoctorController extends Controller
{
    public function show(Request $request, Doctor $doctor)
    {
        $duration = (int) env('APPOINTMENT_DURATION_MINUTES', 20); 
        $startHour = 8; 
        $endHour = 17;
        
        // 1. Definir fecha de inicio
        $dateParam = $request->query('date');
        $startDate = $dateParam ? Carbon::parse($dateParam) : Carbon::today();
        
        if ($startDate->lt(Carbon::today())) {
            $startDate = Carbon::today();
        }

        // 2. Traer citas (Traemos un rango amplio para no perder nada)
        $appointments = $doctor->appointments()
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('scheduled_at', '>=', $startDate->copy()->subDay())
            ->get();

        // 3. Generar calendario
        $days = [];
        $currentIterDate = $startDate->copy();
        
        $count = 0;
        while ($count < 5) { // 5 días a mostrar
            
            // Saltar fines de semana
            if ($currentIterDate->isWeekend()) {
                $currentIterDate->addDay();
                continue;
            }

            $slots = [];
            // Definimos inicio y fin del horario laboral para ESTE día específico
            $startTime = $currentIterDate->copy()->setHour($startHour)->setMinute(0)->setSecond(0);
            $endTime = $currentIterDate->copy()->setHour($endHour)->setMinute(0)->setSecond(0);

            while ($startTime < $endTime) {
                
                // --- CORRECCIÓN INFALIBLE ---
                // No comparamos strings largos. Comparamos objetos Carbon directamente.
                // Usamos $startTime->copy() para no alterar la variable del bucle dentro de la función.
                $currentTimeCheck = $startTime->copy();

                $isBooked = $appointments->contains(function ($appointment) use ($currentTimeCheck) {
                    // 1. ¿Es exactamente el mismo día? (Ej: Martes 5 vs Martes 5)
                    $mismoDia = $appointment->scheduled_at->isSameDay($currentTimeCheck);
                    
                    // 2. ¿Es exactamente la misma hora y minuto? (Ej: 08:20 vs 08:20)
                    $mismaHora = $appointment->scheduled_at->format('H:i') === $currentTimeCheck->format('H:i');

                    // Solo si AMBAS son verdad, está ocupado.
                    return $mismoDia && $mismaHora;
                });

                if (!$isBooked) {
                    $slots[] = $startTime->format('H:i');
                }

                $startTime->addMinutes($duration);
            }

            $days[] = [
                'date' => $currentIterDate->format('Y-m-d'),
                'day_name' => $currentIterDate->locale('es')->dayName,
                'day_number' => $currentIterDate->format('d'),
                'slots' => $slots,
            ];

            $currentIterDate->addDay();
            $count++;
        }

        return Inertia::render('Doctors/Show', [
            'doctor' => $doctor,
            'weekDays' => $days,
            'currentDate' => $startDate->format('Y-m-d'),
        ]);
    }
}