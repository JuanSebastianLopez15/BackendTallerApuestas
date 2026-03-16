<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    /**
    * Primer paso del login: Valida el usuario y genera un codigo de 6 digitos
    */
    public function login(Request $request){
            $credenciales = $request -> only('email', 'password');
            //si los datos son validos genera un codigo
            if(Auth::validate($credenciales)){
                $codigo = random_int(100000, 999999);
                //guardar el codigo
                $user = User::where('email', $request->input('email'))->first();
                $user->otp_code = $codigo;
                $user->otp_expiration = now()->addMinutes(10); //10 min de vida al codigo 'sala de espera'
                //los 10m de config > jwt son para dentro del sistema
                $user->save();

                //Enviar correo, info sacada de stack overflow y laracasts
                Mail::raw("Hola, tu código de verificación para la API es: $codigo", function ($message) use ($user) {
                    $message->to($user->email)->subject('Tu código de acceso');
                });
                return response()->json([
                    'message' => 'Credenciales correctas, correo enviado',
                    'codigo' => $codigo
                ], 200);
            }
            else{
                return response()->json([
                    'email'=>'La credenciales no son correctas'
                ],401);
            }
        }
    /**
    * Muestra la informacion del usuario que esta conectado actualmente
    */
    public function me(){
        return response()->json(auth('api')->user());
    }
    /**
     * Cierra la sesion del usuario invalidando el token actual
     */
    public function logout()
    {
        try {

            JWTAuth::invalidate(JWTAuth::getToken());

            return response()->json([
                'message' => 'Sesion cerrada exitosamente'
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'error' => 'No se pudo cerrar la sesion, el token podria ser invalido o ya expiro'
            ], 500);
        }
    }
    /**
     * Renueva el token de acceso cuando esta por vencer
     */
    public function refresh()
    {
        try {
            $newToken = JWTAuth::refresh(JWTAuth::getToken());

            return response()->json([
                'access_token' => $newToken,
                'token_type' => 'bearer',
                'message' => 'Token renovado exitosamente'
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'error' => 'No se pudo renovar el token. Inicie sesion nuevamente.'
            ], 401);
        }
    }
    /**
    * Segundo paso del login: Verifica el codigo enviado al correo y entrega el Token JWT
    */
    public function verifyOtp(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp_code' => 'required|numeric'
        ]);
        if($validator->fails()){
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
        $user = User::where('email', $request->input('email'))->first();
        if(!$user){
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], 404);
        }
        if($user->otp_code != $request->input('otp_code')){//se compara el codigo con el de la base de datos
            return response()->json([
                'message' => 'El código es incorrecto'
            ], 401);
        }
        if(now() > $user->otp_expiration){
            return response()->json([
                'message' => 'El código ha expirado. Vuelve a hacer login.'
            ], 401);
        }
        $token = JWTAuth::fromUser($user);//genero el token
        return response()->json([
            'message' => 'Autenticación exitosa',
            'token' => $token
        ], 200);
    }

}
