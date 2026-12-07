<?php

namespace App\Exports;

// use Illuminate\Support\Collection;
// use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromQuery;
use Illuminate\Database\Query\Builder;


class DiferenciaSaldosClientesExport implements FromQuery,WithHeadings, WithColumnWidths,ShouldQueue{
  protected $reporteId;

  public function __construct($reporteId)
    {
        $this->reporteId = $reporteId;
    }
    public function query(): Builder
{
    return DB::connection('sqlsrv')
        ->table('diferencia_saldos_clientes');
}
    public function headings(): array
    {
        return [
            'Numero Cliente',
            'Apellido Paterno',
            'Apellido Materno',
            'Nombre',
            'CC',
            'TP',
            'Año',
            'Mes',
            'Saldo del mes',
            'Saldo de escrituración',
            'Diferencia',
            'fecha',
        ];
    }
    public function columnWidths(): array
{
    return [
        'A' => 15, // Cliente
        'B' => 20, // Apellido Paterno
        'C' => 20, // Apellido Materno
        'D' => 20, // Nombre
        'E' => 12, // CC
        'F' => 12, // TP
        'G' => 10, // Año
        'H' => 10, // Mes
        'I' => 20, // Saldo del mes
        'J' => 25, // Saldo de escrituración
        'K' => 18, // Diferencia
        'L' => 18, // Fecha
    ];
}
//  public function failed(Throwable $exception): void
//     {
//         DB::table('exportaciones')
//             ->where('id', $this->exportacionId)
//             ->update([
//                 'estado' => 'error',
//                 'updated_at' => now()
//             ]);

//         logger()->error('Error al generar Excel: ' . $exception->getMessage());
//     }

}
