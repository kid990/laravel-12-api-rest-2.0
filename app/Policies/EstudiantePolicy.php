<?php

namespace App\Policies;

use App\Models\Estudiante;
use App\Models\User;

class EstudiantePolicy
{
    public function viewAny(User $user): bool
    {
        // Todos los usuarios autenticados pueden ver la lista
        return true;
    }

    public function view(User $user, Estudiante $estudiante): bool
    {
        // Todos pueden ver un estudiante
        return true;
    }

    public function create(User $user): bool
    {
        // Solo admin puede crear estudiantes
        return $user->isAdmin();
    }

    public function update(User $user, Estudiante $estudiante): bool
    {
        // El estudiante puede editar sus propios datos O el admin
        return $user->id === $estudiante->user_id || $user->isAdmin();
    }

    public function delete(User $user, Estudiante $estudiante): bool
    {
        // Solo admin puede eliminar
        return $user->isAdmin();
    }

    public function restore(User $user, Estudiante $estudiante): bool
    {
        // Solo admin puede restaurar
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Estudiante $estudiante): bool
    {
        // Solo admin puede eliminar permanentemente
        return $user->isAdmin();
    }
}
