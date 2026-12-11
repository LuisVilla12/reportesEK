<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gasto extends Model
{
 protected $fillable = [
        'area',
        'area_cuenta',
        'clave',
        'numero',
        'fecha',
        'importe',
        'referencia',
        'poliza',
        'tipo_movimiento',
        'presupuesto',
        'saldo_inicial',
        'saldo_final',
        'cc',
        'clasificacion',
        'gasto_id',
    ];


}
