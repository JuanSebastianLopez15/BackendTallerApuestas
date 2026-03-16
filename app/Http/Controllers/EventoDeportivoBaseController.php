<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\EventosDeportivos;
use Illuminate\Support\Facades\Validator;

class EventoDeportivoBaseController extends Controller{
    /**
    * Muestra una lista de todos los eventos deportivos registrados
    */
    public function index(){
        $eventos = EventosDeportivos::all();
        return response()->json([
            'message' => 'Eventos deportivos disponibles',
            'data' => $eventos,
        ]);
    }
    /**
     * Crea un nuevo evento deportivo en la base de datos
     */
    public function store(Request $request){

        $validator = Validator::make($request-> all(), [
            //no genero el id porque la base de datos lo genera sola
            'deporte' => 'required|string|max:100',
            'equipo_local' => 'required|string|max:100',
            'equipo_visitante' => 'required|string|max:100',
            'fecha' => 'required|date',
            'estado' => 'required|string',
        ]);
        if($validator->fails()){
            return response()-> json([
                'errors' => $validator->errors()
            ],422);
        }
        $eventos = EventosDeportivos::create([
            'deporte' => $request -> input('deporte'),
            'equipo_local' => $request -> input('equipo_local'),
            'equipo_visitante' => $request -> input('equipo_visitante'),
            'fecha' => $request -> input('fecha'),
            'estado' => $request -> input('estado'),
        ]);
        return response()->json([
            'message' => 'Evento creado correctamente',
            'data' => $eventos,
        ],201);
    }
    /**
     * Busca un evento especifico por su numero de ID
     */
    public function show(String $id){

        $evento = EventosDeportivos::find($id);

        if(!$evento){
            return response()->json([
                'message' => "No se encontro el evento con id ($id)"
            ],404);
        }
        return response()->json([
            'message' => "Evento encontrado  con id ($id)",
            'data' => $evento
        ], 200);
    }
    /**
     * Actualiza la informacion de un evento ya existente
     */
    public function update(Request $request, String $id){

        $evento = EventosDeportivos::find($id);
        if(!$evento){
            return response()->json([
                'message' => "No se encontro el evento con id ($id)"
            ], 404);
        }
        $validator = Validator::make($request-> all(), [
            //no genero el id porque la base de datos lo genera sola
            'deporte' => 'required|string|max:100',
            'equipo_local' => 'required|string|max:100',
            'equipo_visitante' => 'required|string|max:100',
            'fecha' => 'required|date',
            'estado' => 'required|string',
        ]);
        if($validator->fails()){
            return response()-> json([
                'errors' => $validator->errors()
            ],422);
        }
        $evento->update([
            'deporte' => $request -> input('deporte', $evento->deporte),
            'equipo_local' => $request -> input('equipo_local',$evento->equipo_local),
            'equipo_visitante' => $request -> input('equipo_visitante',$evento->equipo_visitante),
            'fecha' => $request -> input('fecha',$evento->fecha),
            'estado' => $request -> input('estado',$evento->estado),
        ]);
        return response()->json([
            'message' => "Evento con id ($id) actualizado correctamente",
            'data' => $evento
        ],200);

    }
    /**
     * Elimina un evento deportivo de forma permanente
     */
    public function destroy(String $id){

        $evento = EventosDeportivos::find($id);

        if(!$evento){
            return response()->json([
                'message'=>"No se encontro el evento con id ($id)"
            ], 404);
        }

        $evento -> delete();
        return response()->json([
            'message' => "Evento con id ($id) se elimino"
        ], 200);

    }

}
