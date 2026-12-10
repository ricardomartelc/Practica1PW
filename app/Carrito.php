<?php

namespace App;

use App\Models\Vendedor;

// Clase auxiliar (no es un modelo): lee el carrito guardado en la SESIÓN de Laravel.
// Estructura en sesión:  carrito = [ 'vendedor_id' => 1, 'lineas' => [ producto_id => cantidad ] ]
// El carrito es de UN solo puesto, así que un pedido tendrá un único vendedor.
class Carrito
{
    // Cantidades guardadas: [producto_id => cantidad]
    public static function lineas(): array
    {
        return session('carrito.lineas', []);
    }

    public static function vacio(): bool
    {
        return count(self::lineas()) === 0;
    }

    // Número total de unidades (para el menú)
    public static function unidades(): int
    {
        return array_sum(self::lineas());
    }

    // Calcula líneas con precio y el total. El precio se lee SIEMPRE de la base de datos.
    // Devuelve ['vendedor' => Vendedor|null, 'lineas' => [...], 'total' => float]
    public static function detalle(): array
    {
        $vendedor = Vendedor::find(session('carrito.vendedor_id'));
        $lineas = [];
        $total = 0;

        if ($vendedor) {
            foreach (self::lineas() as $productoId => $cantidad) {
                $producto = $vendedor->productos()->where('productos.id', $productoId)->first();
                if (! $producto) {
                    continue; // el puesto ya no vende este producto
                }
                $precio = (float) $producto->pivot->precio_b2c;
                $subtotal = round($precio * $cantidad, 2);
                $total += $subtotal;
                $lineas[] = [
                    'producto' => $producto,
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                    'subtotal' => $subtotal,
                    'stock' => $producto->pivot->stock,
                ];
            }
        }

        return ['vendedor' => $vendedor, 'lineas' => $lineas, 'total' => round($total, 2)];
    }
}
