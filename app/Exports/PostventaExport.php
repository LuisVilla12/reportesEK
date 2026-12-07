<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromQuery;
use Illuminate\Database\Query\Builder;
class PostventaExport implements FromQuery, WithHeadings, WithColumnWidths, ShouldQueue
{
    protected $mes;
  protected $anio;
    protected $reporteId;



    public function __construct($mes, $anio, $reporteId)
{
    $this->mes = $mes;
    $this->anio = $anio;
    $this->reporteId = $reporteId;
}
 public function query(): Builder
{
    return DB::connection('sqlsrv')
        ->table('reportes_postventas')
        ->whereMonth('fecha_real', $this->mes)
        ->whereYear('fecha_real', $this->anio)
        ->orderBy('id_cve_fracc')
        ->orderBy('nom_fracc')
        ->orderBy('folio');
}

    public function headings(): array
    {
        return [
            'ID Fraccionamiento',
            'Nombre Fraccionamiento',
            'Folio',
            'Nombre Cliente',
            'Apellido Paterno',
            'Apellido Materno',
            'Telefono casa',
            'Telefono oficina',
            'Otros telefonos',
            'Satisfaccion',
            'Falla',
            'Descripcion',
            'Tipo falla',
            'Fecha',
            'Fecha revision',
            'Fecha entrego',
            'Fecha cierre',
            'Direccion',
            'Fecha entrega',
            'Días de garantía',
            'Ubicación Falla',
            'ID Num Manzana',
            'ID Num Lote',
            'ID Num Interior',
            'Num CTE',
            'ID Num ETapa',
            'Numero Exterior',
            'Fecha realizacion',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15, // ID Fraccionamiento
            'B' => 30, // Nombre Fraccionamiento
            'C' => 15, // Folio
            'D' => 30, // Nombre Cliente
            'E' => 30, // Apellido Paterno
            'F' => 30, // Apellido Materno
            'G' => 20, // Telefono casa
            'H' => 20, // Telefono oficina
            'I' => 20, // Otros telefonos
            'J' => 15, // Satisfaccion
            'K' => 30, // Falla
            'L' => 50, // Descripcion
            'M' => 20, // Tipo falla
            'N' => 15, // Fecha
            'O' => 15, // Fecha revision
            'P' => 15, // Fecha entrego
            'Q' => 15, // Fecha cierre
            'R' => 50, // Direccion
            'S' => 15, // Fecha entrega
            'T' => 20, // Días de garantía
            'U' => 30, // Ubicación Falla
            'V' => 15, // ID Num Manzana
            'W' => 15, // ID Num Lote
            'X' => 15, // ID Num Interior
            'Y' => 15, // Num CTE
            'Z' => 15, // ID Num ETapa
            'AA'=> 15,// Numero Exterior
            'AB'=> 15,// Fecha realizacion
        ];
    }
}
