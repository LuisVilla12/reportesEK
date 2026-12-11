<?php

namespace App\Http\Controllers;

use App\Models\Directo;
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
                $q->where('direccion', 'LIKE', "%{$buscar}%")
                    ->orWhere('clave', 'LIKE', "%{$buscar}%")
                    ->orWhere('numero', 'LIKE', "%{$buscar}%")
                    ->orWhere('poliza', 'LIKE', "%{$buscar}%");
            });
        })
        ->when($fecha, function ($query) use ($fecha) {
            $query->whereDate('fecha', $fecha);
        })
        ->paginate(15)
        ->withQueryString();

    return view('movimientos.index', compact('movimientos', 'buscar', 'fecha', 'tipo'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('movimientos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'area'=>['required'],
            'area_cuenta'=>['required'],
            'fecha' =>['required'],
            'importe'=>['required'],
            'referencia'=>['required'],
        ]);

        DB::transaction(function () use ($request) {

        Movimientos::create([
            'area'=>$request->area,
            'area_cuenta'=>$request->area_cuenta,
            'clave'=>$request->area."-".$request->area_cuenta,
            'numero'=>0,
            'fecha'=>$request->fecha,
            'importe'=>$request->importe,
            'referencia'=>$request->referencia,
            'tipo'=>0
            ]
        );

        // Obtener el mes de la fecha
        $mes = date('n', strtotime($request->fecha));
        // Construir nombre de columna: mes1, mes2... mes12
        $columnaMes = 'mes' . $mes;
        // Incrementa en el catalogo
        Directo::where('n1', $request->area)
            ->where('n2', $request->area_cuenta)
            ->increment($columnaMes, $request->importe);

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
            'area'=>['required'],
            'area_cuenta'=>['required'],
            'fecha' =>['required'],
            'importe'=>['required'],
            'referencia'=>['required'],
        ]);

        DB::transaction(function () use ($request) {


        });

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movimientos $movimientos)
    {
        //
    }
}
