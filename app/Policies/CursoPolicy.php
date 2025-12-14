<?php

namespace App\Policies;

use App\Models\Curso;
use App\Models\User;

class CursoPolicy
{
    public function viewAny(User $user): bool
    {
        // Todos pueden ver la lista de cursos
        return true;
    }

    public function view(User $user, Curso $curso): bool
    {
        // Todos pueden ver un curso
        return true;
    }

    public function create(User $user): bool
    {
        // Solo admin puede crear cursos
        return $user->isAdmin();
    }

    public function update(User $user, Curso $curso): bool
    {
        // Solo admin puede actualizar cursos
        return $user->isAdmin();
    }

    public function delete(User $user, Curso $curso): bool
    {
        // Solo admin puede eliminar cursos
        return $user->isAdmin();
    }

    public function restore(User $user, Curso $curso): bool
    {
        // Solo admin puede restaurar cursos
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Curso $curso): bool
    {
        // Solo admin puede eliminar permanentemente cursos
        return $user->isAdmin();
    }
}
