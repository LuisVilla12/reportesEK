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
            width: 20%;
            text-align: center;
        }

        .descripcion {
            width: 45%;
            text-align: left;
        }

        .cuenta {
            width: 20%;
            text-align: center;
        }

        .auxiliar {
            width: 15%;
            text-align: center;
        }

        .nueva-hoja {
            page-break-before: always;
        }

    </style>
</head>

<body>

    @foreach ($partidas->groupBy('n1') as $n1 => $grupo)

        @if (!$loop->first)
            <div class="nueva-hoja"></div>
        @endif

        <div class="encabezado">
            <div class="empresa">
                DESARROLLADORA CARPIN S.A. DE C.V.
            </div>

            <div class="titulo">
                REPORTE DEL CATÁLOGO DE PARTIDAS
            </div>
        </div>

        <div class="linea"></div>

        <table>

            <thead>
                <tr>
                    <th class="clave">CLAVE</th>
                    <th class="descripcion">DESCRIPCION</th>
                    <th class="cuenta">CUENTA</th>
                    <th class="auxiliar">AUXILIAR</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($grupo as $partida)

                    <tr>
                        <td class="clave">
                            {{ $partida->n1 }} {{ $partida->n2 }}
                        </td>

                        <td class="descripcion">
                            {{ $partida->descripcion }}
                        </td>

                        <td class="cuenta">
                            {{ $partida->cuenta ?? '' }}
                        </td>

                        <td class="auxiliar">
                            {{ $partida->auxiliar==1?'SI':'NO' }}
                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    @endforeach

</body>
</html>
