<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comparativo extends Model
{
    //
    protected $fillable = [
        'n1',
        'n2',
        'clave',
        'descripcion',
        'PRESUPUESTO_ANTERIOR',
        'GASTO_ANTERIOR',
        'DIFERENCIA_ANTERIOR',
        'PORCENTAJE_ANTERIOR',
        'PRESUPUESTO_ACTUAL',
        'GASTO_ACTUAL',
        'DIFERENCIA_ACTUAL',
        'PORCENTAJE_ACTUAL',
        'PRESUPUESTO_ACOMULADO',
        'GASTO_ACOMULADO',
        'DIFERENCIA_ACOMULADO',
        'PORCENTAJE_ACOMULADO',
        'PRESUPUESTO_RESTANTE',
        'TOTAL_RESTANTE',
        'grupo',
        'orden',
        'gasto_fijo_var',
        'tipo',
    ];
}
