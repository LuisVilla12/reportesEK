<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('comparativos', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->integer('n1');
            $table->integer('n2');
            $table->string('clave');
            $table->longText('descripcion')->charset('utf8mb4');
            // ANTERIOR
            $table->decimal('PRESUPUESTO_ANTERIOR', 15, 2);
            $table->decimal('GASTO_ANTERIOR', 15, 2);
            $table->decimal('DIFERENCIA_ANTERIOR', 15, 2);
            $table->decimal('PORCENTAJE_ANTERIOR', 15, 2);
            // ACTUAL
            $table->decimal('PRESUPUESTO_ACTUAL', 15, 2);
            $table->decimal('GASTO_ACTUAL', 15, 2);
            $table->decimal('DIFERENCIA_ACTUAL', 15, 2);
            $table->decimal('PORCENTAJE_ACTUAL', 15, 2);
            // ACOMULADO
            $table->decimal('PRESUPUESTO_ACOMULADO', 15, 2);
            $table->decimal('GASTO_ACOMULADO', 15, 2);
            $table->decimal('DIFERENCIA_ACOMULADO', 15, 2);
            $table->decimal('PORCENTAJE_ACOMULADO', 15, 2);
            //RESTANTE
            $table->decimal('PRESUPUESTO_RESTANTE', 15, 2);
            $table->decimal('TOTAL_RESTANTE', 15, 2);
            //
            $table->integer('grupo');
            $table->integer('orden');
            $table->integer('gasto_fijo_var');

            $table->integer('tipo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comparativos');
    }
};
