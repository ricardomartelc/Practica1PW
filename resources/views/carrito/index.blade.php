{{-- Carrito (CarritoController@index). Necesita: $vendedor, $lineas, $total --}}
@extends('miPortal.layout')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/ecodirecto.css') }}">
@endpush

@section('content')
    <header class="store-head">
        <h1>Carrito</h1>
        @if ($vendedor)
            <p>Compra en el puesto {{ $vendedor->nombre_puesto }}</p>
        @endif
    </header>

    <section class="dash">
        <section class="box">
            @if (count($lineas) === 0)
                <p>Tu carrito está vacío. Elige productos en la página de un <a href="{{ route('puestos.index') }}">puesto</a>.</p>
            @else
                <table class="lines">
                    <tr><th>Producto</th><th class="num">Precio</th><th class="num">Cantidad</th><th class="num">Subtotal</th><th></th></tr>
                    @foreach ($lineas as $linea)
                        <tr>
                            <td>{{ $linea['producto']->nombre }}</td>
                            <td class="num">{{ number_format($linea['precio'], 2) }} €</td>
                            <td class="num">
                                <form action="{{ route('carrito.actualizar', $linea['producto']->id) }}" method="POST" class="form-anadir">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="cantidad" value="{{ $linea['cantidad'] }}" min="1" class="qty">
                                    <button type="submit" class="btn-ghost" style="padding: 4px 12px">Cambiar</button>
                                </form>
                            </td>
                            <td class="num">{{ number_format($linea['subtotal'], 2) }} €</td>
                            <td class="num">
                                <form action="{{ route('carrito.quitar', $linea['producto']->id) }}" method="POST" style="display: inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-ghost" style="padding: 4px 12px">Quitar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </table>

                <div class="total"><span>Total</span><span>{{ number_format($total, 2) }} €</span></div>

                <div class="actions">
                    <form action="{{ route('carrito.vaciar') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-ghost" style="background: none; cursor: pointer">Vaciar carrito</button>
                    </form>
                    <a href="{{ route('compra.formulario') }}" class="btn-small" style="flex: none; text-decoration: none; padding: 12px 26px">Realizar la compra</a>
                </div>
            @endif
        </section>
    </section>
@endsection
