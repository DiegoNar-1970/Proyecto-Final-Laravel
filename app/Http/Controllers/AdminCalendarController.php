<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class AdminCalendarController extends Controller
{
    public function index(Request $request)
    {
        // Si no seleccionan médico, mostramos el primero por defecto
        $doctorSlug = $request->query('doctor');
        $doctor = $doctorSlug ? Doctor::where('slug', $doctorSlug)->firstOrFail() : Doctor::first();
        
        $doctors = Doctor::all(); // Para el selector

        // Lógica de horas (Igual que en el público)
        $duration = (int) env('APPOINTMENT_DURATION_MINUTES', 20);
        $startHour = 8;
        $endHour = 17;
        
        $appointments = $doctor->appointments()
            ->whereIn('status', ['pending', 'confirmed'])
            ->get();

        $days = [];
        $startDate = Carbon::today();
        
        for ($i = 0; $i < 5; $i++) {
            $currentDate = $startDate->copy()->addDays($i);
            if ($currentDate->isWeekend()) continue;

            $slots = [];
            $startTime = $currentDate->copy()->setHour($startHour)->setMinute(0)->setSecond(0);
            $endTime = $currentDate->copy()->setHour($endHour)->setMinute(0)->setSecond(0);

            while ($startTime < $endTime) {
                $slotEnd = $startTime->copy()->addMinutes($duration);
                
                // Buscamos si hay cita en este hueco
                $cita = $appointments->first(function ($appointment) use ($startTime, $slotEnd) {
                    return $appointment->scheduled_at < $slotEnd && $appointment->scheduled_end > $startTime;
                });

                $slots[] = [
                    'time' => $startTime->format('H:i'),
                    'is_booked' => $cita ? true : false,
                    'status' => $cita ? $cita->status : 'free',
                    'patient_name' => $cita ? $cita->patient_name : null, // ADMIN: Ver quién es
                ];

                $startTime->addMinutes($duration);
            }

            $days[] = [
                'date' => $currentDate->format('Y-m-d'),
                'day_name' => $currentDate->locale('es')->dayName,
                'slots' => $slots,
            ];
        }

        return Inertia::render('Admin/Calendar', [
            'currentDoctor' => $doctor,
            'doctors' => $doctors,
            'weekDays' => $days,
        ]);
    }
}   