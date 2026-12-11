<?php

namespace Database\Seeders;

use App\Models\Gasto;
use App\Models\Directo;
use App\Models\Movimientos;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;



class GastosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
        $rutaArchivo = database_path('seeders/data/TBCTROLEFECTIVO.csv');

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


            DB::transaction(function () use (
                $fila,
                $fecha,
                $importe,
                $descripcion,
                $presupuesto,
                $saldoInicial,
                $saldoFinal
            ) {

                // Normalizar valor de presupuesto
                $presupuesto = match (strtoupper(trim((string) $presupuesto))) {
                    'VERDADERO', 'TRUE', '1' => 1,
                    'FALSO', 'FALSE', '0' => 0,
                    default => null,
                };
                $clasificacion=match ($fila[16]) {
                'D', 'TRUE', '0' => 0,
                'I', 'FALSE', '1' => 1,
                default => null,
                };

                // 1. Registrar gasto
                $gasto = Gasto::create([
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
                    'clasificacion' => $clasificacion,
                ]);

                // 2. Si pertenece a presupuesto, generar movimiento
                if ($presupuesto === 1) {

                    Movimientos::create([
                        'area' => $gasto->area,
                        'area_cuenta' => $gasto->area_cuenta,
                        'clave' => $gasto->clave,
                        'numero' => $gasto->numero,
                        'fecha' => $gasto->fecha,
                        'importe' => $gasto->importe *1.12,
                        'referencia' => $gasto->referencia,
                        'poliza' => $gasto->poliza,
                        'tipo' => $gasto->clasificacion,
                        'gasto_id' => $gasto->id,
                    ]);

                    // 3. Actualizar catálogo Directo
                    $mes = Carbon::parse($gasto->fecha)->month;

                    $columnaMes = 'mes' . $mes;

                    Directo::where('n1', $gasto->area)
                        ->where('n2', $gasto->area_cuenta)
                        ->increment($columnaMes, $gasto->importe);
                }
            });
        }

        fclose($archivo);

        $this->command->info('Datos del CSV importados correctamente.');
    }
}
