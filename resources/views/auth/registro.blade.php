{{-- Registro de clientes (AuthController@formRegistro) --}}
@extends('miPortal.layout')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/ecodirecto.css') }}">
@endpush

@section('content')
    <header class="store-head">
        <h1>Registro de cliente</h1>
        <p>Crea tu cuenta para poder comprar en los puestos.</p>
    </header>

    <section class="dash">
        <section class="box" style="max-width: 640px; margin: 0 auto">
            @if ($errors->any())
                <p class="error-msg">Revisa el formulario: {{ $errors->first() }}</p>
            @endif
            <form action="{{ route('registro.post') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label for="nombre">Nombre</label>
                        <input id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                    </div>
                    <div class="field">
                        <label for="apellidos">Apellidos</label>
                        <input id="apellidos" name="apellidos" value="{{ old('apellidos') }}">
                    </div>
                    <div class="field">
                        <label for="nif">NIF</label>
                        <input id="nif" name="nif" value="{{ old('nif') }}" required>
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required>
                    </div>
                    <div class="field">
                        <label for="password">Contraseña (mín. 6)</label>
                        <input id="password" name="password" type="password" required>
                    </div>
                    <div class="field">
                        <label for="password_confirmation">Repite la contraseña</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-small" style="flex: none">Registrarme</button>
                </div>
            </form>
        </section>
    </section>
@endsection
