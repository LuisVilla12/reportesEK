<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class TBIndirectosSeeder extends Seeder
{
 public function run(): void{
        // $this->importarCsv(database_path('seeders/data/F_gastos_directos.csv'), 0);
        $this->importarCsv(database_path('seeders/data/F_gastos_indirectos.csv'), 1);

        $this->command->info('Datos del CSV importados correctamente.');
    }

    private function importarCsv(string $rutaArchivo, int $tipo): void
    {
        $archivo = fopen($rutaArchivo, 'r');
        $esPrimeraFila = true;
        $lote = [];
        $ahora = now()->format('Y-m-d H:i:s');

        while (($fila = fgetcsv($archivo, 0, ',')) !== false) {
            if ($esPrimeraFila) {
                $esPrimeraFila = false;
                continue;
            }

            $importeLimpio = (float) str_replace(',', '', $fila[7] ?? '0');

            $descripcion = $fila[8] ?? '';
            if (!mb_check_encoding($descripcion, 'UTF-8')) {
                $descripcion = mb_convert_encoding($descripcion, 'UTF-8', 'Windows-1252');
            }
            $fecha = Carbon::createFromFormat('d/m/Y', $fila[6])
    ->format('Y-m-d');


            $lote[] = [
                'area'        => $fila[0],
                'area_cuenta' => $fila[1],
                'clave'       => $fila[4],
                'numero'      => $fila[5],
                'fecha'       => $fecha,
                'importe'     => $importeLimpio,
                'referencia'  => $descripcion,
                'poliza'      => $fila[9],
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
