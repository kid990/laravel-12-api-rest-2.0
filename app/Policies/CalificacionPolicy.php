<?php

namespace App\Policies;

use App\Models\Calificacion;
use App\Models\User;

class CalificacionPolicy
{
    public function viewAny(User $user): bool
    {
        // Todos pueden ver calificaciones
        return true;
    }

    public function view(User $user, Calificacion $calificacion): bool
    {
        // El estudiante puede ver sus propias calificaciones, el docente del curso, o admin
        if ($user->isAdmin()) {
            return true;
        }

        // Si es estudiante, verifica que sea su calificación
        if ($user->isEstudiante() && $user->estudiante) {
            return $calificacion->estudiante_id === $user->estudiante->id;
        }

        // Si es docente, verifica que sea el docente del curso
        if ($user->isDocente() && $user->docente) {
            return $calificacion->curso->docente_id === $user->docente->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        // Solo docentes y admin pueden crear calificaciones
        return $user->isDocente() || $user->isAdmin();
    }

    public function update(User $user, Calificacion $calificacion): bool
    {
        // Solo el docente que imparte el curso puede modificar las calificaciones, o admin
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isDocente() && $user->docente) {
            return $calificacion->curso->docente_id === $user->docente->id;
        }

        return false;
    }

    public function delete(User $user, Calificacion $calificacion): bool
    {
        // Solo el docente del curso o admin pueden eliminar
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isDocente() && $user->docente) {
            return $calificacion->curso->docente_id === $user->docente->id;
        }

        return false;
    }

    public function restore(User $user, Calificacion $calificacion): bool
    {
        // Solo admin puede restaurar
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Calificacion $calificacion): bool
    {
        // Solo admin puede eliminar permanentemente
        return $user->isAdmin();
    }
}
