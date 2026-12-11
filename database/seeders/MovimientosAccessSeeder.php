<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movimientos;
use App\Models\Directo;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MovimientosAccessSeeder extends Seeder
{
    public function run(): void
    {
        $this->importarCsv(database_path('seeders/data/DIRECTOS/A_DIRECTOS.csv'), 0);
        $this->command->info('Datos del CSV importados correctamente.');
    }


private function importarCsv(string $rutaArchivo, int $tipo): void
{
    $archivo = fopen($rutaArchivo, 'r');

    if (!$archivo) {
        throw new \RuntimeException("No se pudo abrir el archivo CSV.");
    }

    $esPrimeraFila = true;
    $lote = [];
    $acumulados = [];
    $ahora = now()->format('Y-m-d H:i:s');

    DB::transaction(function () use (
        $archivo,
        $tipo,
        &$esPrimeraFila,
        &$lote,
        &$acumulados,
        $ahora
    ) {

        while (($fila = fgetcsv($archivo, 0, ',')) !== false) {

            // Saltar encabezado
            if ($esPrimeraFila) {
                $esPrimeraFila = false;
                continue;
            }

            // Saltar filas sin fecha
            $rawFecha = trim($fila[2] ?? '', " \t\n\r\0\x0B\xEF\xBB\xBF'");

            if ($rawFecha === '') {
                continue;
            }

            $importeLimpio = (float) str_replace(',', '', $fila[9]);

            $descripcion = $fila[10] ?? '';

            if (!mb_check_encoding($descripcion, 'UTF-8')) {
                $descripcion = mb_convert_encoding($descripcion, 'UTF-8', 'Windows-1252');
            }

            $fecha = Carbon::createFromFormat('d/m/Y', $rawFecha)->format('Y-m-d');

            $mes = (int) Carbon::parse($fecha)->month;

            $area = $fila[21];
            $areaCuenta = $fila[23];

            // Preparar movimiento
            $lote[] = [
                'area'        => $area,
                'area_cuenta' => $areaCuenta,
                'clave'       => $area . '-' . $areaCuenta,
                'numero'      => random_int(100000, 999999),
                'fecha'       => $fecha,
                'importe'     => $importeLimpio,
                'referencia'  => $descripcion,
                'poliza'      => ($fila[3] ?? '') . ' ' . ($fila[4] ?? ''),
                'tipo'        => $tipo,
                'created_at'  => $ahora,
                'updated_at'  => $ahora,
            ];

            // Agrupar importes por área, cuenta y mes
            $clave = $area . '|' . $areaCuenta . '|' . $mes;

            $acumulados[$clave] ??= [
                'area'        => $area,
                'area_cuenta' => $areaCuenta,
                'mes'         => $mes,
                'importe'     => 0,
            ];

            $acumulados[$clave]['importe'] += $importeLimpio;

            if (count($lote) === 150) {
                Movimientos::insert($lote);
                $lote = [];
            }
        }

        // Insertar registros restantes
        if (!empty($lote)) {
            Movimientos::insert($lote);
        }

        // Actualizar catálogo Directo
        foreach ($acumulados as $registro) {
            $columnaMes = 'mes' . $registro['mes'];
            Directo::where('n1', $registro['area'])
                ->where('n2', $registro['area_cuenta'])
                ->increment(
                    $columnaMes,
                    $registro['importe']
                );
            }
    });
    fclose($archivo);
}

}
