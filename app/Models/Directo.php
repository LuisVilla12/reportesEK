<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Directo extends Model
{

    protected $table = 'directos';

    protected $fillable = [
        'n1',
        'n2',
        'n3',
        'n4',
        'clave',
        'descripcion',
        'cuenta',
        'auxiliar',
        'mes1',
        'mes2',
        'mes3',
        'mes4',
        'mes5',
        'mes6',
        'mes7',
        'mes8',
        'mes9',
        'mes10',
        'mes11',
        'mes12',
        'total',
    ];
}
