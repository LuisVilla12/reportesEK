<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromQuery;
use Illuminate\Database\Query\Builder;

class PresupuestoIndirectoExport implements  FromQuery, WithHeadings, WithColumnWidths, ShouldQueue
{
    private $mes;
    private $anio;

      protected $reporteId;


    public function __construct($mes, $anio, $reporteId)
    {
        $this->mes=$mes;
        $this->anio=$anio;
        $this->reporteId=$reporteId;
    }


    public function query(): Builder
    {
        return DB::connection('sqlsrv')
            ->table('movimientos_indirectos')
            ->where('mes','=',$this->mes);
    }

    public function headings(): array
    {
        return [
            'Año',
            'Mes',
            'Fecha',
            'TP',
            'Poliza',
            'CTA',
            'SCTA',
            'SSCTA',
            'DesCuentaPoliza',
            'Monto',
            'Concepto',
            'IniCad',
            'MidCad',
            'AreaNom',
            'CCPago',
            'RefOC',
            'AreaOC',
            'CuentaOC',
            'CCC Catalogo',
            'DesCCCatalogo',
            'Area Catalogo',
            'Desc Area',
            'Cuenta Catalogo',
            'Desc Cuenta Area',
            'CCPol',
            'DesCCPol',
];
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
            'I' => 15,
            'J' => 15,
            'K' => 15,
            'L' => 15,
            'M' => 15,
            'N' => 15,
            'O' => 15,
            'P' => 15,
            'Q' => 15,
            'R' => 15,
            'S' => 15,
            'T' => 15,
            'U' => 15,
            'V' => 15,
            'W' => 15,

            ];
    }
}
