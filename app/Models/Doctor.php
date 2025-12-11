<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'specialty', 'bio', 'user_id'];

    // Relación: Un médico tiene muchas citas
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // IMPORTANTE: Esto permite buscar al médico por su 'slug' en la URL automáticamente
    public function getRouteKeyName()
    {
        return 'slug';
    }
}