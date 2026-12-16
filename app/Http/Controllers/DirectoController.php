<?php

namespace App\Http\Controllers;

use App\Models\Directo;
use Illuminate\Http\Request;

class DirectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
    $buscar = $request->input('buscar');
    $directos = Directo::query()
        ->when($buscar, function ($query, $buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('descripcion', 'LIKE', "%{$buscar}%");
            });
        })
        ->paginate(15)
        ->withQueryString();

    return view('directo.index', compact('directos', 'buscar'));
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
    public function show(Directo $directo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Directo $directo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Directo $directo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Directo $directo)
    {
        //
    }
}
