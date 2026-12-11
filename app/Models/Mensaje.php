<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Práctica 6: mensaje publicado en un muro ('vendedores' o 'usuarios').
class Mensaje extends Model
{
    protected $table = 'mensajes';

    protected $fillable = ['muro', 'user_id', 'titulo', 'cuerpo'];

    // Nombre de quien lo publicó: se busca en vendedores o en clientes según el muro
    public function nombreAutor(): string
    {
        if ($this->muro === 'vendedores') {
            return Vendedor::find($this->user_id)?->nombre_puesto ?? 'Desconocido';
        }

        return Cliente::find($this->user_id)?->nombre ?? 'Desconocido';
    }
}
