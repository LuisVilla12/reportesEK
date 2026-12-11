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
        Schema::create('gastos', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->integer('area');
            $table->integer('area_cuenta');
            $table->string('clave');
            $table->integer('numero')->nullable();
            $table->date('fecha');
            $table->decimal('importe', 15, 2);
            $table->longText('referencia');
            $table->string('poliza')->nullable();
            $table->string('tipo_movimiento');
            $table->boolean('presupuesto');
            $table->decimal('saldo_inicial', 15, 2)->nullable();
            $table->decimal('saldo_final', 15, 2)->nullable();
            $table->integer('cc');
            $table->integer('clasificacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gastos');
    }
};
