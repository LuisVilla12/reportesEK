<?php

namespace App\Http\Controllers;

use App\Exports\AnticipoProveedoresExport;
use App\Jobs\MarcarExportacionCompleta;
use App\Http\Controllers\Controller;
// Importar excel
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Support\Facades\DB;

// Importar el Exportador
use App\Exports\DiferenciaSaldosClientesExport;

class AppController extends Controller
{
    //
    public function index()
    {
        return view('reportes');
    }

    public function diferenciaSaldosClientes()
    {
        // Inicio de la cola

        $fecha = now()->format('Y-m-d_H-i-s');

        $archivo = "exports/diferencia_saldos_{$fecha}.xlsx";

        Excel::queue(
            new DiferenciaSaldosClientesExport,
            $archivo,
            'local'
        );


        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }

    public function anticipoProveedores()
    {
        // Inicio de la cola

        $fecha = now()->format('Y-m-d_H-i-s');

        $archivo = "exports/anticipo_proveedores_{$fecha}.xlsx";

        Excel::queue(
            new AnticipoProveedoresExport,
            $archivo,
            'local'
        );


        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }
}
