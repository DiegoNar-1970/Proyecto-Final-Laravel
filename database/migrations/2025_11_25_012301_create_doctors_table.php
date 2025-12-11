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
    Schema::create('doctors', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('slug')->unique(); // Para la URL amigable: /doctors/dr-perez
        $table->string('specialty')->default('Traumatología y ortopedia'); // Tu especialidad fija
        $table->text('bio')->nullable(); // Descripción del médico
        $table->foreignId('user_id')->nullable()->constrained(); // Opcional: si el médico tiene usuario admin
        $table->timestamps();
    });
}
};
