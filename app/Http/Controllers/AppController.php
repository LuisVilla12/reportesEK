<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

// Importar el Exportador
use App\Exports\DiferenciaSaldosClientesExport;
use App\Exports\OtrosCargosExport;
use App\Exports\AnticipoProveedoresExport;
use App\Exports\PostventaExport;
use App\Exports\ClientesEntregadosExport;
use App\Exports\ProgramacionPagosExport;
use App\Exports\ValorProyectoExport;
use App\Exports\FondoGarantiaContratistaExport;
use App\Exports\PresupuestoDirectoExport;
use App\Exports\PresupuestoIndirectoExport;
use App\Exports\CostoDirectoExport;
use App\Exports\CostoIndirecto6000Export;
use App\Exports\CostoIndirecto1290Export;
use App\Exports\RequisicionPagosExport;

use App\Models\Reporte;
use Illuminate\Http\Request;

class AppController extends Controller
{
    // NO SOLICITA NADA
    public function anticipoProveedores()
    {
        // Inicio de la cola

        $fecha = now()->format('Y-m-d_H-i-s');

        $archivo = "exports/anticipo_proveedores_{$fecha}.xlsx";

        // Crear registro
        $reporte = Reporte::create([
            'user_id' => auth()->id(),
            'nombre' => 'Anticipo de proveedores',
            'archivo' => $archivo,
            'estado' => 'pendiente',
            'parametros' => [],
            'error' => null
        ]);

        // Iniciar cola
        Excel::queue(
            new AnticipoProveedoresExport($reporte->id),
            $archivo,
            'public'
        );

        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }
    // NO SOLICITA NADA
    public function diferenciaSaldosClientes()
    {
        // Inicio de la cola

        $fecha = now()->format('Y-m-d_H-i-s');

        $archivo = "exports/diferencia_saldos_{$fecha}.xlsx";

         $reporte = Reporte::create([
            'user_id' => auth()->id(),
            'nombre' => 'Diferencia de saldos de clientes',
            'archivo' => $archivo,
            'estado' => 'pendiente',
            'parametros' => [],
            'error' => null
        ]);

        Excel::queue(
            new DiferenciaSaldosClientesExport,
            $archivo,
            'public'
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

        // Crear registro
        $reporte = Reporte::create([
            'user_id' => auth()->id(),
            'nombre' => 'Otros cargos',
            'archivo' => $archivo,
            'estado' => 'pendiente',
            'parametros' => [],
            'error' => null
        ]);


        Excel::queue(
            new OtrosCargosExport($reporte->id),
            $archivo,
            'public'
        );


        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }

    // SOLICITAN INFO
    public function programacionPagosContables(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
        ]);

        $fecha = now()->format('Y-m-d_H-i-s');

        $archivo = "exports/programacion_pagos_contables_{$fecha}.xlsx";

        Excel::queue(
            new ProgramacionPagosExport($request->fecha),
            $archivo,
            'public'
        );


        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }
    public function reportePostventa(Request $request)
    {
        $request->validate([
            'mes' => 'required|integer|min:1|max:12',
            'anio' => 'required|integer|min:2000|max:2100',
        ]);
        // Inicio de la cola
        $fecha = now()->format('Y-m-d_H-i-s');
        $archivo = "exports/reporte_postventa_{$fecha}.xlsx";

        Excel::queue(
            new PostventaExport($request->mes, $request->anio),
            $archivo,
            'public'
        );
        $archivo2 = "exports/reporte_clientes_entregados_{$fecha}.xlsx";
        Excel::queue(
            new ClientesEntregadosExport,
            $archivo2,
            'public'
        );

        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }
    public function valorProyecto(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ]);

        $fecha = now()->format('Y-m-d_H-i-s');

        $archivo = "exports/valor_proyecto_{$fecha}.xlsx";

        Excel::queue(
            new ValorProyectoExport($request->id),
            $archivo,
            'public'
        );


        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }

    public function fondoGarantiaConstratista(Request $request)
    {
        //
        $request->validate([
            'proveedor' => 'required',
            'cc' => 'required',
        ]);


        $fecha = now()->format('Y-m-d_H-i-s');

        $archivo = "exports/fondo_garantia_{$fecha}.xlsx";

        Excel::queue(
            new FondoGarantiaContratistaExport($request->proveedor, $request->cc),
            $archivo,
            'public'
        );
        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }

    public function presupuesto(Request $request)
    {
        // Inicio de la cola
        $request->validate([
            'mes' => 'required|integer|min:1|max:12',
            'anio' => 'required|integer|min:2000|max:2100',
        ]);

        $fecha = now()->format('Y-m-d_H-i-s');

        $archivo = "exports/presupuesto_directo_{$fecha}.xlsx";
        $archivo2 = "exports/presupuesto_indirecto_{$fecha}.xlsx";

        Excel::queue(
            new PresupuestoDirectoExport($request->mes, $request->anio),
            $archivo,
            'public'
        );
        Excel::queue(
            new PresupuestoIndirectoExport($request->mes, $request->anio),
            $archivo2,
            'public'
        );
        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }

    public function costoDirecto(Request $request)
    {

        $request->validate([
            'mes' => 'required|integer|min:1|max:12',
            'anio' => 'required|integer|min:2000|max:2100',
        ]);

        $fecha = now()->format('Y-m-d_H-i-s');
        $archivo = "exports/costo_indirecto_1292-1294_{$fecha}.xlsx";
        $archivo2 = "exports/costo_indirecto_6000-6001_{$fecha}.xlsx";
        $archivo3 = "exports/costo_indirecto_1290_{$fecha}.xlsx";

        Excel::queue(
            new CostoDirectoExport($request->mes, $request->anio),
            $archivo,
            'public'
        );
        Excel::queue(
            new CostoIndirecto6000Export($request->mes, $request->anio),
            $archivo2,
            'public'
        );
        Excel::queue(
            new CostoIndirecto1290Export($request->mes, $request->anio),
            $archivo3,
            'public'
        );

        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }

    // SOLICITA FECHA
    public function requisicionPagos(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
        ]);

        $fecha = now()->format('Y-m-d_H-i-s');
        $archivo = "exports/requisicion_pagos_{$fecha}.xlsx";

        Excel::queue(
            new RequisicionPagosExport($request->fecha),
            $archivo,
            'public'
        );

        return back()->with(
            'success',
            'La exportación se está generando. Te notificaremos cuando esté lista.'
        );
    }


    // FINANCIERO
    public function menu()
    {
        return view('menu');
    }

    public function catalogos()
    {
        return view('catalogos');
    }

    // Descarga de reportes
    public function reportes()
    {
        $reportes = Reporte::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('reportes.index', compact('reportes'));
    }

    public function descargar(Reporte $reporte)
    {
        $ruta = storage_path('app/public/' . $reporte->archivo);
        return response()->download($ruta);

    }
}
