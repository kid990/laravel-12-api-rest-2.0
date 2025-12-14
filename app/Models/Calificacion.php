<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calificacion extends Model
{
    protected $table = 'calificaciones';
    
    protected $fillable = [
        'estudiante_id',
        'curso_id',
        'nota',
        'periodo',
    ];

    // N-1: Una calificación pertenece a un estudiante
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    // N-1: Una calificación pertenece a un curso
    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }
}
