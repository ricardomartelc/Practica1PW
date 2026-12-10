{{-- Formulario de compra: datos de envío (CompraController@formulario). Necesita: $vendedor, $lineas, $total, $cliente --}}
@extends('miPortal.layout')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/ecodirecto.css') }}">
@endpush

@section('content')
    <header class="store-head">
        <h1>Datos de envío</h1>
        <p>Paso 1 de 3 · Compra en {{ $vendedor->nombre_puesto }} · Total {{ number_format($total, 2) }} €</p>
    </header>

    <section class="dash">
        <section class="box" style="max-width: 720px; margin: 0 auto">
            @if ($errors->any())
                <p class="error-msg">Revisa el formulario: {{ $errors->first() }}</p>
            @endif
            @php $envio = session('datos_envio', []); @endphp
            <form action="{{ route('compra.guardar') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field wide">
                        <label for="nombre">Nombre y apellidos</label>
                        <input id="nombre" name="nombre" value="{{ old('nombre', $envio['nombre'] ?? trim($cliente->nombre . ' ' . $cliente->apellidos)) }}">
                    </div>
                    <div class="field wide">
                        <label for="direccion">Dirección</label>
                        <input id="direccion" name="direccion" value="{{ old('direccion', $envio['direccion'] ?? '') }}">
                    </div>
                    <div class="field">
                        <label for="codigo_postal">Código postal</label>
                        <input id="codigo_postal" name="codigo_postal" value="{{ old('codigo_postal', $envio['codigo_postal'] ?? '') }}">
                    </div>
                    <div class="field">
                        <label for="ciudad">Ciudad</label>
                        <input id="ciudad" name="ciudad" value="{{ old('ciudad', $envio['ciudad'] ?? '') }}">
                    </div>
                    <div class="field wide">
                        <label for="telefono">Teléfono</label>
                        <input id="telefono" name="telefono" value="{{ old('telefono', $envio['telefono'] ?? '') }}">
                    </div>
                    <div class="field wide">
                        <label>
                            <input type="checkbox" name="acepta" value="1" style="width: auto">
                            He leído y acepto las <a href="{{ route('legal.condiciones') }}" target="_blank">condiciones de compra</a>
                            y la <a href="{{ route('legal.privacidad') }}" target="_blank">política de privacidad</a>.
                        </label>
                    </div>
                </div>
                <div class="form-actions">
                    <a href="{{ route('carrito.index') }}" class="btn-ghost">← Volver al carrito</a>
                    <button type="submit" class="btn-small" style="flex: none">Ver resumen</button>
                </div>
            </form>
        </section>
    </section>
@endsection
