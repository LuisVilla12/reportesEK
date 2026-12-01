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
        Schema::create('directos', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->integer('n1');
            $table->integer('n2');
            $table->integer('n3');
            $table->integer('n4');
            $table->string('clave');
            $table->longText('descripcion');
            $table->integer('cuenta')->nullable();
            $table->boolean('auxiliar')->nullable();
            $table->decimal('importe', 15, 2);
            $table->decimal('mes1', 15, 2);
            $table->decimal('mes2', 15, 2);
            $table->decimal('mes3', 15, 2);
            $table->decimal('mes4', 15, 2);
            $table->decimal('mes5', 15, 2);
            $table->decimal('mes6', 15, 2);
            $table->decimal('mes7', 15, 2);
            $table->decimal('mes8', 15, 2);
            $table->decimal('mes9', 15, 2);
            $table->decimal('mes10', 15, 2);
            $table->decimal('mes11', 15, 2);
            $table->decimal('mes12', 15, 2);
            $table->decimal('total', 15, 2);});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('directos');
    }
};
