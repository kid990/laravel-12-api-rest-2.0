<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table = 'cursos';
    
    protected $fillable = [
        'docente_id',
        'nombre',
        'codigo',
        'creditos',
        'estado'
    ];

    // N-1: Curso pertenece a un Docente
    public function docente()
    {
        return $this->belongsTo(Docente::class);
    }

    // 1-N: Curso tiene muchas calificaciones
    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class);
    }

    // N-N: Curso tiene muchos estudiantes (a través de curso_estudiante)
    public function estudiantes()
    {
        return $this->belongsToMany(Estudiante::class, 'curso_estudiante')
            ->withPivot('fecha_inscripcion', 'estado', 'asistencias')
            ->withTimestamps();
    }
}
