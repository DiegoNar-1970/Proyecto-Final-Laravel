<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    // --- CAMBIO NUCLEAR: ---
    // En lugar de $fillable, usamos $guarded vacio.
    // Esto le dice a Laravel: "Deja pasar TODO, no bloquees nada".
    protected $guarded = []; 

    protected $casts = [
        'scheduled_at' => 'datetime',
        'scheduled_end' => 'datetime',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
    
    public function getRouteKeyName()
    {
        return 'slug';
    }
}