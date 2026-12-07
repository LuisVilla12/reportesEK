<?php

namespace App\Exports;


use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromQuery;
use Illuminate\Database\Query\Builder;


class ValorProyectoExport implements FromQuery,WithHeadings, WithColumnWidths,ShouldQueue
{
    private $id;
      protected $reporteId;

     public function __construct($id, $reporteId)
    {
    $this->id=$id;
    $this->reporteId = $reporteId;

    }

    public function query(): Builder
    {
        return DB::connection('sqlsrv')
            ->table('valor_proyecto')
            ->where('Frac', '=',$this->id)
            ->orderBy('Frac', 'asc')
            ->orderBy('Mza', 'asc')
            ->orderBy('Lote', 'asc')
            ->orderBy('Num', 'asc');
    }
 public function headings(): array
    {
        return [
            'ID Fraccionamiento',
            'Nombre Fraccionamiento',
            'MZA',
            'LOTE',
            'Dirección',
            'Número',
            'Tipo ',
            'Nom Tipo ',
            'Valor base',
            'Valor total',
            'Etapa',
            'Tipo cliente',
            'Escritura',
            'Libres',
            'Vendidos',
            'Cobradas',
            'Cantidad Mts',
            'Valor excedente'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20, // ID Fraccionamiento
            'B' => 30, // Nombre Fraccionamiento
            'C' => 10, // MZA
            'D' => 10, // LOTE
            'E' => 30, // Dirección
            'F' => 10, // Número
            'G' => 10, // Tipo
            'H' => 20, // Nom Tipo
            'I' => 15, // Valor base
            'J' => 15, // Valor total
            'K' => 15, // Etapa
            'L' => 15, // Tipo cliente
            'M' => 15, // Escritura
            'N' => 15, // Libres
            'O' => 15, // Vendidos
            'P' => 15, // Cobradas
            'Q' => 15, // Cantidad Mts
            'R' => 15, // Valor excedente
        ];
    }
}
