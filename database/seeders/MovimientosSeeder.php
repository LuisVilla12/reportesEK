<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Gasto;

class MovimientosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gastos_directos_file = database_path('seeders/data/gastos_directos.csv');
        $gastos_indirectos_file = database_path('seeders/data/gastos_indirectos.csv');

        // Verifica que el archivo exista
        if (!file_exists($gastos_directos_file) and !file_exists($gastos_indirectos_file)) {
            $this->command->error("El archivo CSV no existe en: {$gastos_directos_file}");
            return;
        }

        // Abre el archivo en modo lectura
        $archivo_directos = fopen($gastos_directos_file, 'r');
        $archivo_indirectos = fopen($gastos_indirectos_file, 'r');

        // Omite la primera fila si contiene los encabezados
        $esPrimeraFila = true;
        while (($fila = fgetcsv($archivo_directos, 1000, ',')) !== false) {
            if ($esPrimeraFila) {
                $esPrimeraFila = false;
                continue;
            }

            // Crea o actualiza el registro en la base de datos
            Gasto::Create(
                [
                    'direccion'     => $fila[0],
                    'cc'      => $fila[1] ,
                    'p1'      => $fila[2] ,
                    'p2'      => $fila[3] ,
                    'clave'      => $fila[4] ,
                    'numero'      => $fila[5] ,
                    'fecha'      => $fila[6] ,
                    'importe'      => $fila[7] ,
                    'referencia'      => $fila[8] ,
                    'poliza'      => $fila[9] ,
                    'tipo'      => 'D'
                ]
            );
        }
        fclose($archivo_directos);
        $esPrimeraFila = true;
        while (($fila = fgetcsv($archivo_indirectos, 1000, ',')) !== false) {
            if ($esPrimeraFila) {
                $esPrimeraFila = false;
                continue;
            }

            // Crea o actualiza el registro en la base de datos
            Gasto::Create(
                [
                    'direccion'     => $fila[0],
                    'cc'      => $fila[1] ,
                    'p1'      => $fila[2] ,
                    'p2'      => $fila[3] ,
                    'clave'      => $fila[4] ,
                    'numero'      => $fila[5] ,
                    'fecha'      => $fila[6] ,
                    'importe'      => $fila[7] ,
                    'referencia'      => $fila[8] ,
                    'poliza'      => $fila[9] ,
                    'tipo'      => 'I'
                ]
            );
        }

        fclose($archivo_indirectos);
        $this->command->info('Datos del CSV importados correctamente.');




    }
}
