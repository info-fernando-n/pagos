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
        Schema::create('pago_servicios', function (Blueprint $table) {
            $table->id();
            $table->enum('servicio', [
                'Agua',
                'Enel',
                'Metrogas',
                'VTR',
                'Claro'
            ]);
            $table->string('numero_cliente', 50)->nullable();
            $table->string('numero_boleta', 50)->nullable();
            $table->date('fecha_vencimiento');
            $table->date('fecha_actual')->nullable();
            $table->string('mes_pago', 20);
            $table->integer('anio_pago');
            $table->decimal('monto_pagado', 12, 0);
            $table->enum('estado', ['Pagado', 'Pendiente'])->default('Pendiente');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->index(['servicio', 'anio_pago', 'mes_pago']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pago_servicios');
    }
};
