<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder{
    /**
     * Este metodo se encarga de crear usuarios iniciales por defecto
     */
    public function run(){
        //creamos el rol de administrador
        User::updateOrCreate(
            ['email'=>'admin@api.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'rol' => User::ROLE_ADMIN,
            ]
        );
        //creamos el rol de usuario
        User::updateOrCreate(
            ['email' => 'usuario@api.com'],
            [
                'name' => 'Usuario',
                'password' => Hash::make('password'),
                'rol' => User::ROLE_USUARIO,
            ]
        );
    }
}
