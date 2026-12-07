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
        Schema::create('credito_hipotecarios', function (Blueprint $table) {
            $table->id();
            $table->integer('numero_dividendo'); // Ej: 1 al 348
            $table->string('numero_credito', 50)->default('137769480');
            $table->date('fecha_vencimiento');
            $table->date('fecha_actual')->nullable(); // Null si está Pendiente
            $table->string('mes_pago', 20); // Enero ... Diciembre
            $table->integer('anio_pago'); // 2007 ... 2035
            $table->decimal('monto_pagado', 12, 0); // En pesos CLP sin decimales
            $table->enum('estado', ['Pagado', 'Pendiente'])->default('Pendiente');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->index(['anio_pago', 'mes_pago', 'estado']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credito_hipotecarios');
    }
};
