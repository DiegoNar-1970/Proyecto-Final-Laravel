<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class AdminDoctorController extends Controller
{
    // 1. LISTADO
    public function index()
    {
        return Inertia::render('Admin/Doctors/Index', [
            'doctors' => Doctor::all()
        ]);
    }

    // 2. FORMULARIO CREAR
    public function create()
    {
        return Inertia::render('Admin/Doctors/Create');
    }

    // 3. GUARDAR NUEVO
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'required|string|max:255',
            'bio' => 'nullable|string',
        ]);

        Doctor::create([
            'name' => $validated['name'],
            'specialty' => $validated['specialty'],
            'bio' => $validated['bio'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->route('doctors.index');
    }

    // 4. FORMULARIO EDITAR (ESTE ES EL QUE FALTABA VISUALMENTE)
    public function edit(Doctor $doctor)
    {
        return Inertia::render('Admin/Doctors/Edit', [
            'doctor' => $doctor
        ]);
    }

    // 5. ACTUALIZAR EXISTENTE
    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'required|string|max:255',
            'bio' => 'nullable|string',
        ]);

        $doctor->update([
            'name' => $validated['name'],
            'specialty' => $validated['specialty'],
            'bio' => $validated['bio'],
            // No actualizamos el slug para no romper enlaces
        ]);

        return redirect()->route('doctors.index');
    }

    // 6. ELIMINAR
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('doctors.index');
    }
}