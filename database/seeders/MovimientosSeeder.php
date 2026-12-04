<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MovimientosSeeder extends Seeder
{
    public function run(): void
    {
        $this->importarCsv(database_path('seeders/data/a_movimientos_directos.csv'), 0);
        $this->importarCsv(database_path('seeders/data/a_movimientos_indirectos.csv'), 1);

        $this->command->info('Datos del CSV importados correctamente.');
    }

    private function importarCsv(string $rutaArchivo, int $tipo): void
    {
        $archivo = fopen($rutaArchivo, 'r');
        $esPrimeraFila = true;
        $lote = [];
        $ahora = now()->format('Y-m-d H:i:s');

        while (($fila = fgetcsv($archivo, 0, ',')) !== false) {
            // 1. Saltar encabezado (reiniciado en cada llamada)
            if ($esPrimeraFila) {
                $esPrimeraFila = false;
                continue;
            }

            // 2. Saltar filas vacías al final del archivo o sin fecha
            $rawFecha = trim($fila[2] ?? '', " \t\n\r\0\x0B\xEF\xBB\xBF'");
            if ($rawFecha === '') {
                continue;
            }

            $importeLimpio = (float) str_replace(',', '', $fila[21] ?? '0');

            $descripcion = $fila[10] ?? '';
            if (!mb_check_encoding($descripcion, 'UTF-8')) {
                $descripcion = mb_convert_encoding($descripcion, 'UTF-8', 'Windows-1252');
            }

            $fecha = Carbon::createFromFormat('d/m/Y', $rawFecha)->format('Y-m-d');

            $lote[] = [
                'area'        => $fila[21],
                'area_cuenta' => $fila[23],
                'clave'       => $fila[21] . '-' . $fila[23],
                'numero'      => random_int(100000, 999999),
                'fecha'       => $fecha,
                'importe'     => $importeLimpio,
                'referencia'  => $descripcion,
                'poliza'      => ($fila[3] ?? '') . ' ' . ($fila[4] ?? ''),
                'tipo'        => $tipo,
                'created_at'  => $ahora,
                'updated_at'  => $ahora,
            ];

            // Insertar cada 150 filas (150 x 11 cols = 1,650 parámetros < límite 2,100 de SQL Server)
            if (count($lote) === 150) {
                DB::table('movimientos')->insert($lote);
                $lote = [];
            }
        }

        // Insertar el resto que quedó en el último bloque
        if (!empty($lote)) {
            DB::table('movimientos')->insert($lote);
        }

        fclose($archivo);
    }
}
