<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromQuery;
use Illuminate\Database\Query\Builder;

class ClientesEntregadosExport implements FromQuery,WithHeadings, WithColumnWidths,ShouldQueue
{
      protected $reporteId;

    public function __construct($reporteId)
    {
        $this->reporteId = $reporteId;
    }

    public function query(): Builder
    {
        return DB::connection('sqlsrv')
            ->table('clientes_entregados');
    }

        public function headings(): array
    {
        return [
            'Num CTE',
            'ID cve Fracc',
            'Nombre del Fraccionamiento',
            'Tipo de casa',
            'Nombre del cliente',
            'Apellido paterno',
            'Apellido materno',
            'Telefono casa',
            'Telefono oficina',
            'Telefono Fax',
            'Telefono Otros',
            'ID Num Manzana',
            'ID Num Lote',
            'ID Num Interior',
            'ID Num Exterior',
            'Fecha Registro',
            'Fecha Liberación',
            'ID Num Etapa',
            'Fecha de Entrega',
            'Fecha Cliente',
            'Fecha Escrituración',
            'Dias de Garantía'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12, // Num CTE
            'B' => 15, // ID cve Fracc
            'C' => 30, // Nombre del Fraccionamiento
            'D' => 15, // Tipo de casa
            'E' => 20, // Nombre del cliente
            'F' => 20, // Apellido paterno
            'G' => 20, // Apellido materno
            'H' => 20, // Telefono casa
            'I' => 20, // Telefono oficina
            'J' => 20, // Telefono Fax
            'K' => 20, // Telefono Otros
            'L' => 15, // ID Num Manzana
            'M' => 15, // ID Num Lote
            'N' => 15, // ID Num Interior
            'O' => 15, // ID Num Exterior
            'P' => 20, // Fecha Registro
            'Q' => 20, // Fecha Liberación
            'R' => 15, // ID Num Etapa
            'S' => 20, // Fecha de Entrega
            'T' => 20, // Fecha Cliente
            'U' => 20, // Fecha Escrituración
            'V' => 20, // Dias de Garantía
        ];
    }

}
