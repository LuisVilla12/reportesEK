<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class DiferenciaSaldosClientesExport implements FromCollection,WithHeadings, WithColumnWidths
{
    public function collection(): Collection
    {
        return DB::table('diferencia_saldos_clientes')
        ->take(10)
        ->get();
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
}
