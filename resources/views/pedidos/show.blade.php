{{-- Pedido: pago pendiente o confirmación (PagoController@show). Necesita: $pedido, $simulado --}}
@extends('miPortal.layout')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/ecodirecto.css') }}">
@endpush

@section('content')
    @if ($pedido->estado_pago === 'pagado')
        <header class="store-head">
            <h1>¡Pago completado!</h1>
            <p>Pedido nº {{ $pedido->id }} pagado correctamente</p>
        </header>
    @else
        <header class="store-head">
            <h1>Pedido nº {{ $pedido->id }}</h1>
            <p>Paso 3 de 3 · Pendiente de pago</p>
        </header>
    @endif

    <section class="dash">
        <div class="dash-grid">
            <section class="box">
                <h3>Productos de {{ $pedido->vendedor->nombre_puesto }}</h3>
                <table class="lines">
                    <tr><th>Producto</th><th class="num">Precio</th><th class="num">Cant.</th><th class="num">Subtotal</th></tr>
                    @foreach ($pedido->detalles as $detalle)
                        <tr>
                            <td>{{ $detalle->producto->nombre }}</td>
                            <td class="num">{{ number_format($detalle->precio_aplicado, 2) }} €</td>
                            <td class="num">{{ $detalle->cantidad }}</td>
                            <td class="num">{{ number_format($detalle->precio_aplicado * $detalle->cantidad, 2) }} €</td>
                        </tr>
                    @endforeach
                </table>
                <div class="total"><span>Total</span><span>{{ number_format($pedido->total, 2) }} €</span></div>
                <p class="hint">Envío a: {{ $pedido->direccion_entrega }}</p>
            </section>

            <section class="box">
                @if ($pedido->estado_pago === 'pagado')
                    <h3>Datos del pago</h3>
                    <p>
                        Transacción: <strong>{{ $pedido->paypal_id }}</strong><br>
                        Importe: {{ number_format($pedido->importe_pagado, 2) }} {{ $pedido->moneda }}<br>
                        Fecha: {{ $pedido->fecha_pago->format('d/m/Y H:i') }}
                    </p>
                    @if (str_starts_with($pedido->paypal_id, 'SIMULADO'))
                        <div class="simulacion">Pago SIMULADO: no se ha realizado ningún cobro ni se ha usado PayPal real.</div>
                    @endif
                    <a href="{{ route('productos.index') }}" class="btn-ghost">Seguir comprando</a>
                @else
                    <h3>Pagar con PayPal</h3>
                    <p>Importe a pagar: <strong>{{ number_format($pedido->total, 2) }} EUR</strong></p>
                    @if ($simulado)
                        <div class="simulacion">
                            MODO SIMULADO: no hay claves de PayPal configuradas, así que al pulsar el botón el pedido se
                            marcará como pagado con un id de transacción falso. No es PayPal real.
                        </div>
                    @endif
                    <form action="{{ route('pago.pagar', $pedido) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-small" style="padding: 12px 26px">
                            {{ $simulado ? 'Pagar (simulado)' : 'Pagar con PayPal' }}
                        </button>
                    </form>
                @endif
            </section>
        </div>
    </section>
@endsection
