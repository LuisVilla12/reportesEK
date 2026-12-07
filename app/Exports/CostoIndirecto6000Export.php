<?php

namespace App\Exports;


use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;


class CostoIndirecto6000Export implements FromCollection, WithHeadings, WithColumnWidths, ShouldQueue{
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
            'EXEC dbo.sp_Declaracion_Costos_Indirectos_6000 @Mes = ?, @Anio = ?',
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
        ];
    }
}
