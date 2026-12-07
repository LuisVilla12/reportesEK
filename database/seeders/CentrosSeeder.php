<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Centro;

class CentrosSeeder extends Seeder
{
    public function run(): void
    {
        // Consultar la vista
        $datos = DB::connection('sqlsrv')
            ->table('dbo.vw_CentrosCosto')
            ->get();

        // Consultar la vista
        $datos = DB::connection('sqlsrv')
            ->table('dbo.vw_CentrosCosto')
            ->get();

        // Insertar registros en bloques de 500
        // Mapear e insertar en bloques de 500
        foreach ($datos->chunk(500) as $chunk) {

            $registros = $chunk->map(function ($item) {
                return [
                    'numero'   => $item->NumeroCC,
                    'nombre'      => $item->NombreCC,
                    'identificador' => $item->Identificador,
                ];
            })->toArray();

            Centro::insert($registros);
        }
    }
}
