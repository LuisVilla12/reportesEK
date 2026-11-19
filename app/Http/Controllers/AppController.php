<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
// Importar excel
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Support\Facades\DB;

// Importar el Exportador
use App\Exports\DiferenciaSaldosClientesExport;
use App\Exports\OtrosCargosExport;
use App\Exports\AnticipoProveedoresExport;
use App\Exports\PostventaExport;
use App\Exports\ClientesEntregadosExport;
use App\Exports\ProgramacionPagosExport;
use App\Exports\ValorProyectoExport;
use App\Exports\FondoGarantiaContratistaExport;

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

        public function otrosCargos()
    {
        // Inicio de la cola

        $fecha = now()->format('Y-m-d_H-i-s');

        $archivo = "exports/otros_cargos_{$fecha}.xlsx";

        Excel::queue(
            new OtrosCargosExport,
            $archivo,
            'local'
        );


        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }

      public function programacionPagosContables()
    {
        // Inicio de la cola

        $fecha = now()->format('Y-m-d_H-i-s');

        $archivo = "exports/programacion_pagos_contables_{$fecha}.xlsx";

        Excel::queue(
            new ProgramacionPagosExport,
            $archivo,
            'local'
        );


        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }
       public function reportePostventa()
    {
        // Inicio de la cola
        $fecha = now()->format('Y-m-d_H-i-s');
        $archivo = "exports/reporte_postventa_{$fecha}.xlsx";

        Excel::queue(
            new PostventaExport,
            $archivo,
            'local'
        );
        $archivo2 = "exports/reporte_clientes_entregados_{$fecha}.xlsx";
        Excel::queue(
            new ClientesEntregadosExport,
            $archivo2,
            'local'
        );

        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }
    public function valorProyecto()
    {
        // Inicio de la cola

        $fecha = now()->format('Y-m-d_H-i-s');

        $archivo = "exports/valor_proyecto_{$fecha}.xlsx";

        Excel::queue(
            new ValorProyectoExport,
            $archivo,
            'local'
        );


        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }

    public function fondoGarantiaConstratista()
    {
        // Inicio de la cola

        $fecha = now()->format('Y-m-d_H-i-s');

        $archivo = "exports/fondo_garantia_{$fecha}.xlsx";

        Excel::queue(
            new FondoGarantiaContratistaExport,
            $archivo,
            'local'
        );
        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }
}
