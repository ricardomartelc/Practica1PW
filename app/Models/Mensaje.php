<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Práctica 6 — Mensaje de un muro (tabla mensajes)
class Mensaje extends Model
{
    protected $table = 'mensajes';

    public $timestamps = false;

    protected $fillable = ['muro', 'titulo', 'cuerpo', 'user_id', 'fecha'];

    protected $casts = [
        'fecha' => 'datetime',
    ];

    // user_id apunta a vendedores o a clientes según el muro
    public function vendedor()
    {
        return $this->belongsTo(Vendedor::class, 'user_id');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'user_id');
    }

    // Nombre que se muestra en el muro en lugar del user_id
    public function nombreAutor()
    {
        if ($this->muro === 'vendedores') {
            return $this->vendedor?->nombre_puesto ?? 'Vendedor eliminado';
        }

        return $this->cliente ? trim($this->cliente->nombre . ' ' . $this->cliente->apellidos) : 'Usuario eliminado';
    }
}
