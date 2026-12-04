<?php

namespace App\Http\Controllers;

use App\Models\Indirecto;
use Illuminate\Http\Request;

class IndirectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $indirectos = Indirecto::query()
        ->when($buscar, function ($query, $buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('direccion', 'LIKE', "%{$buscar}%");
            });
        })
        ->paginate(15)
        ->withQueryString();

        return view('indirecto.index', compact('indirectos', 'buscar'));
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
    public function show(Indirecto $indirecto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Indirecto $indirecto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Indirecto $indirecto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Indirecto $indirecto)
    {
        //
    }
}
