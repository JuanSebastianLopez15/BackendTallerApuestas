<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apuestas extends Model
{
    use HasFactory;
    /**
     * Definimos los campos de la tabla apuestas que se pueden llenar
     */
    protected $fillable = [
        'usuario_id',
        'evento_id',
        'tipo_apuesta',
        'monto',
        'cuota',
        'estado',
        'ganancia',
    ];

}
