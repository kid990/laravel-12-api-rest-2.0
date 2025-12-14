<?php

namespace App\Policies;

use App\Models\Docente;
use App\Models\User;

class DocentePolicy
{
    public function viewAny(User $user): bool
    {
        // Todos los usuarios autenticados pueden ver la lista
        return true;
    }

    public function view(User $user, Docente $docente): bool
    {
        // Todos pueden ver un docente
        return true;
    }

    public function create(User $user): bool
    {
        // Solo admin puede crear docentes
        return $user->isAdmin();
    }

    public function update(User $user, Docente $docente): bool
    {
        // El docente puede editar sus propios datos O el admin
        return $user->id === $docente->user_id || $user->isAdmin();
    }

    public function delete(User $user, Docente $docente): bool
    {
        // Solo admin puede eliminar
        return $user->isAdmin();
    }

    public function restore(User $user, Docente $docente): bool
    {
        // Solo admin puede restaurar
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Docente $docente): bool
    {
        // Solo admin puede eliminar permanentemente
        return $user->isAdmin();
    }
}
