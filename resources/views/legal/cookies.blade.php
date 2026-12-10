{{-- Política de cookies (página legal estática, sin controlador) --}}
@extends('miPortal.layout')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/ecodirecto.css') }}">
@endpush

@section('content')
    <header class="store-head">
        <h1>Política de cookies</h1>
        <p>Uso de cookies según el artículo 22 de la LSSI-CE</p>
    </header>

    <article class="legal">
        <h2>1. Qué es una cookie</h2>
        <p>Una cookie es un pequeño archivo que el sitio web guarda en tu navegador para recordar información entre una página y otra.</p>

        <h2>2. Qué cookies usa este portal</h2>
        <p>Este portal solo usa cookies <strong>técnicas y necesarias</strong>, imprescindibles para que funcione. No usa cookies de publicidad, análisis ni seguimiento.</p>
        <table class="lines">
            <tr><th>Cookie</th><th>Para qué sirve</th><th>Duración</th></tr>
            <tr><td>laravel-session (nombre habitual)</td><td>Mantiene tu sesión iniciada y guarda el contenido del carrito de la compra.</td><td>2 horas de inactividad</td></tr>
            <tr><td>XSRF-TOKEN</td><td>Protege los formularios frente a envíos falsificados (seguridad).</td><td>Sesión</td></tr>
        </table>

        <h2>3. Consentimiento</h2>
        <p>Las cookies estrictamente necesarias están exentas de consentimiento (art. 22.2 LSSI-CE). Si en el futuro se añadiesen cookies de análisis o publicidad, se pediría tu consentimiento antes de instalarlas.</p>

        <h2>4. Cómo desactivarlas</h2>
        <p>Puedes bloquear o borrar las cookies desde la configuración de tu navegador, pero entonces no podrás iniciar sesión ni comprar.</p>

        <h2>5. Titular</h2>
        <p>Ecodirecto Mercadillo Online S.L. (datos de ejemplo, ver <a href="{{ route('legal.aviso') }}">Aviso legal</a>).</p>
    </article>
@endsection
