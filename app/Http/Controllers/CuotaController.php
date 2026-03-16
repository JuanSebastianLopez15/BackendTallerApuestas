<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\Cuotas;
use Illuminate\Support\Facades\Validator;

class CuotaController extends Controller{
    /**
     * Muestra todas las cuotas registradas en el sistema
     */
    public function index(){
        $cuotas = Cuotas::all();
        return response()->json([
            'message' => 'Cuotas disponibles',
            'data' => $cuotas,
        ]);
    }
    /**
     * Crea una nueva cuota asociada a un evento deportivo
     */
    public function store(Request $request){

        $validator = Validator::make($request-> all(), [
            'evento_id' => 'required|numeric',
            'tipo_apuesta' => 'required|string',
            'cuota' => 'required|numeric',
        ]);
        if($validator->fails()){
            return response()-> json([
                'errors' => $validator->errors()
            ],422);
        }
        $cuotas = Cuotas::create([
            'evento_id'    => $request->evento_id,
            'tipo_apuesta' => $request->tipo_apuesta,
            'cuota'        => $request->cuota,
        ]);
        return response()->json([
            'message' => 'Cuota creada correctamente',
            'data' => $cuotas,
        ],201);
    }
    /**
     * Busca una cuota especifica usando su ID
     */
    public function show(String $id){

        $cuota = Cuotas::find($id);

        if(!$cuota){
            return response()->json([
                'message' => "No se encontro la cuota con id ($id)"
            ],404);
        }
        return response()->json([
            'message' => "cuota encontrada con id ($id)",
            'data' => $cuota
        ], 200);
    }
    /**
     * Actualiza los valores de una cuota ya existente
     */
    public function update(Request $request, String $id){

        $cuota = Cuotas::find($id);
        if(!$cuota){
            return response()->json([
                'message' => "No se encontro la cuota con id ($id)"
            ], 404);
        }
        $validator = Validator::make($request-> all(), [
            'evento_id' => 'required|numeric',
            'tipo_apuesta' => 'required|string',
            'cuota' => 'required|numeric',
        ]);
        if($validator->fails()){
            return response()-> json([
                'errors' => $validator->errors()
            ],422);
        }
        $cuota->update([
            'evento_id' => $request->input('evento_id'),
            'tipo_apuesta' => $request->input('tipo_apuesta'),
            'cuota' => $request->input('cuota'),
        ]);
        return response()->json([
            'message' => "Cuota con id ($id) actualizado correctamente",
            'data' => $cuota
        ],200);

    }
    /**
     * Borra una cuota del sistema de forma permanente
     */
    public function destroy(String $id){

        $cuota = Cuotas::find($id);

        if(!$cuota){
            return response()->json([
                'message'=>"No se encontro la cuota con id ($id)"
            ], 404);
        }

        $cuota -> delete();
        return response()->json([
            'message' => "Cuota con id ($id) se elimino"
        ], 200);

    }

}
