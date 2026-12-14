{{-- Práctica 6 — Muro (MuroController@index). Necesita: $muro ('vendedores' o 'usuarios'), $mensajes --}}
@extends('miPortal.layout')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/ecodirecto.css') }}">
@endpush

@section('content')
    <header class="store-head">
        <h1>{{ $muro === 'vendedores' ? 'Muro de vendedores' : 'Muro de usuarios' }}</h1>
        <p>{{ $muro === 'vendedores' ? 'Solo lo ven los vendedores del mercado.' : 'Solo lo ven los clientes registrados.' }}</p>
    </header>

    <section class="dash">
        {{-- Crear mensaje --}}
        <section class="box muro-form">
            <h2>Publicar un mensaje</h2>
            @if ($errors->any())
                <p class="error-msg">{{ $errors->first() }}</p>
            @endif
            <form action="{{ route('muro.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field wide">
                        <label for="titulo">Título (máx. 64)</label>
                        <input id="titulo" name="titulo" maxlength="64" value="{{ old('titulo') }}" required>
                    </div>
                    <div class="field wide">
                        <label for="cuerpo">Mensaje (máx. 255)</label>
                        <textarea id="cuerpo" name="cuerpo" maxlength="255" rows="3" required>{{ old('cuerpo') }}</textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-small" style="flex: none">Publicar</button>
                </div>
            </form>
        </section>

        {{-- Visualizar el muro --}}
        @forelse ($mensajes as $mensaje)
            <article class="box muro-mensaje">
                <h3>{{ $mensaje->titulo }}</h3>
                <p>{{ $mensaje->cuerpo }}</p>
                <p class="muro-pie">{{ $mensaje->nombreAutor() }} · {{ $mensaje->fecha->format('d/m/Y H:i') }}</p>
            </article>
        @empty
            <p class="hint" style="text-align: center">Todavía no hay mensajes. ¡Escribe el primero!</p>
        @endforelse
    </section>
@endsection
