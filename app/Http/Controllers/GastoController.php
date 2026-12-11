<?php

namespace App\Http\Controllers;

use App\Models\Gasto;
use App\Models\Movimientos;
use App\Models\Directo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            'area'=>['required'],
            'area_cuenta'=>['required'],
            'fecha' =>['required'],
            'importe'=>['required'],
            'referencia'=>['required'],
            'tipo_movimiento'=>['required'],
            'presupuesto'=>['required'],
            'cc'=>['required'],
            'clasificacion'=>['required'],
        ]);

        DB::transaction(function () use ($request) {
        //Crea el registro del gasto
            $gasto=Gasto::create([
                'area'=>$request->area,
                'area_cuenta'=>$request->area_cuenta,
                'clave'=>$request->area ."-" . $request->area_cuenta,
                'numero'=>1,
                'fecha'=>$request->fecha,
                'importe'=>$request->importe,
                'referencia'=>$request->referencia,
                'poliza'=>'0',
                'tipo_movimiento'=>$request->tipo_movimiento,
                'presupuesto'=>$request->presupuesto,
                'cc'=>$request->cc,
                'clasificacion'=>$request->clasificacion,
            ]);
        //Si es presupuestado crea registro de TBMovimientos
        if($gasto->presupuesto){
            Movimientos::create([
                'area'=>$request->$gasto->area,
                'area_cuenta'=>$gasto->area_cuenta,
                'clave'=>$gasto->area."-".$gasto->area,
                'numero'=>0,
                'fecha'=>$gasto->fecha,
                'importe'=>$gasto->importe *1.12,
                'referencia'=>$gasto->referencia,
                'tipo'=>$gasto->tipo
            ]
        );
        //ACTUALIZA GATALOGO
        // Obtener el mes de la fecha
        $mes = date('n', strtotime($request->fecha));
        $columnaMes = 'mes' . $mes;
        // Incrementa en el catalogo

        Directo::where('n1', $request->area)
            ->where('n2', $request->area_cuenta)
            ->increment($columnaMes, $request->importe);
        }
        });
return back()->with('success', 'Pago registrado correctamente.');    }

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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gasto $gasto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gasto $gasto)
    {
        //
    }
}
