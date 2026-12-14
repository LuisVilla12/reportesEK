<?php

namespace App\Http\Controllers;

use App\Models\Gasto;
use App\Models\Movimientos;
use App\Models\Directo;
use App\Models\Indirecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GastoController extends Controller
{

    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $fecha = $request->input('fecha');

        $pagos = Gasto::query()
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('direccion', 'LIKE', "%{$buscar}%")
                        ->orWhere('cc', 'LIKE', "%{$buscar}%")
                        ->orWhere('clave', 'LIKE', "%{$buscar}%")
                        ->orWhere('numero', 'LIKE', "%{$buscar}%")
                        ->orWhere('referencia', 'LIKE', "%{$buscar}%")
                        ->orWhere('poliza', 'LIKE', "%{$buscar}%");
                });
            })
            ->when($fecha, function ($query, $fecha) {
                $query->whereDate('fecha', $fecha);
            })
            ->paginate(15)
            ->withQueryString();

        return view('pagos.index', compact('pagos', 'buscar', 'fecha'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('pagos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Validacion
        $request->validate([
            'area' => ['required'],
            'area_cuenta' => ['required'],
            'fecha' => ['required'],
            'importe' => ['required'],
            'referencia' => ['required'],
            'tipo_movimiento' => ['required'],
            'presupuesto' => ['required'],
            'cc' => ['required'],
            'clasificacion' => ['required'],
        ]);


DB::transaction(function () use ($request) {

    // 1. CREAR GASTO
    $gasto = Gasto::create([
        'area' => $request->area,
        'area_cuenta' => $request->area_cuenta,
        'clave' => $request->area . '-' . $request->area_cuenta,
        'numero' => 1,
        'fecha' => $request->fecha,
        'importe' => $request->importe,
        'referencia' => $request->referencia,
        'poliza' => $request->fecha . $request->area . $request->area_cuenta . 'M',
        'tipo_movimiento' => $request->tipo_movimiento,
        'presupuesto' => $request->presupuesto,
        'cc' => $request->cc,
        'clasificacion' => $request->clasificacion,
    ]);

    // 2. SI TIENE PRESUPUESTO, CREAR MOVIMIENTO
    if ((int) $gasto->presupuesto == 1) {

        $movimiento = Movimientos::create([
            'area' => $gasto->area,
            'area_cuenta' => $gasto->area_cuenta,
            'clave' => $gasto->area . '-' . $gasto->area_cuenta,
            'numero' => 0,
            'fecha' => $gasto->fecha,
            'importe' => $gasto->importe * 1.12,
            'referencia' => $gasto->referencia,
            'poliza' => $gasto->id,
            'tipo' => $gasto->clasificacion,
            'gasto_id' => $gasto->id,
        ]);

        // 3. DETERMINAR MES
        $mes = date('n', strtotime($gasto->fecha));
        $columnaMes = 'mes' . $mes;

        // 4. ACTUALIZAR CATÁLOGO SEGÚN CLASIFICACIÓN
        if ((int) $gasto->clasificacion === 0) {

            $catalogo = Directo::where('n1', $gasto->area)
                ->where('n2', $gasto->area_cuenta)
                ->first();

        } elseif ((int) $gasto->clasificacion === 1) {

            $catalogo = Indirecto::where('n1', $gasto->area)
                ->where('n2', $gasto->area_cuenta)
                ->first();

        } else {
            throw new \Exception('Clasificación de gasto no válida.');
        }

        if (!$catalogo) {
            throw new \Exception('No se encontró el registro en el catálogo.');
        }

        // 5. INCREMENTAR IMPORTE
        $catalogo->increment($columnaMes, $movimiento->importe);
    }

});
    return back()->with('success', 'Gasto registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Gasto $gasto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gasto $gasto)
    {
        return view('pagos.edit', ['gasto' => $gasto]);
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Gasto $gasto)
    {

        $request->validate([
            'area' => ['required'],
            'area_cuenta' => ['required'],
            'fecha' => ['required', 'date'],
            'importe' => ['required', 'numeric', 'min:0'],
            'referencia' => ['required'],
            'tipo_movimiento' => ['required'],
            'presupuesto' => ['required', 'in:0,1'],
            'cc' => ['required'],
            'clasificacion' => ['required', 'in:0,1'],
        ]);

        DB::transaction(function () use ($gasto, $request) {

            // 1. DATOS ANTERIORES
            $anterior = [
                'area' => $gasto->area,
                'area_cuenta' => $gasto->area_cuenta,
                'fecha' => $gasto->fecha,
                'importe' => (float) $gasto->importe,
                'presupuesto' => (int) $gasto->presupuesto,
                'clasificacion' => (int) $gasto->clasificacion,
            ];

            // 2. DATOS NUEVOS
            $nuevo = [
                'area' => $request->area,
                'area_cuenta' => $request->area_cuenta,
                'fecha' => $request->fecha,
                'importe' => (float) $request->importe,
                'presupuesto' => (int) $request->presupuesto,
                'clasificacion' => (int) $request->clasificacion,
            ];

            // 3. FUNCIÓN PARA ACTUALIZAR CATÁLOGO
            $actualizarCatalogo = function ($datos, $operacion) {

                $mes = Carbon::parse($datos['fecha'])->month;
                $columnaMes = 'mes' . $mes;

                if ($datos['clasificacion'] == 0) {
                    $modelo = new Directo();
                } elseif ($datos['clasificacion'] == 1) {
                    $modelo = new Indirecto();
                } else {
                    throw new \Exception('Clasificación no válida.');
                }

                $registro = $modelo->newQuery()
                    ->where('n1', $datos['area'])
                    ->where('n2', $datos['area_cuenta'])
                    ->lockForUpdate()
                    ->first();

                if (!$registro) {
                    throw new \Exception(
                        "No existe registro en el catálogo para el área {$datos['area']} y cuenta {$datos['area_cuenta']}."
                    );
                }

                if ($operacion === 'restar') {
                    $registro->decrement($columnaMes, ($datos['importe'])*1.12);
                } else {
                    $registro->increment($columnaMes, ($datos['importe'])*1.12);
                }
            };

            // 4. RESTAR DEL CATÁLOGO ANTERIOR
            if ($anterior['presupuesto'] === 1) {
                $actualizarCatalogo($anterior, 'restar');
            }

            // 5. ACTUALIZAR GASTO
            $gasto->update([
                'area' => $nuevo['area'],
                'area_cuenta' => $nuevo['area_cuenta'],
                'clave' => $nuevo['area'] . '-' . $nuevo['area_cuenta'],
                'fecha' => $nuevo['fecha'],
                'importe' => $nuevo['importe'],
                'presupuesto' => $nuevo['presupuesto'],
                'referencia' => $request->referencia,
                'tipo_movimiento' => $request->tipo_movimiento,
                'saldo_inicial' => 0,
                'saldo_final' => 0,
                'cc' => $request->cc,
                'clasificacion' => $nuevo['clasificacion'],
            ]);

            // 6. SINCRONIZAR MOVIMIENTO
            if ($nuevo['presupuesto'] == 1) {

                $gasto->movimiento()->updateOrCreate(
                    [],
                    [
                        'area' => $gasto->area,
                        'area_cuenta' => $gasto->area_cuenta,
                        'clave' => $gasto->clave,
                        'numero' => $gasto->numero,
                        'fecha' => $gasto->fecha,
                        'importe' => ($gasto->importe)*1.12,
                        'referencia' => $gasto->referencia,
                        'poliza' => $gasto->poliza,
                        'tipo' => $gasto->clasificacion,
                    ]
                );
                // 7. SUMAR AL CATÁLOGO NUEVO
                $actualizarCatalogo($nuevo, 'sumar');
            } else {

                // 8. ELIMINAR MOVIMIENTO SI EXISTE
                $gasto->movimiento()->delete();
            }
        });

        return back()->with('success', 'Gasto actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gasto $gasto){

    DB::transaction(function () use ($gasto) {
        // Si el gasto tiene presupuesto, revertimos el importe del catálogo
        if ((int) $gasto->presupuesto === 1) {
            // Buscamos el movimiento relacionado
            $movimiento = Movimientos::where('gasto_id', $gasto->id)->first();
            if ($movimiento) {
                $mes = date('n', strtotime($movimiento->fecha));
                $columnaMes = 'mes' . $mes;
                // Determinamos el catálogo según la clasificación
                if ((int) $movimiento->tipo === 0) {

                    $catalogo = Directo::where('n1', $movimiento->area)
                        ->where('n2', $movimiento->area_cuenta)
                        ->first();

                } else {

                    $catalogo = Indirecto::where('n1', $movimiento->area)
                        ->where('n2', $movimiento->area_cuenta)
                        ->first();
                }

                if (!$catalogo) {
                    throw new \Exception('No se encontró el registro en el catálogo.');
                }

                // Restamos el importe que se había agregado al crear
                $catalogo->decrement($columnaMes, $movimiento->importe);

                // Eliminamos el movimiento
                $movimiento->delete();
            }
        }

        // Finalmente eliminamos el gasto
        $gasto->delete();
    });

    return redirect()
        ->route('pagos.index')
        ->with('success', 'Gasto eliminado correctamente.');
}

public function consultarCatalogo(Request $request)
{
    $request->validate([
        'clasificacion' => 'required|in:0,1',
        'area' => 'required',
        'area_cuenta' => 'required',
        'cc' => 'nullable',
    ]);

    $tabla = $request->clasificacion == 0
        ? 'directos'
        : 'indirectos';

    $direccion = DB::table($tabla)
        ->where('n1', $request->area)
        ->first();

    $gasto = DB::table($tabla)
        ->where('n1', $request->area)
        ->where('n2', $request->area_cuenta)
        ->first();

    $centro = null;

    if ($request->filled('cc')) {
        $centro = DB::table('centros')
            ->where('numero', $request->cc)
            ->value('nombre');
    }

   return response()->json([
    'direccion' => $direccion->descripcion ?? null,
    'gasto' => $gasto->descripcion ?? null,

    'direccion_valida' => (bool) $direccion,
    'gasto_valido' => (bool) $gasto,

    'centro' => $centro,
    'centro_valido' => (bool) $centro,
]);
}

}
