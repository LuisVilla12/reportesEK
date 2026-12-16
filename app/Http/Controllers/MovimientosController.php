<?php

namespace App\Http\Controllers;

use App\Models\Directo;
use App\Models\Indirecto;
use App\Models\Movimientos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class MovimientosController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request, string $tipo)
    {
        $buscar = $request->input('buscar');
        $fecha = $request->input('fecha');

        $movimientos = Movimientos::query()
            ->where('tipo', $tipo)
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('referencia', 'LIKE', "%{$buscar}%")
                        ->orWhere('clave', 'LIKE', "%{$buscar}%")
                        ->orWhere('numero', 'LIKE', "%{$buscar}%")
                        ->orWhere('poliza', 'LIKE', "%{$buscar}%");
                });
            })
            ->when($fecha, function ($query) use ($fecha) {
                $query->whereDate('fecha', $fecha);
            })
            ->orderBy('fecha')
            ->paginate(15)
            ->withQueryString();

        return view('movimientos.index', compact('movimientos', 'buscar', 'fecha', 'tipo'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($tipo)
    {
        //
        return view('movimientos.create', ['tipo' => $tipo]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $tipo)
    {
        $request->validate([
            'area' => ['required'],
            'area_cuenta' => ['required'],
            'fecha' => ['required'],
            'importe' => ['required'],
            'referencia' => ['required'],
        ]);

        DB::transaction(function () use ($request, $tipo) {

            $movimiento = Movimientos::create(
                [
                    'area' => $request->area,
                    'area_cuenta' => $request->area_cuenta,
                    'clave' => $request->area . "-" . $request->area_cuenta,
                    'numero' => 0,
                    'poliza' => $request->fecha . $request->area . $request->area_cuenta . 'M',
                    'fecha' => $request->fecha,
                    'importe' => $request->importe,
                    'referencia' => $request->referencia,
                    'tipo' => $tipo
                ]
            );

            // Obtener el mes de la fecha
            $mes = date('n', strtotime($request->fecha));
            // Construir nombre de columna: mes1, mes2... mes12
            $columnaMes = 'mes' . $mes;

            //INCREMENTA EL CATALOGO DEPENDIENDO EL MOVIMIENTO
            if ($movimiento->tipo == 0) {
                Directo::where('n1', $request->area)
                    ->where('n2', $request->area_cuenta)
                    ->increment($columnaMes, $request->importe);
            } else {
                Indirecto::where('n1', $request->area)
                    ->where('n2', $request->area_cuenta)
                    ->increment($columnaMes, $request->importe);
            }
        });


        return back()->with('success', 'Movimiento registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Movimientos $movimientos)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movimientos $movimiento)
    {
        return view('movimientos.edit', compact('movimiento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Movimientos $movimientos)
    {
        $request->validate([
            'area' => ['required'],
            'area_cuenta' => ['required'],
            'fecha' => ['required'],
            'importe' => ['required'],
            'referencia' => ['required'],
        ]);

        DB::transaction(function () use ($movimientos, $request) {
            // RECUPERAR DATOS ANTERIORES
            $areaAnterior = $movimientos->area;
            $cuentaAnterior = $movimientos->area_cuenta;
            $importeAnterior = (float) $movimientos->importe;
            $fechaAnterior = $movimientos->fecha;
            $mesAnterior = date('n', strtotime($fechaAnterior));
            $columnaAnterior = 'mes' . $mesAnterior;
            $tipo_movimiento = (int)$movimientos->tipo;


            if ($tipo_movimiento == 0) {

                $afectados = Directo::where('n1', $areaAnterior)
                    ->where('n2', $cuentaAnterior)
                    ->decrement($columnaAnterior, $importeAnterior);
            } else {
                $afectados = Indirecto::where('n1', $areaAnterior)
                    ->where('n2', $cuentaAnterior)
                    ->decrement($columnaAnterior, $importeAnterior);
            }

            // ACTUALIZA EL MOVIMIENTO
            $movimientos->update([
                'area' => $request->area,
                'area_cuenta' => $request->area_cuenta,
                'fecha' => $request->fecha,
                'importe' => $request->importe,
                'referencia' => $request->referencia,
            ]);
            $mesNuevo = date('n', strtotime($request->fecha));
            $columnaNuevo = 'mes' . $mesNuevo;

            //ACTULIZA EL CATALOGO
            if ($tipo_movimiento == 0) {
                Directo::where('n1', $movimientos->area)
                    ->where('n2', $movimientos->area_cuenta)
                    ->increment($columnaNuevo, $movimientos->importe);
            } else {
                Indirecto::where('n1', $movimientos->area)
                    ->where('n2', $movimientos->area_cuenta)
                    ->increment($columnaNuevo, $movimientos->importe);
            }
        });
        return back()->with('success', 'Movimiento actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movimientos $movimientos)
    {
        //
    }

    public function validarCatalogo(Request $request, $tipo)
{
    abort_unless(in_array($tipo, ['0', '1']), 404);

    $modelo = $tipo == 0
        ? Directo::class
        : Indirecto::class;

    $registro = $modelo::where('n1', $request->area)
        ->where('n2', $request->area_cuenta)
        ->first();

    return response()->json([
        'direccion' => $registro?->n1,
        'gasto' => $registro?->descripcion,

        'direccion_valida' => $registro !== null,
        'gasto_valido' => $registro !== null,
    ]);
}

}
