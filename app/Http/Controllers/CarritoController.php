<?php

namespace App\Http\Controllers;

use App\Carrito;
use App\Models\Cliente;
use App\Models\Vendedor;
use Illuminate\Http\Request;

// Carrito de la compra guardado en la sesión (ver App\Carrito).
class CarritoController extends Controller
{
    // Pantalla del carrito
    public function index()
    {
        return view('carrito.index', Carrito::detalle());
    }

    // Añadir un producto de un puesto
    public function anadir(Request $request)
    {
        $datos = $request->validate([
            'vendedor_id' => 'required|exists:vendedores,id',
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $vendedor = Vendedor::find($datos['vendedor_id']);
        $cliente = Cliente::find(session('cliente_id'));

        // El cliente y el vendedor no pueden ser la misma persona
        if ($cliente->esElVendedor($vendedor)) {
            return back()->with('problema', 'No puedes comprar en tu propio puesto: el cliente y el vendedor no pueden ser el mismo usuario.');
        }

        // Solo se puede comprar en UN puesto a la vez
        $puestoCarrito = session('carrito.vendedor_id');
        if ($puestoCarrito && $puestoCarrito != $vendedor->id && ! Carrito::vacio()) {
            return back()->with('problema', 'Tu carrito ya tiene productos de otro puesto. Vacía el carrito o termina esa compra antes de comprar en "' . $vendedor->nombre_puesto . '".');
        }

        // El producto debe venderse en ese puesto
        $producto = $vendedor->productos()->where('productos.id', $datos['producto_id'])->first();
        if (! $producto) {
            return back()->with('problema', 'Ese puesto no vende ese producto.');
        }

        // No se puede pedir más que el stock
        $lineas = Carrito::lineas();
        $nueva = ($lineas[$producto->id] ?? 0) + $datos['cantidad'];
        if ($nueva > $producto->pivot->stock) {
            return back()->with('problema', 'No hay stock suficiente de ' . $producto->nombre . ' (quedan ' . $producto->pivot->stock . ').');
        }

        $lineas[$producto->id] = $nueva;
        session(['carrito' => ['vendedor_id' => $vendedor->id, 'lineas' => $lineas]]);

        return back()->with('aviso', $producto->nombre . ' añadido al carrito.');
    }

    // Cambiar la cantidad de una línea
    public function actualizar(Request $request, $productoId)
    {
        $datos = $request->validate(['cantidad' => 'required|integer|min:1']);

        $lineas = Carrito::lineas();
        if (! isset($lineas[$productoId])) {
            return redirect()->route('carrito.index');
        }

        // Comprobamos el stock con los datos del carrito
        foreach (Carrito::detalle()['lineas'] as $linea) {
            if ($linea['producto']->id == $productoId && $datos['cantidad'] > $linea['stock']) {
                return back()->with('problema', 'No hay stock suficiente (quedan ' . $linea['stock'] . ').');
            }
        }

        $lineas[$productoId] = $datos['cantidad'];
        session(['carrito.lineas' => $lineas]);

        return redirect()->route('carrito.index')->with('aviso', 'Cantidad actualizada.');
    }

    // Quitar una línea
    public function quitar($productoId)
    {
        $lineas = Carrito::lineas();
        unset($lineas[$productoId]);
        session(['carrito.lineas' => $lineas]);

        if (count($lineas) === 0) {
            session()->forget('carrito');
        }

        return redirect()->route('carrito.index')->with('aviso', 'Producto quitado del carrito.');
    }

    // Vaciar todo el carrito
    public function vaciar()
    {
        session()->forget(['carrito', 'datos_envio']);

        return redirect()->route('carrito.index')->with('aviso', 'Carrito vaciado.');
    }
}
