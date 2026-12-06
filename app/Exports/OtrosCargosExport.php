<?php

namespace App\Exports;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromQuery;
use Illuminate\Database\Query\Builder;

class OtrosCargosExport implements  FromQuery,WithHeadings, WithColumnWidths,ShouldQueue
{
  protected $reporteId;

    public function __construct($reporteId)
    {
        $this->reporteId = $reporteId;
    }
    public function query(): Builder
    {
        return DB::connection('sqlsrv')
            ->table('otros_cargos');
    }

    public function headings(): array
    {
        return [
            'Obra',
            'ID estimación',
            'Numero de Proveedor',
            'Nombre',
            'CC',
            'CONSOC',
            'ID Convenio',
            'Insumo',
            'Descripción',
            'Observaciones',
            'Precio',
            'Cantidad',
            'Fecha',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12, // Obra
            'B' => 15, // ID estimación
            'C' => 15, // Numero de Proveedor
            'D' => 30, // Nombre
            'E' => 12, // CC
            'F' => 12, // CONSOC
            'G' => 15, // ID Convenio
            'H' => 20, // Insumo
            'I' => 30, // Descripción
            'J' => 30, // Observaciones
            'K' => 15, // Precio
            'L' => 15, // Cantidad
            'M' => 15, // Fecha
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
