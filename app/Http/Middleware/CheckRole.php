<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Se encarga de revisar si el usuario tiene el rol permitido para entrar a una ruta
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if(! $request->user()){
            return response()->json(['message'=>'No autenticado'], 401);
        }

        if(! in_array($request->user()->rol, $roles)){
            return response()->json([
                'message'=> 'No tienes permiso para esta acción, Rol es requerido'
            ], 403);

        }
    //si el rol es correcto, permite la peticion
        return $next($request);
    }
}
