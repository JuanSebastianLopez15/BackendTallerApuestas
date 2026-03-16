<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\Apuestas;
use App\Models\Cuotas;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class ApuestaController extends Controller{

    /**
     *Muestra la lista de todas las apuestas
     */
    public function index(){
        $apuestas = Apuestas::all();
        return response()->json([
            'message' => 'Apuestas disponibles',
            'data' => $apuestas,
        ]);
    }
    /**
    *Registra una nueva apuesta, descuenta el saldo y calcula la ganancia
    */
    public function store(Request $request){

        $validator = Validator::make($request-> all(), [
            //no genero el id porque la base de datos lo genera sola
            //ganancia no lo pongo porque el usuario no puede escribir cuando espera ganar
            //el estado no lo puede escribir el usuario tampoco, eso lo configura el admin
            'usuario_id' => 'required|numeric',
            'evento_id' => 'required|numeric',
            'tipo_apuesta' => 'required|string|max:100',
            'monto' => 'required|numeric|min:0',
            'cuota' => 'required|numeric',//no deberia pedir la cuota, pero asi se hace mas sencillo el ejercicio
        ]);
        if($validator->fails()){
            return response()-> json([
                'errors' => $validator->errors()
            ],422);
        }

        $montoV = $request->input('monto');
        $cuotaV = $request->input('cuota');
        $ganancia = $montoV * $cuotaV;

        $user = User::find($request->usuario_id);
        if ($user->saldo < $request->monto) {
            return response()->json(['message' => 'Saldo insuficiente'], 400);
        }
        $user->saldo -= $request->monto;
        $user->save();

        $apuesta = Apuestas::create([
            'usuario_id' => $request->input('usuario_id'),
            'evento_id' => $request->input('evento_id'),
            'tipo_apuesta' => $request->input('tipo_apuesta'),
            'monto' => $request->input('monto'),
            'cuota' => $request->input('cuota'),
            'estado' => 'pendiente',//esperamos respuesta de los eventos deportivos, lo dejamos fijo por ahora
            'ganancia' => $ganancia,
        ]);
        return response()->json([
            'message' => 'Apuesta creada correctamente',
            'data' => $apuesta,
        ],201);
    }

    /**
    *Busca y muestra una apuesta especifica por su ID
    */
    public function show(String $id){

        $apuesta = Apuestas::find($id);

        if(!$apuesta){
            return response()->json([
                'message' => "No se encontro la apuesta con id ($id)"
            ],404);
        }
        return response()->json([
            'message' => "Apuesta encontrada con id ($id)",
            'data' => $apuesta
        ], 200);
    }

    /**
    *Actualiza los datos de una apuesta existente
    */
    public function update(Request $request, String $id){

        $apuesta = Apuestas::find($id);
        if(!$apuesta){
            return response()->json([
                'message' => "No se encontro la apuesta con id ($id)"
            ], 404);
        }
        $validator = Validator::make($request->all(), [
            'evento_id' => $request->evento_id,
            'tipo_apuesta' => 'required|string|max:100',
            'monto' => 'required|numeric|min:0',
        ]);
        if($validator->fails()){
            return response()-> json([
                'errors' => $validator->errors()
            ],422);
        }
        $apuesta->update([
            'evento_id' => $request->input('evento_id'),
            'tipo_apuesta' => $request->input('tipo_apuesta'),
            'monto' => $request->input('monto'),
        ]);
        return response()->json([
            'message' => "Apuesta con id ($id) actualizado correctamente",
            'data' => $apuesta
        ],200);
    }
    /**
     *Elimina una apuesta de la BD
     */
    public function destroy(String $id){

        $apuesta = Apuestas::find($id);

        if(!$apuesta){
            return response()->json([
                'message'=>"No se encontro la apuesta con id ($id)"
            ], 404);
        }

        $apuesta -> delete();
        return response()->json([
            'message' => "Apuesta con id ($id) se elimino"
        ], 200);

    }

}
