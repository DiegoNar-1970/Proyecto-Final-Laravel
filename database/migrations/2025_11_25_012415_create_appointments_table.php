<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->string('slug')->unique(); // Identificador único público de la cita
        
        // Relación con el médico
        $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
        
        // Datos del paciente (público)
        $table->string('patient_name');
        $table->string('patient_email');
        $table->string('patient_phone')->nullable();
        
        // Fecha y Hora
        $table->dateTime('scheduled_at'); // Día y hora exacta
        $table->dateTime('scheduled_end'); // Hora fin (calculada automáticamente)
        
        // Estado: pendiente, confirmada, rechazada, completada
        $table->enum('status', ['pending', 'confirmed', 'rejected', 'completed'])->default('pending');
        
        $table->timestamps();
    });
}
};
