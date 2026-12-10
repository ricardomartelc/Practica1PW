<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Práctica 5, Bloque 3: columnas del pago con PayPal en la tabla pedidos.
// No se toca el enum "estado" (es logístico): el pago tiene su propio estado_pago.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->string('estado_pago', 20)->default('pendiente'); // 'pendiente' o 'pagado'
            $table->string('paypal_id', 100)->nullable();            // id de la transacción de PayPal
            $table->decimal('importe_pagado', 10, 2)->nullable();
            $table->string('moneda', 3)->nullable();                 // EUR
            $table->dateTime('fecha_pago')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn(['estado_pago', 'paypal_id', 'importe_pagado', 'moneda', 'fecha_pago']);
        });
    }
};
