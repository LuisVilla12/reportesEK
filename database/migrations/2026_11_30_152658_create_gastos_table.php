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
            $table->integer('direccion');
            $table->integer('cc');
            $table->integer('p1');
            $table->integer('p2');
            $table->string('clave');
            $table->integer('numero');
            $table->decimal('importe', 15, 2);
            $table->date('fecha');
            $table->longText('referencia');
            $table->string('poliza')->nullable();
            $table->string('tipo');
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
