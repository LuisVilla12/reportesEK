<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Directo;
use App\Models\Indirecto;
use App\Models\Movimientos;
use App\Models\Presupuesto;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    //
    public function index($tipo)
    {
        return view('resultados', ['tipo' => $tipo]);
    }

    public function catalogo($tipo)
    {
        if ($tipo == 0) {
            $partidas = Directo::orderBy('n1')->get();
        } else {
            $partidas = Indirecto::orderBy('n1')->get();
        }
        $pdf = Pdf::loadView('impresion.catalogo', compact('partidas'));
        $pdf->setPaper('letter', 'portrait');
        return $pdf->stream('catalogo_partidas.pdf');
    }

    public function presupuesto($tipo)
    {
        $partidas = Presupuesto::where('tipo', '=', $tipo)->orderBy('n1')->orderBy('n2')->get();
        $pdf = Pdf::loadView('impresion.presupuesto', compact('partidas'))->setPaper('letter', 'landscape');
        return $pdf->stream('presupuesto_gastos.pdf');
    }

    public function validacionMovimiento($tipo)
    {
        $partidas = Movimientos::where('tipo', $tipo)
            ->whereMonth('fecha', 1)
            ->whereYear('fecha', 2026)
            ->orderBy('area')
            ->orderBy('area_cuenta')
            ->get();
        $pdf = Pdf::loadView('impresion.validacion', compact('partidas'))->setPaper('letter', 'portrait');
        return $pdf->stream('movimientos.pdf');
    }

    public function resumen($tipo){
        $movimientos = DB::connection('sqlsrv')
        ->table('resumen_movimientos')
        ->orderBy('n1')
        ->orderBy('n2')
        ->get();
        // dd($movimientos);
        $pdf = Pdf::loadView('impresion.resumen', compact('resumen'))->setPaper('letter', 'portrait');
        return $pdf->stream('resumen.pdf');
    }


    public function comparativo($tipo){

    }

}
