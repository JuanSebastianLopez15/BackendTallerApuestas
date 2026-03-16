<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller{
    /**
     * Muestra la lista de todos los usuarios registrados en la base de datos
     */
    public function index(){
        $usuarios = User::all();
        return response()->json([
            'message' => 'Usuarios disponibles',
            'data' => $usuarios,
        ]);
    }
    /**
     * Crea un nuevo usuario, encriptando su clave y asignando un saldo inicial
     */
    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'saldo' => 'required|numeric|min:0',
            'rol' => 'required|string',
        ]);

        if($validator->fails()){
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $usuario = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->password),
            'saldo' => $request->input('saldo'),
            'rol' => $request->input('rol'),
        ]);

        return response()->json([
            'message' => 'Usuario creado correctamente',
            'data' => $usuario,
        ], 201);
    }
    /**
     * Busca la informacion de un usuario especifico por su ID
     */
    public function show(String $id){

        $usuario = User::find($id);

        if(!$usuario){
            return response()->json([
                'message' => "No se encontro el usuario con id ($id)"
            ], 404);
        }

        return response()->json([
            'message' => "Usuario encontrado con id ($id)",
            'data' => $usuario
        ], 200);
    }
    /**
     * Actualiza los datos de un usuario, como su nombre, email o saldo
     */
    public function update(Request $request, String $id){

        $usuario = User::find($id);

        if(!$usuario){
            return response()->json([
                'message' => "No se encontro el usuario con id ($id)"
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            //no genero el id porque la base de datos lo genera sola
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:100',
            'password' => 'required|string|min:6',
            'saldo' => 'required|numeric|min:0',
            'rol' => 'required|string|max:50',
        ]);

        if($validator->fails()){
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $usuario->update([
            'name' => $request->input('name', $usuario->name),
            'email' => $request->input('email', $usuario->email),
            'password' => bcrypt($request->input('password', $usuario->password)),
            'saldo' => $request->input('saldo', $usuario->saldo),
            'rol' => $request->input('rol', $usuario->rol),
        ]);

        return response()->json([
            'message' => "Saldo de usuario con id ($id) actualizado correctamente",
            'data' => $usuario
        ], 200);
    }
    /**
     * Elimina a un usuario del sistema de forma definitiva
     */
    public function destroy(String $id){

        $usuario = User::find($id);

        if(!$usuario){
            return response()->json([
                'message'=>"No se encontro el usuario con id ($id)"
            ], 404);
        }

        $usuario->delete();

        return response()->json([
            'message' => "Usuario con id ($id) se elimino"
        ], 200);
    }
}
