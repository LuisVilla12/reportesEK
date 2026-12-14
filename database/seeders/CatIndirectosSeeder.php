<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Indirecto;

class CatIndirectosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rutaArchivo = database_path('seeders/data/INDIRECTOS/TBCATALOGOI.csv');

        // Verifica que el archivo exista
        if (!file_exists($rutaArchivo)) {
            $this->command->error("El archivo CSV no existe en: {$rutaArchivo}");
            return;
        }

        // Abre el archivo en modo lectura
        $archivo = fopen($rutaArchivo, 'r');

        // Omite la primera fila si contiene los encabezados
        $esPrimeraFila = true;



        while (($fila = fgetcsv($archivo, 1000, ',')) !== false) {
            if ($esPrimeraFila) {
                $esPrimeraFila = false;
                continue;
            }

            // Convertir descripción a UTF-8 si es necesario
            $descripcion = $fila[5];

            if (!mb_check_encoding($descripcion, 'UTF-8')) {
                $descripcion = mb_convert_encoding(
                    $descripcion,
                    'UTF-8',
                    'Windows-1252'
                );
            }

            // Crea o actualiza el registro en la base de datos
            Indirecto::Create(
                [
                    'n1' => $fila[0],
                    'n2' => $fila[1],
                    'n3' => $fila[2],
                    'n4' => $fila[3],
                    'clave' => $fila[0].'-'.$fila[1],
                    'descripcion' => $descripcion,
                    'cuenta' => $fila[6],
                    'auxiliar' => true,
                    'mes1' => $fila[8],
                    'mes2' => $fila[9],
                    'mes3' => $fila[10],
                    'mes4' => $fila[11],
                    'mes5' => $fila[12],
                    'mes6' => $fila[13],
                    'mes7' => $fila[14],
                    'mes8' => $fila[15],
                    'mes9' => $fila[16],
                    'mes10' => $fila[17],
                    'mes11' => $fila[18],
                    'mes12' => $fila[19],
                    'total' => $fila[20]
                ]
            );
        }

        fclose($archivo);
        $this->command->info('Datos del CSV importados correctamente.');
    }
}
