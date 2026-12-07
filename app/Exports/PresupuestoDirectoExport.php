<?php

namespace App\Exports;


use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromQuery;
use Illuminate\Database\Query\Builder;
class PresupuestoDirectoExport implements FromQuery, WithHeadings, WithColumnWidths, ShouldQueue {
    private $mes;
    private $anio;
      protected $reporteId;


    public function __construct($mes, $anio, $reporteId)
    {
        $this->mes=$mes;
        $this->anio=$anio;
        $this->reporteId = $reporteId;
    }

public function query(): Builder
    {
        return DB::connection('sqlsrv')
            ->table('movimientos_directos')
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
                'Relacion Poliza',
                'Monto',
                'Concepto',
                'Rel Pago Factura Pol',
                'Factura',
                'Monto Factura',
                'IVA',
                'Total',
                'Ref OC',
                'SO Orden Compra Area',
                'SO Orden Compra Det Cuenta',
                'CC1 CC',
                'CC1 Descripcion',
                'Area',
                'Descripcion area',
                'Area cuenta',
                'Descripcion area cuenta',
                'CC Pol',
                'CC Descripcion Pol'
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
                'F' => 10,
                'G' => 10,
                'H' => 10,
                'I' => 20,
                'J' => 15,
                'K' => 30,
                'L' => 20,
                'M' => 15,
                'N' => 15,
                'O' => 15,
                'P' => 15,
                'Q' => 20,
                'R' => 30,
                'S' => 30,
                'T' => 20,
                'U' => 30,
                'V' => 20,
                'W' => 30,
                'X' => 20,
                'Y' => 30
            ];
        }
    }


