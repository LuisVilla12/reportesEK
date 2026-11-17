<?php

namespace App\Http\Controllers;

use App\Exports\AnticipoProveedoresExport;
use App\Http\Controllers\Controller;
// Importar excel
use Maatwebsite\Excel\Facades\Excel;
// Importar el Exportador
use App\Exports\DiferenciaSaldosClientesExport;

class AppController extends Controller
{
    //
    public function index()
    {
        return view('reportes');
    }

    public function diferenciaSaldosClientes()
    {
        return Excel::download(
            new DiferenciaSaldosClientesExport,
            'diferencia_saldos_clientes.xlsx'
        );
    }

    public function anticipoProveedores()
    {
        return Excel::download(
            new AnticipoProveedoresExport,
            'anticipo_proveedores.xlsx'
        );
    }
}
