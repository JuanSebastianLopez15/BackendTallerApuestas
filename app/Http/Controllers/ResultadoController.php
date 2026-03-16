<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\Resultados;
use Illuminate\Support\Facades\Validator;

class ResultadoController extends Controller{
    /**
     * Muestra la lista de todos los resultados registrados
     */
    public function index(){
        $resultados = Resultados::all();
        return response()->json([
            'message' => 'Resultados disponibles',
            'data' => $resultados,
        ]);
    }
    /**
     * Registra el resultado final de un evento deportivo
     */
    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'evento_id' => 'required|numeric',
            'resultado' => 'required|string|max:100',
        ]);
        if($validator->fails()){
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
        $resultado = Resultados::create([
            'evento_id' => $request->input('evento_id'),
            'resultado' => $request->input('resultado'),
        ]);
        return response()->json([
            'message' => 'Resultado creado correctamente',
            'data' => $resultado,
        ], 201);
    }
    /**
     * Busca un resultado especifico usando su ID
     */
    public function show(String $id){
        $resultado = Resultados::find($id);
        if(!$resultado){
            return response()->json([
                'message' => "No se encontro el resultado con id ($id)"
            ], 404);
        }
        return response()->json([
            'message' => "Resultado encontrado con id ($id)",
            'data' => $resultado
        ], 200);
    }
    /**
     * Actualiza la informacion de un resultado ya guardado
     */
    public function update(Request $request, String $id){
        $resultado = Resultados::find($id);
        if(!$resultado){
            return response()->json([
                'message' => "No se encontro el resultado con id ($id)"
            ], 404);
        }
        $validator = Validator::make($request->all(), [
            'evento_id' => 'required|numeric',
            'resultado' => 'required|string|max:100',
        ]);
        if($validator->fails()){
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
        $resultado->update([
            'evento_id' => $request->input('evento_id'),
            'resultado' => $request->input('resultado'),
        ]);
        return response()->json([
            'message' => "Resultado con id ($id) actualizado correctamente",
            'data' => $resultado
        ], 200);
    }
    /**
     * Borra un resultado del sistema por su ID
     */
    public function destroy(String $id){
        $resultado = Resultados::find($id);
        if(!$resultado){
            return response()->json([
                'message'=>"No se encontro el resultado con id ($id)"
            ], 404);
        }
        $resultado->delete();
        return response()->json([
            'message' => "Resultado con id ($id) se elimino"
        ], 200);
    }
}
