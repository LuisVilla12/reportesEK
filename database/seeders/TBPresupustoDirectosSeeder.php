<?php

namespace Database\Seeders;

use App\Models\Presupuesto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TBPresupustoDirectosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


    public function run(): void
    {


        $rutaArchivo = database_path('seeders/data/DIRECTOS/TBPRESUPUESTOD.csv');


        if (!file_exists($rutaArchivo)) {
            $this->command->error("El archivo CSV no existe en: {$rutaArchivo}");
            return;
        }

        $archivo = fopen($rutaArchivo, 'r');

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

            Presupuesto::create([
                'n1' => $fila[0],
                'n2' => $fila[1],
                'n3' => $fila[2],
                'n4' => $fila[3],
                'clave' => $fila[0] . '-' . $fila[1],
                'descripcion' => $descripcion,
                'mes1'        => $this->limpiarMonto($fila[6] ?? 0),
                'mes2'        => $this->limpiarMonto($fila[7] ?? 0),
                'mes3'        => $this->limpiarMonto($fila[8] ?? 0),
                'mes4'        => $this->limpiarMonto($fila[9] ?? 0),
                'mes5'        => $this->limpiarMonto($fila[10] ?? 0),
                'mes6'        => $this->limpiarMonto($fila[11] ?? 0),
                'mes7'        => $this->limpiarMonto($fila[12] ?? 0),
                'mes8'        => $this->limpiarMonto($fila[13] ?? 0),
                'mes9'        => $this->limpiarMonto($fila[14] ?? 0),
                'mes10'       => $this->limpiarMonto($fila[15] ?? 0),
                'mes11'       => $this->limpiarMonto($fila[16] ?? 0),
                'mes12'       => $this->limpiarMonto($fila[17] ?? 0),
                'total'       => $this->limpiarMonto($fila[18] ?? 0),
                'tipo'=>0,
            ]);


        }

        fclose($archivo);

        $this->command->info('Datos del CSV importados correctamente.');
    }

    private function limpiarMonto($valor): float
    {
        if (is_null($valor) || $valor === '') {
            return 0.0;
        }

        // Elimina '$', comas de miles, comillas y espacios
        $limpio = str_replace(['$', ',', '"', ' '], '', (string) $valor);

        // Si viene como "-" o texto no numérico, devuelve 0
        return is_numeric($limpio) ? (float) $limpio : 0.0;
    }
}
