<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Estudiante;


class EstudianteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Estudiante::class);

        $estudiantes = Estudiante::all();

        if($estudiantes->isEmpty()){
            $data=[
                "message"=>"no hay estudiantes registrados",
                "data"=> [],
                "status"=>404
            ];
            return response()->json($data,404);

        }

        $data=[
            "message"=> "hay registros",
            "data"=> $estudiantes,
            "status"=>200
        ];

        return response()->json($data,200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Estudiante::class);

        $validator=Validator::make($request->all(),
        [
            "nombre"=> "required",
            "correo"=>"required|email|unique:estudiantes,correo",
            "fecha_nacimiento"=>"required|date",
            "telefono"=>"required|min:9|max:16"

        ]);

        if($validator->fails()){
            return response()->json([
                "message"=> "error al validar",
                "errors"=> $validator->errors(),
                "status"=>400

            ], 400);

        };

        $estudiante=Estudiante::create($validator->validated());

        if(!$estudiante){
            return response()->json(
                [
                    "message"=> "error al crear estudiante",
                    "errors"=> $validator->errors(),
                    "status"=> 404
                ]
                );
        };

        $data=[
            "message"=>"estudiante creado con exito",
            "data"=> $estudiante,
            "status"=> 201
        ];

        return response()->json($data,201);






    }



    /**
     * Display the specified resource.
     */
    public function show(Estudiante $estudiante)
    {
        $this->authorize('view', $estudiante);

        return response()->json($estudiante, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Estudiante $estudiante)
    {
        $this->authorize('update', $estudiante);

        $validator = Validator::make($request->all(), [
            "nombre" => "sometimes|required|min:10",
            "correo" => "sometimes|email|unique:estudiantes,correo," . $estudiante->id,
            "fecha_nacimiento" => "sometimes|date",
            "telefono" => "sometimes|min:9|max:16"
        ]);

        if ($validator->fails()) {
            return response()->json([
                "message" => "error al validar",
                "errors" => $validator->errors(),
                "status" => 400
            ], 400);
        }

        $estudiante->update($validator->validated());

        $data = [
            "message" => "estudiante actualizado con exito",
            "data" => $estudiante,
            "status" => 200
        ];

        return response()->json($data, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Estudiante $estudiante)
    {
        $this->authorize('delete', $estudiante);

        $estudiante->delete();

        return response()->json([
            "message" => "estudiante eliminado con exito",
            "status" => 200
        ], 200);
    }

}
