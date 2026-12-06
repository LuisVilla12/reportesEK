<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reporte extends Model
{
    //
    protected $fillable = [
        'user_id',
        'nombre',
        'archivo',
        'estado',
        'parametros',
        'error'
    ];

     protected $casts = [
        'parametros' => 'array',
    ];
}
