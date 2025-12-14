<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Calificacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CalificacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Calificacion::class);

        $calificaciones = Calificacion::with(['estudiante', 'curso'])->get();

        if ($calificaciones->isEmpty()) {
            return response()->json([
                'message' => 'No hay calificaciones registradas',
                'data'    => [],
                'status'  => 404
            ], 404);
        }

        return response()->json([
            'message' => 'Listado de calificaciones',
            'data'    => $calificaciones,
            'status'  => 200
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Calificacion::class);

        $validator = Validator::make($request->all(), [
            'estudiante_id' => 'required|exists:estudiantes,id',
            'curso_id'      => 'required|exists:cursos,id',
            'nota'          => 'required|numeric|min:0|max:20',
            'periodo'       => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Errores de validación',
                'errors'  => $validator->errors(),
                'status'  => 400
            ], 400);
        }

        $calificacion = Calificacion::create($validator->validated());

        if (!$calificacion) {
            return response()->json([
                'message' => 'Error al crear la calificación',
                'status'  => 500
            ], 500);
        }

        $calificacion->load(['estudiante', 'curso']);

        return response()->json([
            'message' => 'Calificación creada con éxito',
            'data'    => $calificacion,
            'status'  => 201
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Calificacion $calificacion)
    {
        $this->authorize('view', $calificacion);

        $calificacion->load(['estudiante', 'curso']);

        return response()->json([
            'message' => 'Calificación encontrada',
            'data'    => $calificacion,
            'status'  => 200
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Calificacion $calificacion)
    {
        $this->authorize('update', $calificacion);

        $validator = Validator::make($request->all(), [
            'estudiante_id' => 'sometimes|required|exists:estudiantes,id',
            'curso_id'      => 'sometimes|required|exists:cursos,id',
            'nota'          => 'sometimes|required|numeric|min:0|max:20',
            'periodo'       => 'sometimes|required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Errores de validación',
                'errors'  => $validator->errors(),
                'status'  => 400
            ], 400);
        }

        $calificacion->update($validator->validated());
        $calificacion->load(['estudiante', 'curso']);

        return response()->json([
            'message' => 'Calificación actualizada correctamente',
            'data'    => $calificacion,
            'status'  => 200
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Calificacion $calificacion)
    {
        $this->authorize('delete', $calificacion);

        $calificacion->delete();

        return response()->json([
            'message' => 'Calificación eliminada correctamente',
            'status'  => 200
        ], 200);
    }
}
