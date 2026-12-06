<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromQuery;
use Illuminate\Database\Query\Builder;

class AnticipoProveedoresExport implements  FromQuery,WithHeadings, WithColumnWidths,ShouldQueue
{
     protected $reporteId;

    public function __construct($reporteId)
    {
        $this->reporteId = $reporteId;
    }

    public function query(): Builder
    {
        return DB::connection('sqlsrv')
            ->table('amortizacion_anticipos_proveedores');
    }

    public function headings(): array
    {
        return [
            'CC',
            'Obra',
            'Nombre de Obra',
            'ID Amortización',
            'Numero Proveedor',
            'ID Convenio',
            'Anticipo ',
            'Suma de Anticipos',
            'Suma de Amortización asignada',
            'Suma de Devolución',
            'Descripcion',
            'Contratista',
            'Fecha inicio de contrato',
            'Fecha fin de contrato',
            '% IVA contrato',
            'Anticipo con IVA',
            'Amortización con IVA',
            'CONSOC',
            'Importe pagado',
            'Monto aditivas',
            'Monto deductivas',
            'Max estimulación',
            'Estimado',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12, // CC
            'B' => 12, // Obra
            'C' => 30, // Nombre de Obra
            'D' => 15, // ID Amortización
            'E' => 15, // Numero Proveedor
            'F' => 15, // ID Convenio
            'G' => 20, // Anticipo
            'H' => 20, // Suma de Anticipos
            'I' => 25, // Suma de Amortización asignada
            'J' => 20, // Suma de Devolución
            'K' => 30, // Descripcion
            'L' => 30, // Contratista
            'M' => 20, // Fecha inicio de contrato
            'N' => 20, // Fecha fin de contrato
            'O' => 15, // % IVA contrato
            'P' => 20, // Anticipo con IVA
            'Q' => 20, // Amortización con IVA
            'R' => 15, // CONSOC
            'S' => 20, // Importe pagado
            'T' => 20, // Monto aditivas
            'U' => 20, // Monto deductivas
            'V' => 20, // Max estimulación
            'W' => 20, // Estimado
        ];
    }
     public function registerEvents(): array
    {
        return [
            BeforeExport::class => function (BeforeExport $event) {
                Reporte::where('id', $this->reporteId)
                    ->update(['estado' => 'procesando']);
            },

            AfterExport::class => function (AfterExport $event) {
                Reporte::where('id', $this->reporteId)
                    ->update([
                        'estado' => 'completado',
                        'error' => null
                    ]);
            },
        ];
    }
}
