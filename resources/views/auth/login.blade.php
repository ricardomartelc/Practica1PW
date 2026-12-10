{{-- Inicio de sesión (AuthController@formLogin) --}}
@extends('miPortal.layout')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/ecodirecto.css') }}">
@endpush

@section('content')
    <header class="store-head">
        <h1>Iniciar sesión</h1>
        <p>Entra como cliente para comprar, o como vendedor para gestionar tu puesto.</p>
    </header>

    <section class="dash">
        <section class="box" style="max-width: 520px; margin: 0 auto">
            @if ($errors->any())
                <p class="error-msg">{{ $errors->first() }}</p>
            @endif
            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field wide">
                        <label for="tipo">Soy</label>
                        <select id="tipo" name="tipo">
                            <option value="cliente" @selected(old('tipo') === 'cliente')>Cliente</option>
                            <option value="vendedor" @selected(old('tipo') === 'vendedor')>Vendedor</option>
                        </select>
                    </div>
                    <div class="field wide">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required>
                    </div>
                    <div class="field wide">
                        <label for="password">Contraseña</label>
                        <input id="password" name="password" type="password" required>
                    </div>
                </div>
                <div class="form-actions">
                    <a href="{{ route('registro') }}" class="btn-ghost">Registrarme como cliente</a>
                    <button type="submit" class="btn-small" style="flex: none">Entrar</button>
                </div>
            </form>
        </section>
    </section>
@endsection
