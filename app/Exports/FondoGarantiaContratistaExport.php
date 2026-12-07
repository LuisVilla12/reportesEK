<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromQuery;
use Illuminate\Database\Query\Builder;

class FondoGarantiaContratistaExport implements FromQuery,WithHeadings, WithColumnWidths,ShouldQueue
{
     private $proveedor;
    private $cc;
    private $reporteId;

    public function __construct($proveedor, $cc, $reporteId)
    {
        $this->proveedor=$proveedor;
        $this->cc=$cc;
        $this->reporteId=$reporteId;
    }
    public function query(): Builder
    {
        return DB::connection('sqlsrv')
            ->table('fondo_garantia')
            //15767, 156
            ->where('numpro', '=',$this->proveedor)
            ->where('cc', '=',$this->cc);
    }
 public function headings(): array
    {
        return [
            'Num Proveedor',
            'Factura',
            'Fecha',
            'TM',
            'CC',
            'Referencia',
            'Monto',
            'Total',
            'Concepto',
            'CONSOC',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20, // Num Proveedor
            'B' => 30, // Factura
            'C' => 10, // Fecha
            'D' => 10, // TM
            'E' => 30, // CC
            'F' => 10, // Referencia
            'G' => 10, // Monto
            'H' => 20, // Total
            'I' => 20, // Concepto
            'J' => 20, // CONSOC
        ];
    }
}
