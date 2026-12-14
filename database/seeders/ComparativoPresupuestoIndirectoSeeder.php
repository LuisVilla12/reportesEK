<?php

namespace Database\Seeders;

use App\Models\Comparativo;
use Illuminate\Database\Seeder;

class ComparativoPresupuestoIndirectoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


    public function run(): void
    {


        $rutaArchivo = database_path('seeders/data/INDIRECTOS/TBCOMPARAJUNTAI.csv');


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
            $descripcion = $fila[3];

            if (!mb_check_encoding($descripcion, 'UTF-8')) {
                $descripcion = mb_convert_encoding(
                    $descripcion,
                    'UTF-8',
                    'Windows-1252'
                );
            }

            Comparativo::create([
                'n1' => $fila[0],
                'n2' => $fila[1],
                'clave' => $fila[0] . '-' . $fila[1],
                'descripcion' => $descripcion,
                'PRESUPUESTO_ANTERIOR'        => $this->limpiarMonto($fila[4] ?? 0),
                'GASTO_ANTERIOR'        => $this->limpiarMonto($fila[5] ?? 0),
                'DIFERENCIA_ANTERIOR'        => $this->limpiarMonto($fila[6] ?? 0),
                'PORCENTAJE_ANTERIOR'        => $this->limpiarMonto($fila[7] ?? 0),
                'PRESUPUESTO_ACTUAL'        => $this->limpiarMonto($fila[8] ?? 0),
                'GASTO_ACTUAL'        => $this->limpiarMonto($fila[9] ?? 0),
                'DIFERENCIA_ACTUAL'        => $this->limpiarMonto($fila[10] ?? 0),
                'PORCENTAJE_ACTUAL'        => $this->limpiarMonto($fila[11] ?? 0),
                'PRESUPUESTO_ACOMULADO'        => $this->limpiarMonto($fila[12] ?? 0),
                'GASTO_ACOMULADO'       => $this->limpiarMonto($fila[13] ?? 0),
                'DIFERENCIA_ACOMULADO'       => $this->limpiarMonto($fila[14] ?? 0),
                'PORCENTAJE_ACOMULADO'       => $this->limpiarMonto($fila[15] ?? 0),
                'PRESUPUESTO_RESTANTE'       => $this->limpiarMonto($fila[16] ?? 0),
                'TOTAL_RESTANTE'       => $this->limpiarMonto($fila[17] ?? 0),
                'grupo'       => $this->limpiarMonto($fila[18] ?? 0),
                'orden'       => $this->limpiarMonto($fila[19] ?? 0),
                'gasto_fijo_var'       => $this->limpiarMonto($fila[20] ?? 0),
                'tipo'=>1,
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
