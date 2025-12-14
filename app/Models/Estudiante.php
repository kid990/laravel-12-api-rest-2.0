<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiantes';
    
    protected $fillable = [
        'user_id',
        'nombre',
        'correo',
        'fecha_nacimiento',
        'telefono',
        'estado'
    ];

    // 1-1: Estudiante pertenece a un User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 1-N: Estudiante tiene muchas calificaciones
    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class);
    }

    // N-N: Estudiante tiene muchos cursos (a través de curso_estudiante)
    public function cursos()
    {
        return $this->belongsToMany(Curso::class, 'curso_estudiante')
            ->withPivot('fecha_inscripcion', 'estado', 'asistencias')
            ->withTimestamps();
    }
}
