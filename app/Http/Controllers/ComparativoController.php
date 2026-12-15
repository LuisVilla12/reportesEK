<?php

namespace App\Http\Controllers;

use App\Models\Comparativo;
use Illuminate\Http\Request;

class ComparativoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request, string $tipo){
        $buscar = $request->input('buscar');
        $comparativos = Comparativo::query()
            ->where('tipo', $tipo)
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('descripcion', 'LIKE', "%{$buscar}%")
                        ->orWhere('n1', 'LIKE', "%{$buscar}%")
                        ->orWhere('n2', 'LIKE', "%{$buscar}%");
                });
            })
            ->orderBy('n1')
            ->orderBy('n2')
            ->paginate(15)
            ->withQueryString();

        return view('comparativo.index', compact('comparativos', 'buscar', 'tipo'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Comparativo $comparativo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comparativo $comparativo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comparativo $comparativo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comparativo $comparativo)
    {
        //
    }
}
