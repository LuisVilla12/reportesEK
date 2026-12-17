<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 12px;
            color: #000;
        }

        .encabezado {
            text-align: center;
            margin-bottom: 12px;
        }

        .empresa {
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .titulo {
            font-size: 17px;
            font-weight: bold;
        }

        .linea {
            border-top: 2px solid #000;
            margin-top: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            display: table-header-group;
        }

        th {
            border-bottom: 1px solid #000;
            padding: 3px;
            font-weight: bold;
            text-align: center;
        }

        td {
            padding: 2px 4px;
            vertical-align: top;
        }

        .clave {
            width: 15%;
            text-align: center;
        }

        .fecha {
            width: 15%;
            text-align: center;
        }

        .importe {
            width: 15%;
            text-align: center;
        }

        .poliza {
            width: 15%;
            text-align: center;
        }

        .referencia {
            width: 40%;
            text-align: left;
        }

        .nueva-hoja {
            page-break-before: always;
        }

        .total-area {
            font-weight: bold;
            background-color: #f0f0f0;
            border-top: 2px solid #000;
        }

        .total-area td {
            padding: 6px;
        }
    </style>
</head>

<body>

    @foreach ($partidas->groupBy('area') as $n1 => $grupo)
        @if (!$loop->first)
            <div class="nueva-hoja"></div>
        @endif

        <div class="encabezado">
            <div class="empresa">
                DESARROLLADORA CARPIN S.A. DE C.V.
            </div>

            <div class="titulo">
                REPORTE DEL MOVIMIENTOS
            </div>
        </div>
        <div class="linea"></div>
        <table>
            <thead>
                <tr>
                    <th class="clave">CLAVE</th>
                    <th class="fecha">FECHA</th>
                    <th class="importe">IMPORTE</th>
                    <th class="poliza">POLIZA</th>
                    <th class="referencia">REFERENCIA</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grupo as $partida)
                    <tr>
                        <td class="clave">
                            {{ $partida->area }} -{{ $partida->area_cuenta }}
                        </td>
                        <td class="fecha">
                            {{ $partida->fecha ?? '' }}
                        </td>

                        <td class="importe">
                            {{ '$' . number_format($partida->importe, 2) }}
                        </td>
                        <td class="poliza">
                            {{ $partida->poliza }}
                        </td>
                        <td class="referencia">
                            {{ $partida->referencia }}
                        </td>

                    </tr>
                @endforeach
                <tr class="total-area">
                    <td colspan="2" style="text-align: right;">
                        SUBTOTAL POR AREA = {{ $n1 }}
                    </td>
                    <td class="importe">
                        {{ '$' . number_format($grupo->sum('importe'), 2) }}
                    </td>
                    <td colspan="2"></td>
                </tr>
            </tbody>

        </table>
    @endforeach

</body>

</html>
