<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CursoController extends Controller
{
    /**
     * Lista todos los cursos.
     */
    public function index()
    {
        $this->authorize('viewAny', Curso::class);

        $cursos = Curso::with('estudiantes')->get();

        if ($cursos->isEmpty()) {
            return response()->json([
                'message' => 'No hay cursos registrados',
                'data'    => [],
                'status'  => 404
            ], 404);
        }

        return response()->json([
            'message' => 'Listado de cursos',
            'data'    => $cursos,
            'status'  => 200
        ], 200);
    }

    /**
     * Crea un nuevo curso.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Curso::class);

        // VALIDACIÓN
        $validator = Validator::make($request->all(), [
            'nombre'   => 'required',
            'codigo'   => 'required|unique:cursos,codigo',
            'creditos' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Errores de validación',
                'errors'  => $validator->errors(),
                'status'  => 400
            ], 400);
        }

        // CREAR CURSO
        $curso = Curso::create($validator->validated());

        if (!$curso) {
            return response()->json([
                'message' => 'Error al crear el curso',
                'status'  => 500
            ], 500);
        }

        return response()->json([
            'message' => 'Curso creado con éxito',
            'data'    => $curso,
            'status'  => 201
        ], 201);
    }

    /**
     * Muestra un curso por ID.
     */
    public function show(string $id)
    {
        $curso = Curso::find($id);

        if (!$curso) {
            return response()->json([
                'message' => 'Curso no encontrado',
                'status'  => 404
            ], 404);
        }

        $this->authorize('view', $curso);

        return response()->json([
            'message' => 'Curso encontrado',
            'data'    => $curso,
            'status'  => 200
        ], 200);
    }

    /**
     * Actualiza un curso.
     */
    public function update(Request $request, string $id)
    {
        $curso = Curso::find($id);

        if (!$curso) {
            return response()->json([
                'message' => 'Curso no encontrado',
                'status'  => 404
            ], 404);
        }

        $this->authorize('update', $curso);

        // VALIDACIÓN (unique ignorando el propio ID)
        $validator = Validator::make($request->all(), [
            'nombre'   => 'required',
            'codigo'   => 'required|unique:cursos,codigo,' . $curso->id,
            'creditos' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Errores de validación',
                'errors'  => $validator->errors(),
                'status'  => 400
            ], 400);
        }

        $curso->update($validator->validated());

        return response()->json([
            'message' => 'Curso actualizado correctamente',
            'data'    => $curso,
            'status'  => 200
        ], 200);
    }

    /**
     * Elimina un curso.
     */
    public function destroy(string $id)
    {
        $curso = Curso::find($id);

        if (!$curso) {
            return response()->json([
                'message' => 'Curso no encontrado',
                'status'  => 404
            ], 404);
        }

        $this->authorize('delete', $curso);

        $curso->delete();

        return response()->json([
            'message' => 'Curso eliminado correctamente',
            'status'  => 200
        ], 200);
    }
}
