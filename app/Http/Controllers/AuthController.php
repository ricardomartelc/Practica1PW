<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Vendedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

// Login sencillo con la sesión de Laravel sobre las tablas clientes y vendedores.
// En sesión guardamos: cliente_id o vendedor_id, y nombre_usuario (para el menú).
class AuthController extends Controller
{
    public function formLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $datos = $request->validate([
            'tipo' => 'required|in:cliente,vendedor',
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Buscamos en la tabla que corresponda al tipo elegido
        if ($datos['tipo'] === 'cliente') {
            $usuario = Cliente::where('email', $datos['email'])->first();
        } else {
            $usuario = Vendedor::where('email', $datos['email'])->first();
        }

        // Hash::check compara la contraseña escrita con la guardada (cifrada con bcrypt)
        if (! $usuario || ! Hash::check($datos['password'], $usuario->password)) {
            return back()->withInput($request->only('tipo', 'email'))
                ->with('problema', 'Email o contraseña incorrectos.');
        }

        $request->session()->regenerate();          // nuevo id de sesión por seguridad
        $request->session()->forget(['cliente_id', 'vendedor_id', 'carrito', 'datos_envio']);

        if ($datos['tipo'] === 'cliente') {
            session(['cliente_id' => $usuario->id, 'nombre_usuario' => $usuario->nombre]);
        } else {
            session(['vendedor_id' => $usuario->id, 'nombre_usuario' => $usuario->nombre_puesto]);
        }

        return redirect()->route('productos.index')->with('aviso', 'Has iniciado sesión como ' . session('nombre_usuario') . '.');
    }

    public function formRegistro()
    {
        return view('auth.registro');
    }

    // Registro sencillo: solo de clientes
    public function registro(Request $request)
    {
        $datos = $request->validate([
            'nif' => 'required|max:50|unique:clientes,nif',
            'email' => 'required|email|max:255|unique:clientes,email',
            'password' => 'required|min:6|confirmed',
            'nombre' => 'required|max:255',
            'apellidos' => 'nullable|max:255',
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'email' => 'El email no es válido.',
            'unique' => 'Ya existe un cliente con ese :attribute.',
            'min' => 'La contraseña debe tener al menos :min caracteres.',
            'confirmed' => 'Las contraseñas no coinciden.',
        ]);

        // El modelo Cliente cifra la contraseña solo (cast 'hashed'), igual que las de los seeders
        $cliente = Cliente::create($datos);

        $request->session()->regenerate();
        session(['cliente_id' => $cliente->id, 'nombre_usuario' => $cliente->nombre]);

        return redirect()->route('productos.index')->with('aviso', 'Registro completado. ¡Ya puedes comprar!');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();          // borra toda la sesión, incluido el carrito
        $request->session()->regenerateToken();

        return redirect('/miPortal')->with('aviso', 'Has cerrado sesión.');
    }
}
