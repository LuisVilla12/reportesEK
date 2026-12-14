<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@carpin.mx',
            'tipo' => '9',
            'password' => bcrypt('12345678'),
        ]);

        $this->call([
            // CentrosSeeder::class,
            // CATALOGOS
            CatDirectosSeeder::class,
            CatIndirectosSeeder::class,
            //EFECTIVO
            // GastosSeeder::class,
            // TABLAS DE MOVIMIENTOS
            // TBDirectosSeeder::class,
            // TBIndirectosSeeder::class,
            //PRESUPUESTOS
            TBPresupustoDirectosSeeder::class,
            TBPresupustoIndirectosSeeder::class,
            //COMPARA JUNTAS
            // ComparativoPresupuestoDirectoSeeder::class,
            // ComparativoPresupuestoIndirectoSeeder::class,
            // MovimientosAccessSeeder::class,
        ]);
    }
}
