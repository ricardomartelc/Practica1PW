<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Práctica 6: mensajes de los dos muros (vendedores y usuarios) en UNA sola tabla.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mensajes', function (Blueprint $table) {
            $table->id();
            $table->string('muro', 20);                 // 'vendedores' o 'usuarios'
            // id del vendedor o del cliente según el muro. Sin foreign key: apunta a dos tablas.
            $table->unsignedBigInteger('user_id');
            $table->string('titulo', 64);
            $table->string('cuerpo', 255);
            $table->timestamps();                       // created_at = fecha de publicación
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mensajes');
    }
};
