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
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->integer('area');
            $table->integer('area_cuenta');
            $table->string('clave', 255);
            $table->integer('numero');
            $table->date('fecha');
            $table->decimal('importe', 15, 2);
            $table->longText('referencia');
            $table->string('poliza')->nullable();
            $table->integer('tipo');
            $table->foreignId('gasto_id')->nullable()->constrained('gastos')->nullOnDelete();
            // $table->unique('gasto_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};
