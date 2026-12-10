<?php

namespace App\Http\Controllers;

use App\Carrito;
use App\Models\Cliente;
use App\Models\Detalle;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Proceso de compra: datos de envío -> resumen -> crear pedido "pendiente".
class CompraController extends Controller
{
    // Comprueba que se puede comprar; si no, devuelve una redirección con el motivo
    private function comprobar($cliente, $datos)
    {
        if (Carrito::vacio() || ! $datos['vendedor'] || count($datos['lineas']) === 0) {
            return redirect()->route('carrito.index')->with('problema', 'Tu carrito está vacío.');
        }
        if ($cliente->esElVendedor($datos['vendedor'])) {
            return redirect()->route('carrito.index')->with('problema', 'No puedes comprar en tu propio puesto.');
        }

        return null;
    }

    // Formulario con los datos de envío
    public function formulario()
    {
        $cliente = Cliente::find(session('cliente_id'));
        $datos = Carrito::detalle();

        if ($error = $this->comprobar($cliente, $datos)) {
            return $error;
        }

        return view('compra.formulario', $datos + ['cliente' => $cliente]);
    }

    // Valida el formulario, guarda los datos en sesión y va al resumen
    public function guardarDatos(Request $request)
    {
        $datosEnvio = $request->validate([
            'nombre' => 'required|max:100',
            'direccion' => 'required|max:150',
            'codigo_postal' => 'required|digits:5',
            'ciudad' => 'required|max:80',
            'telefono' => 'required|max:20',
            'acepta' => 'accepted',
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'digits' => 'El código postal debe tener 5 cifras.',
            'accepted' => 'Debes aceptar las condiciones de compra.',
        ]);

        session(['datos_envio' => $datosEnvio]);

        return redirect()->route('compra.resumen');
    }

    // Resumen de la compra ANTES de pagar
    public function resumen()
    {
        $cliente = Cliente::find(session('cliente_id'));
        $datos = Carrito::detalle();

        if ($error = $this->comprobar($cliente, $datos)) {
            return $error;
        }
        if (! session('datos_envio')) {
            return redirect()->route('compra.formulario');
        }

        return view('compra.resumen', $datos + ['envio' => session('datos_envio')]);
    }

    // Confirmar: guarda el pedido y sus líneas en la base de datos (estado_pago = pendiente)
    public function confirmar()
    {
        $cliente = Cliente::find(session('cliente_id'));
        $datos = Carrito::detalle();

        if ($error = $this->comprobar($cliente, $datos)) {
            return $error;
        }
        $envio = session('datos_envio');
        if (! $envio) {
            return redirect()->route('compra.formulario');
        }

        // Transacción: o se guarda el pedido entero o no se guarda nada
        $pedido = DB::transaction(function () use ($cliente, $datos, $envio) {
            $pedido = Pedido::create([
                'cliente_id' => $cliente->id,
                'vendedor_id' => $datos['vendedor']->id,
                'fecha' => now(),
                'total' => $datos['total'],
                'estado' => 'pendiente',          // estado logístico
                'estado_pago' => 'pendiente',     // todavía no pagado
                'direccion_entrega' => $envio['nombre'] . ', ' . $envio['direccion'] . ', '
                    . $envio['codigo_postal'] . ' ' . $envio['ciudad'] . ', tel. ' . $envio['telefono'],
            ]);

            foreach ($datos['lineas'] as $linea) {
                Detalle::create([
                    'pedido_id' => $pedido->id,
                    'producto_id' => $linea['producto']->id,
                    'cantidad' => $linea['cantidad'],
                    'precio_aplicado' => $linea['precio'],   // precio unitario en ese momento
                ]);
            }

            return $pedido;
        });

        // El carrito NO se vacía todavía: se vacía cuando el pago se completa
        return redirect()->route('pedidos.show', $pedido);
    }
}
