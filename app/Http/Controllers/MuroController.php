<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use Illuminate\Http\Request;

// Práctica 6 — Muro: uno para vendedores y otro para el resto de usuarios (clientes).
// El muro de cada uno sale de la sesión: si hay vendedor_id es el de vendedores.
class MuroController extends Controller
{
    private function muroActual()
    {
        return session('vendedor_id') ? 'vendedores' : 'usuarios';
    }

    private function idUsuario()
    {
        return session('vendedor_id') ?? session('cliente_id');
    }

    // Ver el muro: formulario arriba y mensajes del más nuevo al más antiguo
    public function index()
    {
        $muro = $this->muroActual();

        $mensajes = Mensaje::with($muro === 'vendedores' ? 'vendedor' : 'cliente')
            ->where('muro', $muro)
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->get();

        return view('muro.index', ['muro' => $muro, 'mensajes' => $mensajes]);
    }

    // Publicar un mensaje en el muro propio
    public function store(Request $request)
    {
        $datos = $request->validate([
            'titulo' => 'required|string|max:64',
            'cuerpo' => 'required|string|max:255',
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute admite como máximo :max caracteres.',
        ]);

        Mensaje::create([
            'muro' => $this->muroActual(),
            'titulo' => $datos['titulo'],
            'cuerpo' => $datos['cuerpo'],
            'user_id' => $this->idUsuario(),
            'fecha' => now(),
        ]);

        return redirect()->route('muro.index')->with('aviso', 'Mensaje publicado en el muro.');
    }
}
