<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Docente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DocenteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Docente::class);

        $docentes = Docente::all();

        if ($docentes->isEmpty()) {
            return response()->json([
                "message" => "No hay docentes registrados",
                "data" => [],
                "status" => 404
            ], 404);
        }

        return response()->json([
            "message" => "Listado de docentes",
            "data" => $docentes,
            "status" => 200
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Docente::class);

        $validator = Validator::make($request->all(), [
            "user_id" => "required|exists:users,id",
            "nombre" => "required|min:3",
            "correo" => "required|email|unique:docentes,correo",
            "telefono" => "required|min:9|max:16",
            "especialidad" => "nullable|string"
        ]);

        if ($validator->fails()) {
            return response()->json([
                "message" => "Error al validar",
                "errors" => $validator->errors(),
                "status" => 400
            ], 400);
        }

        $docente = Docente::create($validator->validated());

        if (!$docente) {
            return response()->json([
                "message" => "Error al crear docente",
                "status" => 500
            ], 500);
        }

        return response()->json([
            "message" => "Docente creado con éxito",
            "data" => $docente,
            "status" => 201
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Docente $docente)
    {
        $this->authorize('view', $docente);

        return response()->json([
            "message" => "Docente encontrado",
            "data" => $docente,
            "status" => 200
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Docente $docente)
    {
        $this->authorize('update', $docente);

        $validator = Validator::make($request->all(), [
            "nombre" => "sometimes|required|min:3",
            "correo" => "sometimes|email|unique:docentes,correo," . $docente->id,
            "telefono" => "sometimes|min:9|max:16",
            "especialidad" => "nullable|string",
            "estado" => "sometimes|in:activo,inactivo"
        ]);

        if ($validator->fails()) {
            return response()->json([
                "message" => "Error al validar",
                "errors" => $validator->errors(),
                "status" => 400
            ], 400);
        }

        $docente->update($validator->validated());

        return response()->json([
            "message" => "Docente actualizado con éxito",
            "data" => $docente,
            "status" => 200
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Docente $docente)
    {
        $this->authorize('delete', $docente);

        $docente->delete();

        return response()->json([
            "message" => "Docente eliminado con éxito",
            "status" => 200
        ], 200);
    }
}
