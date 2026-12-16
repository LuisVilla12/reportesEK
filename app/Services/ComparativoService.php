<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ComparativoService
{


    public function generarDirectos(int $mesCorte): void
    {
        if ($mesCorte < 1 || $mesCorte > 12) {
            throw new \InvalidArgumentException('Mes inválido.');
        }

        DB::transaction(function () use ($mesCorte) {

            // 1. Obtener gastos mensuales de movimientos
            $movimientos = DB::table('movimientos')
                ->selectRaw('
                area,
                area_cuenta,
                MONTH(fecha) as mes,
                SUM(importe) as total
            ')
                ->where('tipo', 0)
                ->whereYear('fecha', 2026)
                ->groupBy('area', 'area_cuenta', DB::raw('MONTH(fecha)'))
                ->get();

            // 2. Organizar gastos por clave y mes
            $gastos = [];

            foreach ($movimientos as $movimiento) {
                $clave = trim((string) $movimiento->area) . '-' . trim((string) $movimiento->area_cuenta);
                $mes = (int) $movimiento->mes;

                $gastos[$clave][$mes] = round((float) ($movimiento->total ?? 0), 2);
            }

            // 3. Obtener todas las cuentas directas
            $directos = DB::table('directos')->get();

            foreach ($directos as $directo) {

                $claveDirecto = trim((string) $directo->clave);
                $meses = [];
                $totalAnual = 0.0;

                for ($mes = 1; $mes <= 12; $mes++) {
                    $importe = round((float) ($gastos[$claveDirecto][$mes] ?? 0.0), 2);

                    $meses['mes' . $mes] = $importe;
                    $totalAnual += $importe;
                }

                $meses['total'] = round($totalAnual, 2);

                DB::table('directos')
                    ->where('id', $directo->id)
                    ->update($meses);

                // 4. Obtener presupuesto de la cuenta
                $presupuesto = DB::table('presupuestos')
                    ->where('clave', $claveDirecto)
                    ->where('tipo', 0)
                    ->first();

                $presupuestoAnterior = 0.0;
                $presupuestoActual = 0.0;
                $gastoAnterior = 0.0;
                $gastoActual = 0.0;

                for ($mes = 1; $mes <= $mesCorte; $mes++) {
                    $colMes = 'mes' . $mes;

                    $presupuestoMes = ($presupuesto && isset($presupuesto->{$colMes}))
                        ? round((float) $presupuesto->{$colMes}, 2)
                        : 0.0;

                    $gastoMes = round((float) ($gastos[$claveDirecto][$mes] ?? 0.0), 2);

                    if ($mes < $mesCorte) {
                        $presupuestoAnterior += $presupuestoMes;
                        $gastoAnterior += $gastoMes;
                    } else {
                        $presupuestoActual = $presupuestoMes;
                        $gastoActual = $gastoMes;
                    }
                }

                $presupuestoAnterior = round($presupuestoAnterior, 2);
                $presupuestoActual = round($presupuestoActual, 2);
                $gastoAnterior = round($gastoAnterior, 2);
                $gastoActual = round($gastoActual, 2);

                // 5. Calcular acumulados y diferencias
                $presupuestoAcumulado = round($presupuestoAnterior + $presupuestoActual, 2);
                $gastoAcumulado = round($gastoAnterior + $gastoActual, 2);

                $diferenciaAnterior = round($presupuestoAnterior - $gastoAnterior, 2);
                $diferenciaActual = round($presupuestoActual - $gastoActual, 2);
                $diferenciaAcumulado = round($presupuestoAcumulado - $gastoAcumulado, 2);

                // 6. Calcular porcentajes (redondeados a 2 decimales para decimal(15, 2))
                $porcentajeAnterior = $presupuestoAnterior != 0.0
                    ? round(($diferenciaAnterior / $presupuestoAnterior) * 100, 2)
                    : 0.0;

                $porcentajeActual = $presupuestoActual != 0.0
                    ? round(($diferenciaActual / $presupuestoActual) * 100, 2)
                    : 0.0;

                $porcentajeAcumulado = $presupuestoAcumulado != 0.0
                    ? round(($diferenciaAcumulado / $presupuestoAcumulado) * 100, 2)
                    : 0.0;

                $totalRestante = ($presupuesto && isset($presupuesto->total))
                    ? round((float) $presupuesto->total, 2)
                    : 0.0;

                // 7. Datos que se actualizarán
                $datos = [
                    'n1' => (int) ($directo->n1 ?? 0),
                    'n2' => (int) ($directo->n2 ?? 0),
                    'clave' => $claveDirecto,
                    'descripcion' => (string) ($directo->descripcion ?? ''),

                    'PRESUPUESTO_ANTERIOR' => $presupuestoAnterior,
                    'GASTO_ANTERIOR' => $gastoAnterior,
                    'DIFERENCIA_ANTERIOR' => $diferenciaAnterior,
                    'PORCENTAJE_ANTERIOR' => $porcentajeAnterior,

                    'PRESUPUESTO_ACTUAL' => $presupuestoActual,
                    'GASTO_ACTUAL' => $gastoActual,
                    'DIFERENCIA_ACTUAL' => $diferenciaActual,
                    'PORCENTAJE_ACTUAL' => $porcentajeActual,

                    'PRESUPUESTO_ACOMULADO' => $presupuestoAcumulado,
                    'GASTO_ACOMULADO' => $gastoAcumulado,
                    'DIFERENCIA_ACOMULADO' => $diferenciaAcumulado,
                    'PORCENTAJE_ACOMULADO' => $porcentajeAcumulado,

                    'PRESUPUESTO_RESTANTE' => $diferenciaAcumulado,
                    'TOTAL_RESTANTE' => $totalRestante,
                    'tipo' => 0,
                ];

                // 8. Insertar o actualizar sin modificar configuraciones
                $comparativo = DB::table('comparativos')
                    ->where('clave', $claveDirecto)
                    ->where('tipo', 0)
                    ->first();

                if ($comparativo) {
                    DB::table('comparativos')
                        ->where('id', $comparativo->id)
                        ->update($datos);
                } else {
                    $datos['grupo'] = 0;
                    $datos['orden'] = 0;
                    $datos['gasto_fijo_var'] = 0;

                    DB::table('comparativos')->insert($datos);
                }
            }
        });
    }
    public function generarIndirectos(int $mesCorte): void
    {
        if ($mesCorte < 1 || $mesCorte > 12) {
            throw new \InvalidArgumentException('Mes inválido.');
        }

        DB::transaction(function () use ($mesCorte) {

            // 1. Obtener gastos mensuales de movimientos
            $movimientos = DB::table('movimientos')
                ->selectRaw('
                area,
                area_cuenta,
                MONTH(fecha) as mes,
                SUM(importe) as total
            ')
                ->where('tipo', 1)
                ->whereYear('fecha', 2026)
                ->groupBy('area', 'area_cuenta', DB::raw('MONTH(fecha)'))
                ->get();

            // 2. Organizar gastos por clave y mes
            $gastos = [];

            foreach ($movimientos as $movimiento) {
                $clave = trim((string) $movimiento->area) . '-' . trim((string) $movimiento->area_cuenta);
                $mes = (int) $movimiento->mes;

                $gastos[$clave][$mes] = round((float) ($movimiento->total ?? 0), 2);
            }

            // 3. Obtener todas las cuentas indirectas
            $directos = DB::table('indirectos')->get();

            foreach ($directos as $directo) {

                $claveDirecto = trim((string) $directo->clave);
                $meses = [];
                $totalAnual = 0.0;

                for ($mes = 1; $mes <= 12; $mes++) {
                    $importe = round((float) ($gastos[$claveDirecto][$mes] ?? 0.0), 2);

                    $meses['mes' . $mes] = $importe;
                    $totalAnual += $importe;
                }

                $meses['total'] = round($totalAnual, 2);

                DB::table('indirectos')
                    ->where('id', $directo->id)
                    ->update($meses);

                // 4. Obtener presupuesto de la cuenta
                $presupuesto = DB::table('presupuestos')
                    ->where('clave', $claveDirecto)
                    ->where('tipo', 1)
                    ->first();

                $presupuestoAnterior = 0.0;
                $presupuestoActual = 0.0;
                $gastoAnterior = 0.0;
                $gastoActual = 0.0;

                for ($mes = 1; $mes <= $mesCorte; $mes++) {
                    $colMes = 'mes' . $mes;

                    $presupuestoMes = ($presupuesto && isset($presupuesto->{$colMes}))
                        ? round((float) $presupuesto->{$colMes}, 2)
                        : 0.0;

                    $gastoMes = round((float) ($gastos[$claveDirecto][$mes] ?? 0.0), 2);

                    if ($mes < $mesCorte) {
                        $presupuestoAnterior += $presupuestoMes;
                        $gastoAnterior += $gastoMes;
                    } else {
                        $presupuestoActual = $presupuestoMes;
                        $gastoActual = $gastoMes;
                    }
                }

                $presupuestoAnterior = round($presupuestoAnterior, 2);
                $presupuestoActual = round($presupuestoActual, 2);
                $gastoAnterior = round($gastoAnterior, 2);
                $gastoActual = round($gastoActual, 2);

                // 5. Calcular acumulados y diferencias
                $presupuestoAcumulado = round($presupuestoAnterior + $presupuestoActual, 2);
                $gastoAcumulado = round($gastoAnterior + $gastoActual, 2);

                $diferenciaAnterior = round($presupuestoAnterior - $gastoAnterior, 2);
                $diferenciaActual = round($presupuestoActual - $gastoActual, 2);
                $diferenciaAcumulado = round($presupuestoAcumulado - $gastoAcumulado, 2);

                // 6. Calcular porcentajes (redondeados a 2 decimales para decimal(15, 2))
                $porcentajeAnterior = $presupuestoAnterior != 0.0
                    ? round(($diferenciaAnterior / $presupuestoAnterior) * 100, 2)
                    : 0.0;

                $porcentajeActual = $presupuestoActual != 0.0
                    ? round(($diferenciaActual / $presupuestoActual) * 100, 2)
                    : 0.0;

                $porcentajeAcumulado = $presupuestoAcumulado != 0.0
                    ? round(($diferenciaAcumulado / $presupuestoAcumulado) * 100, 2)
                    : 0.0;

                $totalRestante = ($presupuesto && isset($presupuesto->total))
                    ? round((float) $presupuesto->total, 2)
                    : 0.0;

                // 7. Datos que se actualizarán
                $datos = [
                    'n1' => (int) ($directo->n1 ?? 0),
                    'n2' => (int) ($directo->n2 ?? 0),
                    'clave' => $claveDirecto,
                    'descripcion' => (string) ($directo->descripcion ?? ''),

                    'PRESUPUESTO_ANTERIOR' => $presupuestoAnterior,
                    'GASTO_ANTERIOR' => $gastoAnterior,
                    'DIFERENCIA_ANTERIOR' => $diferenciaAnterior,
                    'PORCENTAJE_ANTERIOR' => $porcentajeAnterior,

                    'PRESUPUESTO_ACTUAL' => $presupuestoActual,
                    'GASTO_ACTUAL' => $gastoActual,
                    'DIFERENCIA_ACTUAL' => $diferenciaActual,
                    'PORCENTAJE_ACTUAL' => $porcentajeActual,

                    'PRESUPUESTO_ACOMULADO' => $presupuestoAcumulado,
                    'GASTO_ACOMULADO' => $gastoAcumulado,
                    'DIFERENCIA_ACOMULADO' => $diferenciaAcumulado,
                    'PORCENTAJE_ACOMULADO' => $porcentajeAcumulado,

                    'PRESUPUESTO_RESTANTE' => $diferenciaAcumulado,
                    'TOTAL_RESTANTE' => $totalRestante,
                    'tipo' => 1,
                ];

                // 8. Insertar o actualizar sin modificar configuraciones
                $comparativo = DB::table('comparativos')
                    ->where('clave', $claveDirecto)
                    ->where('tipo', 1)
                    ->first();

                if ($comparativo) {
                    DB::table('comparativos')
                        ->where('id', $comparativo->id)
                        ->update($datos);
                } else {
                    $datos['grupo'] = 0;
                    $datos['orden'] = 0;
                    $datos['gasto_fijo_var'] = 0;

                    DB::table('comparativos')->insert($datos);
                }
            }
        });
    }
}
