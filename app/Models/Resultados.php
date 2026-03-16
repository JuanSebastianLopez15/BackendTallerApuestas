<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resultados extends Model
{
    use HasFactory;
    /**
    * Definimos los campos de la tabla Resultados que se pueden llenar
    */
    protected $fillable = [
        'evento_id',
        'resultado',
    ];

}
