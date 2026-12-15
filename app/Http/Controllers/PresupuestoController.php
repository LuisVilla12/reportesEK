<?php

namespace App\Http\Controllers;

use App\Models\Presupuesto;
use Illuminate\Http\Request;

class PresupuestoController extends Controller
{
    //
    public function index(Request $request, string $tipo){
        $buscar = $request->input('buscar');
        $presupuestos = Presupuesto::query()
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

        return view('presupuesto.index', compact('presupuestos', 'buscar', 'tipo'));
    }
}
