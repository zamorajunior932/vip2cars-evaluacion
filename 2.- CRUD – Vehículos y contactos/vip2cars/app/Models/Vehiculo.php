<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    protected $fillable = [
        'placa',
        'marca',
        'modelo',
        'fabricacion',
        'nombre_cliente',
        'apellidos_cliente',
        'documento',
        'correo',
        'telefono'
    ];
}
