<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromQuery;
use Illuminate\Database\Query\Builder;

class RequisicionPagosExport implements FromQuery, WithHeadings, WithColumnWidths, ShouldQueue
{
    protected $fecha;
    protected $reporteId;


    public function __construct($fecha, $reporteId)
{
    $this->fecha = $fecha;
    $this->reporteId = $reporteId;
}

    public function query(): Builder
    {
        return DB::connection('sqlsrv')
        ->table('requisicion_pagos')
        ->where('FECHA', '>=', $this->fecha);

    }


    public function headings(): array
    {
        return [
            'Fecha',
            'Contratista',
            'Tipo contrato',
            'Orden de compra',
            'Centro de costo',
            'Obra',
            'No de contratista',
            'CONVENIO',
            'IMPORTE',
            'Descuentos',
            'Autorizacion',
            'Estimacion Convenio',
            'No estimacion EK',
            'Observaciones',
            'Amortización de anticipo',
            'Estimacion ID',
            'NUM PRO',
            'ID Convenio'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12, // TIPO
            'B' => 15, // Fecha
            'C' => 15, // Banco
            'D' => 30, // Descripcion
            'E' => 12, // CTBanco
            'F' => 12, // Clabe
            'G' => 15, // SubCuenta
            'H' => 20, // Num Proveedor
            'I' => 30, // Nombre Proveedor
            'J' => 30, // Concepto
            'K' => 15, // Grupo
            'L' => 15, // Monto Plan
            'M' => 15, // Comparativo
            'N' => 15, // Ctro Cto
            'O' => 15, // Sucursal
            'P' => 15, // TM bancario
            'Q' => 15, // Factura
            'R' => 15, // Cuentas
        ];
    }

}

