{{-- Resumen de la compra antes de pagar (CompraController@resumen). Necesita: $vendedor, $lineas, $total, $envio --}}
@extends('miPortal.layout')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/ecodirecto.css') }}">
@endpush

@section('content')
    <header class="store-head">
        <h1>Resumen de la compra</h1>
        <p>Paso 2 de 3 · Revisa los datos antes de pagar</p>
    </header>

    <section class="dash">
        <div class="dash-grid">
            <section class="box">
                <h3>Productos de {{ $vendedor->nombre_puesto }}</h3>
                <table class="lines">
                    <tr><th>Producto</th><th class="num">Precio</th><th class="num">Cant.</th><th class="num">Subtotal</th></tr>
                    @foreach ($lineas as $linea)
                        <tr>
                            <td>{{ $linea['producto']->nombre }}</td>
                            <td class="num">{{ number_format($linea['precio'], 2) }} €</td>
                            <td class="num">{{ $linea['cantidad'] }}</td>
                            <td class="num">{{ number_format($linea['subtotal'], 2) }} €</td>
                        </tr>
                    @endforeach
                </table>
                <div class="total"><span>Total a pagar</span><span>{{ number_format($total, 2) }} €</span></div>
            </section>

            <section class="box">
                <h3>Datos de envío</h3>
                <p>
                    {{ $envio['nombre'] }}<br>
                    {{ $envio['direccion'] }}<br>
                    {{ $envio['codigo_postal'] }} {{ $envio['ciudad'] }}<br>
                    Tel. {{ $envio['telefono'] }}
                </p>
                <a href="{{ route('compra.formulario') }}" class="btn-ghost">Modificar datos</a>
            </section>
        </div>

        <form action="{{ route('compra.confirmar') }}" method="POST" class="actions">
            @csrf
            <a href="{{ route('carrito.index') }}" class="btn-ghost">← Volver al carrito</a>
            <button type="submit" class="btn-small" style="flex: none; padding: 12px 26px">Confirmar pedido</button>
        </form>
        <p class="hint" style="text-align: center">Al confirmar se guarda el pedido como pendiente de pago. El pago se hace en el siguiente paso.</p>
    </section>
@endsection
