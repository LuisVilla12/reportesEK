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
            //Crea el registro del gasto
            $gasto = Gasto::create([
                'area' => $request->area,
                'area_cuenta' => $request->area_cuenta,
                'clave' => $request->area . "-" . $request->area_cuenta,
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
            //Si es presupuestado crea registro de TBMovimientos
            if ($gasto->presupuesto) {
                $movimiento = Movimientos::create(
                    [
                        'area' => $gasto->area,
                        'area_cuenta' => $gasto->area_cuenta,
                        'clave' => $gasto->area . "-" . $gasto->area,
                        'numero' => 0,
                        'fecha' => $gasto->fecha,
                        'importe' => $gasto->importe * 1.12,
                        'referencia' => $gasto->referencia,
                        'poliza' => $gasto->id,
                        'tipo' => $gasto->clasificacion,
                        'gasto_id' => $gasto->id
                    ]
                );

                $mes = date('n', strtotime($gasto->fecha));
                $columnaMes = 'mes' . $mes;

                //ACTUALIZA GATALOGO
                if ($movimiento->tipo == 0) {
                    Directo::where('n1', $movimiento->area)
                        ->where('n2', $movimiento->area_cuenta)
                        ->increment($columnaMes, $movimiento->importe);
                } else {
                    Indirecto::where('n1', $movimiento->area)
                        ->where('n2', $movimiento->area_cuenta)
                        ->increment($columnaMes, $movimiento->importe);
                }
            }
        });

        return back()->with('success', 'Pago registrado correctamente.');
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
            'clasificacion' => ['required'],
        ]);

        DB::transaction(function () use ($gasto, $request) {

            // Bloquear gasto
            $gasto = Gasto::whereKey($gasto->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Obtener movimiento relacionado
            $movimiento = $gasto->movimiento;

            // Guardar datos anteriores
            $anterior = [
                'area' => $gasto->area,
                'area_cuenta' => $gasto->area_cuenta,
                'fecha' => $gasto->fecha,
                'importe' => $gasto->importe,
                'presupuesto' => (int) $gasto->presupuesto,
            ];

            // Nuevos datos
            $nuevo = [
                'area' => $request->area,
                'area_cuenta' => $request->area_cuenta,
                'fecha' => $request->fecha,
                'importe' => $request->importe,
                'presupuesto' => (int) $request->presupuesto,
            ];

            // Función para actualizar Directo
            $actualizarDirecto = function ($datos, $operacion) {

                $mes = Carbon::parse($datos['fecha'])->month;
                $columnaMes = 'mes' . $mes;

                $directo = Directo::where('n1', $datos['area'])
                    ->where('n2', $datos['area_cuenta'])
                    ->lockForUpdate()
                    ->first();

                if (!$directo) {
                    throw new \Exception(
                        "No existe Directo para el área {$datos['area']} y cuenta {$datos['area_cuenta']}."
                    );
                }

                if ($operacion === 'restar') {
                    $directo->decrement($columnaMes, $datos['importe']);
                } else {
                    $directo->increment($columnaMes, $datos['importe']);
                }
            };

            // Si el gasto tiene movimientos debe restarlo
            if ($anterior['presupuesto'] === 1) {
                $actualizarDirecto($anterior, 'restar');
            }

            // 2. Actualizar gasto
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
                'clasificacion' => $request->clasificacion,
            ]);

            // 3. Sincronizar movimiento y catálogo
            if ($nuevo['presupuesto'] === 1) {

                // Crear o actualizar movimiento mediante la relación
                $gasto->movimiento()->updateOrCreate(
                    [],
                    [
                        'area' => $gasto->area,
                        'area_cuenta' => $gasto->area_cuenta,
                        'clave' => $gasto->clave,
                        'numero' => $gasto->numero,
                        'fecha' => $gasto->fecha,
                        'importe' => $gasto->importe,
                        'referencia' => $gasto->referencia,
                        'poliza' => $gasto->poliza,
                        'tipo' => $gasto->tipo_movimiento,
                    ]
                );

                // Sumar nuevo importe
                $actualizarDirecto($nuevo, 'sumar');
            } else {
                $gasto->movimiento()->delete();
            }
        });

        return back()->with('success', 'Gasto actualizado correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gasto $gasto)
    {
        //
    }
}
