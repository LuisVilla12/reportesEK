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
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
             // Usuario que solicitó el reporte
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('nombre');
            $table->string('archivo')->nullable();
            // Estado del proceso
            $table->enum('estado', [
                'pendiente',
                'procesando',
                'completado',
                'error'
            ])->default('pendiente');
            $table->json('parametros')->nullable();
            $table->text('error')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reportes');
    }
};
