<?php

namespace App\Exports;


use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;


class CostoDirectoExport implements FromCollection, WithHeadings, WithColumnWidths, ShouldQueue{
    private $resultados;
    private $mes;
    private $anio;
    private $reporteId;

    public function __construct($mes, $anio, $reporteId)
    {
        $this->mes=$mes;
        $this->anio=$anio;
        $this->reporteId=$reporteId;
        $this->resultados = DB::connection('sqlsrv')->select(
            'EXEC dbo.sp_Declaracion_Costos_Indirectos @Mes = ?, @Anio = ?',
            [$mes,$anio]
        );
    }

    public function collection(): Collection
    {
        return collect($this->resultados);
    }

    public function headings(): array
    {
        if (empty($this->resultados)) {
            return [];
        }

        return array_keys((array) $this->resultados[0]);
    }
    public function columnWidths(): array
    {
        return [
            'A' => 10,
            'B' => 10,
            'C' => 15,
            'D' => 10,
            'E' => 15,
            'F' => 15,
            'G' => 15,
            'H' => 15,
            'I' => 20,
            'J' => 20,
            'K' => 20,
            'L' => 20,
            'M' => 20,
            'N' => 20,
            'O' => 20,
            'P' => 20,
            'Q' => 20,
            'R' => 20,
        ];
    }
}
