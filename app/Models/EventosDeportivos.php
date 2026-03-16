<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventosDeportivos extends Model
{
    use HasFactory;
    protected $table = 'eventos'; //agrego esto para que la bd me detecte, me sale error
    /**
    * Definimos los campos de la tabla Eventos que se pueden llenar
    */
    protected $fillable = [
        //no pongo el id porque la base de datos lo genera sola
        'deporte',
        'equipo_local',
        'equipo_visitante',
        'fecha',
        'estado',
    ];

}
