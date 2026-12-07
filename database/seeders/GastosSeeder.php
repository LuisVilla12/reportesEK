<?php

namespace Database\Seeders;

use App\Models\Gasto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;


class GastosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rutaArchivo = database_path('seeders/data/efectivo.csv');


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
            $descripcion = $fila[8];

            if (!mb_check_encoding($descripcion, 'UTF-8')) {
                $descripcion = mb_convert_encoding(
                    $descripcion,
                    'UTF-8',
                    'Windows-1252'
                );
            }

            $fecha = Carbon::createFromFormat('d/m/Y', $fila[6])->format('Y-m-d');
            $importe = str_replace(['$', ','], '', $fila[7]);
            $saldoInicial = str_replace(['$', ','], '', $fila[12]);
            $saldoFinal = str_replace(['$', ','], '', $fila[13]);
            $presupuesto = strtoupper(trim($fila[11]));
            $presupuesto = match ($presupuesto) {
                'VERDADERO', 'TRUE', '1' => 1,
                'FALSO', 'FALSE', '0' => 0,
                default => null,
            };

            Gasto::create([
                'area' => $fila[0],
                'area_cuenta' => $fila[1],
                'clave' => $fila[0] . '-' . $fila[1],
                'numero' => $fila[5],
                'fecha' => $fecha,
                'importe' => $importe,
                'referencia' => $descripcion,
                'poliza' => $fila[9],
                'tipo_movimiento' => $fila[10],
                'presupuesto' => $presupuesto,
                'saldo_inicial' => $saldoInicial,
                'saldo_final' => $saldoFinal,
                'cc' => $fila[14],
                'clasificacion' => $fila[16],
            ]);
        }

        fclose($archivo);

        $this->command->info('Datos del CSV importados correctamente.');
    }
}
