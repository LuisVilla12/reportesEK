<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gasto extends Model
{
 protected $fillable = [
        'direccion',
        'cc',
        'p1',
        'p2',
        'clave',
        'numero',
        'fecha',
        'importe',
        'referencia',
        'poliza',
        'tipo',
    ];
}
