<?php

namespace App\Http\Controllers;

use App\Models\Gasto;
use Illuminate\Http\Request;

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
            'fecha' =>['required'],
            'p1'=>['required'],
            'p2'=>['required'],
            'direccion'=>['required'],
            'cc'=>['required'],
            'numero'=>['required'],
            'referencia'=>['required'],
            'importe'=>['required'],
        ]);

        Gasto::create([
            'fecha'=>$request->fecha,
            'p1'=>$request->p1,
            'p2'=>$request->p2,
            'direccion'=>$request->direccion,
            'cc'=>$request->cc,
            'numero'=>$request->numero,
            'referencia'=>$request->referencia,
            'importe'=>$request->importe,
            'poliza'=>'0',
            'clave'=>$request->direccion ."-" . $request->cc,
            ]
        );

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
