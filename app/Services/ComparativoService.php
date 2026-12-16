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
                $clave = $movimiento->area . '-' . $movimiento->area_cuenta;

                $gastos[$clave][$movimiento->mes] = (float) $movimiento->total;
            }

            // 3. Obtener todas las cuentas directas
            $directos = DB::table('directos')->get();

            foreach ($directos as $directo) {

                $meses = [];
                $totalAnual = 0;

                for ($mes = 1; $mes <= 12; $mes++) {
                    $importe = $gastos[$directo->clave][$mes] ?? 0;

                    $meses['mes' . $mes] = $importe;
                    $totalAnual += $importe;
                }

                $meses['total'] = $totalAnual;

                DB::table('directos')
                    ->where('id', $directo->id)
                    ->update($meses);

                // 4. Obtener presupuesto de la cuenta
                $presupuesto = DB::table('presupuestos')
                    ->where('clave', $directo->clave)
                    ->where('tipo', 0)
                    ->first();

                // Si no tiene presupuesto, considerar cero
                $presupuestoAnterior = 0;
                $presupuestoActual = 0;
                $gastoAnterior = 0;
                $gastoActual = 0;

                for ($mes = 1; $mes <= $mesCorte; $mes++) {

                    $presupuestoMes = $presupuesto
                        ? (float) $presupuesto->{'mes' . $mes}
                        : 0;

                    $gastoMes = $gastos[$directo->clave][$mes] ?? 0;

                    if ($mes < $mesCorte) {
                        $presupuestoAnterior += $presupuestoMes;
                        $gastoAnterior += $gastoMes;
                    } else {
                        $presupuestoActual = $presupuestoMes;
                        $gastoActual = $gastoMes;
                    }
                }

                // 5. Calcular acumulados y diferencias
                $presupuestoAcumulado = $presupuestoAnterior + $presupuestoActual;
                $gastoAcumulado = $gastoAnterior + $gastoActual;

                $diferenciaAnterior = $presupuestoAnterior - $gastoAnterior;
                $diferenciaActual = $presupuestoActual - $gastoActual;
                $diferenciaAcumulado = $presupuestoAcumulado - $gastoAcumulado;

                // 6. Calcular porcentajes
                $porcentajeAnterior = $presupuestoAnterior != 0
                    ? ($diferenciaAnterior / $presupuestoAnterior) * 100
                    : 0;

                $porcentajeActual = $presupuestoActual != 0
                    ? ($diferenciaActual / $presupuestoActual) * 100
                    : 0;

                $porcentajeAcumulado = $presupuestoAcumulado != 0
                    ? ($diferenciaAcumulado / $presupuestoAcumulado) * 100
                    : 0;

                // 7. Datos que se actualizarán
                $datos = [
                    'n1' => $directo->n1,
                    'n2' => $directo->n2,
                    'clave' => $directo->clave,
                    'descripcion' => $directo->descripcion,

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
                    'TOTAL_RESTANTE' => $presupuesto ? $presupuesto->total : 0,
                    'tipo' => 0,
                ];

                // 8. Insertar o actualizar sin modificar configuraciones
                $comparativo = DB::table('comparativos')
                    ->where('clave', $directo->clave)
                    ->where('tipo', 0)
                    ->first();

                if ($comparativo) {
                    DB::table('comparativos')
                        ->where('id', $comparativo->id)
                        ->update($datos);
                } else {
                    $datos['grupo'] = 0;
                    $datos['orden'] = 0;
                    $datos['gasto_fijo_var'] =0;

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

        // 1. Obtener gastos mensuales de movimientos indirectos
        $movimientos = DB::table('movimientos')
            ->selectRaw('
                area,
                area_cuenta,
                MONTH(fecha) as mes,
                SUM(importe) as total
            ')
            ->where('tipo', 1)
            ->whereYear('fecha', 2026)
            ->groupBy(
                'area',
                'area_cuenta',
                DB::raw('MONTH(fecha)')
            )
            ->get();

        // 2. Organizar gastos por clave y mes
        $gastos = [];

        foreach ($movimientos as $movimiento) {
            $clave = $movimiento->area . '-' . $movimiento->area_cuenta;

            $gastos[$clave][$movimiento->mes] =
                (float) $movimiento->total;
        }

        // 3. Obtener todas las cuentas indirectas
        $indirectos = DB::table('indirectos')->get();

        foreach ($indirectos as $indirecto) {

            $meses = [];
            $totalAnual = 0;

            for ($mes = 1; $mes <= 12; $mes++) {
                $importe = $gastos[$indirecto->clave][$mes] ?? 0;

                $meses['mes' . $mes] = $importe;
                $totalAnual += $importe;
            }

            $meses['total'] = $totalAnual;

            DB::table('indirectos')
                ->where('id', $indirecto->id)
                ->update($meses);

            // 4. Obtener presupuesto de la cuenta
            $presupuesto = DB::table('presupuestos')
                ->where('clave', $indirecto->clave)
                ->where('tipo', 1)
                ->first();

            $presupuestoAnterior = 0;
            $presupuestoActual = 0;
            $gastoAnterior = 0;
            $gastoActual = 0;

            for ($mes = 1; $mes <= $mesCorte; $mes++) {

                $presupuestoMes = $presupuesto
                    ? (float) $presupuesto->{'mes' . $mes}
                    : 0;

                $gastoMes = $gastos[$indirecto->clave][$mes] ?? 0;

                if ($mes < $mesCorte) {
                    $presupuestoAnterior += $presupuestoMes;
                    $gastoAnterior += $gastoMes;
                } else {
                    $presupuestoActual = $presupuestoMes;
                    $gastoActual = $gastoMes;
                }
            }

            // 5. Calcular acumulados y diferencias
            $presupuestoAcumulado =
                $presupuestoAnterior + $presupuestoActual;

            $gastoAcumulado =
                $gastoAnterior + $gastoActual;

            $diferenciaAnterior =
                $presupuestoAnterior - $gastoAnterior;

            $diferenciaActual =
                $presupuestoActual - $gastoActual;

            $diferenciaAcumulado =
                $presupuestoAcumulado - $gastoAcumulado;

            // 6. Calcular porcentajes
            $porcentajeAnterior = $presupuestoAnterior != 0
                ? ($diferenciaAnterior / $presupuestoAnterior) * 100
                : 0;

            $porcentajeActual = $presupuestoActual != 0
                ? ($diferenciaActual / $presupuestoActual) * 100
                : 0;

            $porcentajeAcumulado = $presupuestoAcumulado != 0
                ? ($diferenciaAcumulado / $presupuestoAcumulado) * 100
                : 0;

            // 7. Datos que se actualizarán
            $datos = [
                'n1' => $indirecto->n1,
                'n2' => $indirecto->n2,
                'clave' => $indirecto->clave,
                'descripcion' => $indirecto->descripcion,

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
                'TOTAL_RESTANTE' => $presupuesto
                    ? $presupuesto->total
                    : 0,

                'tipo' => 1,
            ];

            // 8. Buscar comparativo existente
            $comparativo = DB::table('comparativos')
                ->where('clave', $indirecto->clave)
                ->where('tipo', 1)
                ->first();

            // 9. Insertar o actualizar con diagnóstico
            try {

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

            } catch (\Throwable $e) {

                dd([
                    'ERROR' => $e->getMessage(),

                    'OPERACION' => $comparativo
                        ? 'UPDATE'
                        : 'INSERT',

                    'ID_COMPARATIVO' => $comparativo->id ?? null,

                    'CUENTA_INDIRECTO' => [
                        'id' => $indirecto->id,
                        'n1' => $indirecto->n1,
                        'n2' => $indirecto->n2,
                        'clave' => $indirecto->clave,
                        'descripcion' => $indirecto->descripcion,
                    ],

                    'PRESUPUESTO' => $presupuesto,

                    'DATOS_ENVIADOS' => $datos,
                ]);
            }
        }
    });
}




}
