<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimientos extends Model
{
    //
    protected $table = 'movimientos';
    protected $fillable = [
        'area',
        'area_cuenta',
        'clave',
        'numero',
        'fecha',
        'importe',
        'referencia',
        'poliza',
        'tipo'
    ];
}
