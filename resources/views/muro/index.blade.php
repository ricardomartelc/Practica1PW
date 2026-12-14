{{-- Muro (MuroController@index): formulario para publicar arriba y mensajes debajo. Necesita $muro y $mensajes --}}
@extends('miPortal.layout')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/ecodirecto.css') }}">
@endpush

@section('content')
    <header class="store-head">
        <h1>Muro de {{ $muro }}</h1>
        <p>Mensajes de {{ $muro === 'vendedores' ? 'los vendedores' : 'los usuarios registrados' }}</p>
    </header>

    <section class="dash narrow">
        <section class="box">
            <h3>Publicar un mensaje</h3>
            <form action="{{ route('muro.store', $muro) }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field wide">
                        <label for="titulo">Título (máx. 64 caracteres)</label>
                        <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}">
                        @error('titulo') <p class="error-msg">{{ $message }}</p> @enderror
                    </div>
                    <div class="field wide">
                        <label for="cuerpo">Mensaje (máx. 255 caracteres)</label>
                        <textarea id="cuerpo" name="cuerpo" rows="3">{{ old('cuerpo') }}</textarea>
                        @error('cuerpo') <p class="error-msg">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-story">Publicar</button>
                </div>
            </form>
        </section>

        @forelse ($mensajes as $mensaje)
            <section class="box">
                <h3>{{ $mensaje->titulo }}</h3>
                <p>{{ $mensaje->cuerpo }}</p>
                <p class="hint">{{ $mensaje->nombreAutor() }} · {{ $mensaje->created_at->format('d/m/Y H:i') }}</p>
            </section>
        @empty
            <p class="hint">Todavía no hay mensajes en este muro.</p>
        @endforelse
    </section>
@endsection
