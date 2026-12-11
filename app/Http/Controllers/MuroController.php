<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use Illuminate\Http\Request;

// Práctica 6: dos muros (vendedores y usuarios). Solo se puede crear y ver mensajes.
class MuroController extends Controller
{
    private $mensajes = [
        'required' => 'El campo :attribute es obligatorio.',
        'titulo.max' => 'El título no puede tener más de :max caracteres.',
        'cuerpo.max' => 'El mensaje no puede tener más de :max caracteres.',
    ];

    // Comprueba el acceso. Devuelve la redirección si no puede entrar, o null si puede.
    private function sinAcceso(string $muro)
    {
        $esVendedor = session('vendedor_id') !== null;
        $esCliente = session('cliente_id') !== null;

        if (! $esVendedor && ! $esCliente) {
            return redirect()->route('login')->with('problema', 'Inicia sesión para ver el muro.');
        }

        // Cada tipo de usuario solo entra en su muro
        $suMuro = $esVendedor ? 'vendedores' : 'usuarios';
        if ($muro !== $suMuro) {
            return redirect()->route('muro.index', $suMuro)
                ->with('problema', 'No puedes acceder al muro de ' . $muro . '.');
        }

        return null;
    }

    public function index(string $muro)
    {
        if ($redireccion = $this->sinAcceso($muro)) {
            return $redireccion;
        }

        $mensajes = Mensaje::where('muro', $muro)->orderByDesc('created_at')->orderByDesc('id')->get();

        return view('muro.index', ['muro' => $muro, 'mensajes' => $mensajes]);
    }

    public function store(Request $request, string $muro)
    {
        if ($redireccion = $this->sinAcceso($muro)) {
            return $redireccion;
        }

        $datos = $request->validate([
            'titulo' => 'required|max:64',
            'cuerpo' => 'required|max:255',
        ], $this->mensajes);

        // El autor sale SIEMPRE de la sesión, nunca del formulario
        $datos['muro'] = $muro;
        $datos['user_id'] = $muro === 'vendedores' ? session('vendedor_id') : session('cliente_id');
        Mensaje::create($datos);

        return redirect()->route('muro.index', $muro)->with('aviso', 'Mensaje publicado.');
    }
}
