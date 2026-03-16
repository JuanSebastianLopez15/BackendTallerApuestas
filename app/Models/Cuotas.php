<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuotas extends Model
{
    use HasFactory;
    protected $table = 'cuotas'; //agrego esto para que la bd me detecte, me sale error
    /**
    * Definimos los campos de la tabla cuotas que se pueden llenar
    */
    protected $fillable = [
        'evento_id',
        'tipo_apuesta',
        'cuota',
    ];

}
