<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Movimientos;
use Carbon\Carbon;


class MovimientosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $movimientos_directos = database_path('seeders/data/a_movimientos_directos.csv');
        $movimientos_indirectos = database_path('seeders/data/a_movimientos_indirectos.csv');

        // Abre el archivo en modo lectura
        $archivo_directos = fopen($movimientos_directos, 'r');

        // Omite la primera fila si contiene los encabezados
        $esPrimeraFila = true;

        // IMPORTAR MOVIMIENTOS DIRECTOS
        while (($fila = fgetcsv($archivo_directos, 1000, ',')) !== false) {
            if ($esPrimeraFila) {
                $esPrimeraFila = false;
                continue;
            }
            // Quitar la coma del importe y convertirlo a float
            $importeLimpio = (float) str_replace(',', '', $fila[21]);

            // Convertir descripción a UTF-8 si es necesario
            $descripcion = $fila[10];
            $fecha = Carbon::createFromFormat('d/m/Y', $fila[2])->format('Y-m-d');


            if (!mb_check_encoding($descripcion, 'UTF-8')) {
                $descripcion = mb_convert_encoding(
                    $descripcion,
                    'UTF-8',
                    'Windows-1252'
                );
            }

            // Crea o actualiza el registro en la base de datos
            Movimientos::Create(
                [
                    'area'     => $fila[21], //EXCEL
                    'area_cuenta'      => $fila[23], //EXCEL
                    'clave'      => $fila[21] . '-' . $fila[23],
                    'numero'      => random_int(100000, 999999), // Genera un número aleatorio para el campo 'numero'
                    'fecha'      => $fecha ,
                    'importe'      => $importeLimpio ,
                    'referencia'      => $descripcion ,
                    'poliza'      => $fila[3]." ".$fila[4],
                    'tipo'      => 0 //DIRECTO
                ]
            );
        }
        fclose($archivo_directos);
                $archivo_indirectos = fopen($movimientos_indirectos, 'r');
        // IMPORTAR MOVIMIENTOS INDIRECTOS
                while (($fila = fgetcsv($archivo_indirectos, 1000, ',')) !== false) {
            if ($esPrimeraFila) {
                $esPrimeraFila = false;
                continue;
            }
            // Quitar la coma del importe y convertirlo a float
            $importeLimpio = (float) str_replace(',', '', $fila[21]);

            // Convertir descripción a UTF-8 si es necesario
            $descripcion = $fila[10];

            if (!mb_check_encoding($descripcion, 'UTF-8')) {
                $descripcion = mb_convert_encoding(
                    $descripcion,
                    'UTF-8',
                    'Windows-1252'
                );
            }
            $fecha = Carbon::createFromFormat('d/m/Y', $fila[2])->format('Y-m-d');
            // Crea o actualiza el registro en la base de datos
            Movimientos::Create(
                [
                    'area'     => $fila[21], //EXCEL
                    'area_cuenta'      => $fila[23], //EXCEL
                    'clave'      => $fila[21] . '-' . $fila[23],
                    'numero'      => random_int(100000, 999999), // Genera un número aleatorio para el campo 'numero'
                    'fecha'      => $fecha ,
                    'importe'      => $importeLimpio ,
                    'referencia'      => $descripcion ,
                    'poliza'      => $fila[3]." ".$fila[4],
                    'tipo'      => 1 //INDIRECTO
                ]
            );
        }
        fclose($archivo_indirectos);
        // fclose($archivo_indirectos);
        $this->command->info('Datos del CSV importados correctamente.');




    }
}
