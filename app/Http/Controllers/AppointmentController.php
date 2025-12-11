<?php
//acepta y rechaza citas y gestiona las citas publicas
namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;
use Illuminate\Support\Str;
// use Illuminate\Support\Facades\Mail; // Desactivado
// use App\Mail\AppointmentStatusNotification; // Desactivado

class AppointmentController extends Controller
{
    // 1. FORMULARIO PÚBLICO 
    public function create(Request $request)
    {
        $request->validate([
            'doctor' => 'required|exists:doctors,slug',
            'date' => 'required|date',
            'time' => 'required',
        ]);

        $doctor = Doctor::where('slug', $request->doctor)->firstOrFail();
        
        return Inertia::render('Appointments/Create', [
            'doctor' => $doctor,
            'date' => $request->date,
            'time' => $request->time,
        ]);
    }

    // 2. GUARDAR CITA 
public function store(Request $request)
    {
        // 1. Validamos solo lo básico para que no falle por formatos raros
        $request->validate([
            'patient_name' => 'required',
            'patient_email' => 'required',
            'doctor_id' => 'required',
            'scheduled_at' => 'required'
        ]);

        // 2. Calculamos fechas
        $duration = (int) env('APPOINTMENT_DURATION_MINUTES', 20);
        $start = Carbon::parse($request->scheduled_at); // Usamos request directo
        $end = $start->copy()->addMinutes($duration);

        // 3. GUARDAMOS DIRECTO 
        Appointment::create([
            'slug' => Str::uuid(),
            'doctor_id' => $request->doctor_id,
            'patient_name' => $request->patient_name,
            'patient_email' => $request->patient_email,
            'patient_phone' => $request->patient_phone,
            'scheduled_at' => $start,
            'scheduled_end' => $end,
            'status' => 'pending',
        ]);

        // 4. Redirigir al éxito
        return redirect()->route('appointments.success');
    }
    // 3. PANTALLA DE ÉXITO
    public function success()
    {
        return Inertia::render('Appointments/Success');
    }

    // --- ADMINISTRACIÓN ---

    // 4. LISTAR CITAS (Para el panel admin)
    public function index()
    {
        $appointments = Appointment::with('doctor')
            ->orderBy('scheduled_at', 'desc')
            ->get();

        return Inertia::render('Admin/Appointments', [
            'appointments' => $appointments
        ]);
    }

    // 5. ACEPTAR CITA
    public function accept(Appointment $appointment)
    {
        $appointment->update(['status' => 'confirmed']);
        return back()->with('message', 'Cita confirmada correctamente.');
    }

    // 6. RECHAZAR CITA
    public function reject(Appointment $appointment)
    {
        $appointment->update(['status' => 'rejected']);
        return back()->with('message', 'Cita rechazada.');
    }
}