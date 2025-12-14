<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    protected $table = 'docentes';
    
    protected $fillable = [
        'user_id',
        'nombre',
        'correo',
        'telefono',
        'especialidad',
        'estado'
    ];

    // 1-1: Docente pertenece a un User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 1-N: Docente tiene muchos cursos
    public function cursos()
    {
        return $this->hasMany(Curso::class);
    }
}
