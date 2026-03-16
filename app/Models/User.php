<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;


class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;
    //indicamos los roles que van a existir en el proyecto
    const ROLE_ADMIN='admin';
    const ROLE_USUARIO='usuario';

    /**
    * Definimos los campos de la tabla users que se pueden llenar
    */
    protected $fillable = [
        'name',
        'email',
        'password',
        'saldo',
        'rol',
        'otp_code', //codigo secreto
        'otp_expiration', //tiempo limite
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function getJWTIdentifier(){
        return $this->getKey();
    }

    public function getJWTCustomClaims(){
        return ['rol' => $this->rol];
    }

    public function isAdmin(): bool{
        return $this->rol === self::ROLE_ADMIN;
    }
}
