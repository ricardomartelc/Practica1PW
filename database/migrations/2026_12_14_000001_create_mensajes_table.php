<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Práctica 6 — Muro: cada fila es un mensaje publicado en uno de los dos muros.
// user_id guarda el id del cliente o del vendedor; la columna muro dice de qué tabla es.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mensajes', function (Blueprint $table) {
            $table->id();
            $table->enum('muro', ['vendedores', 'usuarios']);
            $table->string('titulo', 64);
            $table->string('cuerpo', 255);
            $table->unsignedBigInteger('user_id');
            $table->dateTime('fecha')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mensajes');
    }
};
