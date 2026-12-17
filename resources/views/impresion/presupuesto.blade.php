```html
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <style>
        @page {
            margin: 20px 25px;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 9px;
            color: #000;
        }

        .encabezado {
            width: 100%;
            margin-bottom: 5px;
        }

        .logo {
            width: 130px;
            height: 85px;
        }

        .empresa {
            text-align: center;
            font-size: 19px;
            font-weight: bold;
        }

        .titulo {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 5px;
            color: #777;
            border: 2px solid #000;
            padding: 4px;
            box-shadow: 4px 4px 0 #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .tabla-principal th {
            font-size: 9px;
            padding: 5px 2px;
            border-bottom: 2px solid #000;
            text-align: center;
        }

        .tabla-principal td {
            padding: 6px 2px;
            white-space: nowrap;
        }

        .clave {
            width: 35px;
            text-align: left;
        }

        .descripcion {
            width: 200px;
            text-align: left;
        }

        .importe {
            text-align: right;
            width: 65px;
        }

        .total {
            font-weight: bold;
            text-align: right;
            width: 70px;
        }

        .partida {
            font-weight: bold;
        }

    </style>
</head>

<body>

    <table class="encabezado">
        <tr>
            <td width="150">
                @if(isset($logo))
                    <img src="{{ $logo }}" class="logo">
                @endif
            </td>

            <td>
                <div class="empresa">
                    DESARROLLADORA CARPIN SA DE CV
                </div>

                <div class="titulo">
                    PRESUPUESTO DE GASTOS PARA EL EJERCICIO 2026
                </div>
            </td>
        </tr>
    </table>

    <table class="tabla-principal">

        <thead>
            <tr>
                <th class="clave">CLAVE</th>
                <th class="descripcion">DESCRIPCION</th>

                <th>ENERO</th>
                <th>FEBRERO</th>
                <th>MARZO</th>
                <th>ABRIL</th>
                <th>MAYO</th>
                <th>JUNIO</th>
                <th>JULIO</th>
                <th>AGOSTO</th>
                <th>SEPTIEMBRE</th>
                <th>OCTUBRE</th>
                <th>NOVIEMBRE</th>
                <th>DICIEMBRE</th>

                <th class="total">TOTAL</th>
            </tr>
        </thead>

        <tbody>

            @foreach($partidas as $partida)

                <tr class="{{ $partida->n2 == 0 ? 'partida' : '' }}">

                    <td class="clave">
                        {{ $partida->n1 }}-{{ $partida->n2 }}
                    </td>

                    <td class="descripcion">
                        {{ $partida->descripcion }}
                    </td>

                    <td class="importe">${{ number_format($partida->mes1 ?? 0, 2) }}</td>
                    <td class="importe">${{ number_format($partida->mes2 ?? 0, 2) }}</td>
                    <td class="importe">${{ number_format($partida->mes3 ?? 0, 2) }}</td>
                    <td class="importe">${{ number_format($partida->mes4 ?? 0, 2) }}</td>
                    <td class="importe">${{ number_format($partida->mes5 ?? 0, 2) }}</td>
                    <td class="importe">${{ number_format($partida->mes6 ?? 0, 2) }}</td>
                    <td class="importe">${{ number_format($partida->mes7 ?? 0, 2) }}</td>
                    <td class="importe">${{ number_format($partida->mes8 ?? 0, 2) }}</td>
                    <td class="importe">${{ number_format($partida->mes9 ?? 0, 2) }}</td>
                    <td class="importe">${{ number_format($partida->mes10 ?? 0, 2) }}</td>
                    <td class="importe">${{ number_format($partida->mes11 ?? 0, 2) }}</td>
                    <td class="importe">${{ number_format($partida->mes12 ?? 0, 2) }}</td>

                    <td class="total">
                        ${{ number_format(
                            ($partida->mes1 ?? 0) +
                            ($partida->mes2 ?? 0) +
                            ($partida->mes3 ?? 0) +
                            ($partida->mes4 ?? 0) +
                            ($partida->mes5 ?? 0) +
                            ($partida->mes6 ?? 0) +
                            ($partida->mes7 ?? 0) +
                            ($partida->mes8 ?? 0) +
                            ($partida->mes9 ?? 0) +
                            ($partida->mes10 ?? 0) +
                            ($partida->mes11 ?? 0) +
                            ($partida->mes12 ?? 0), 2)
                        }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</body>
</html>
