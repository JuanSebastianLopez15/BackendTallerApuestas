<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
    * Define a donde enviar al usuario si intenta entrar a una ruta sin estar autenticado
    */
    protected function redirectTo(Request $request){
        if(! $request -> expectsJson()){
            return route('login');
        }
    }
}
