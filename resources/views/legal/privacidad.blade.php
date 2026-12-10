{{-- Política de privacidad (página legal estática, sin controlador) --}}
@extends('miPortal.layout')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/ecodirecto.css') }}">
@endpush

@section('content')
    <header class="store-head">
        <h1>Política de privacidad</h1>
        <p>Tratamiento de datos personales (RGPD y LOPDGDD)</p>
    </header>

    <article class="legal">
        <h2>1. Responsable del tratamiento</h2>
        @include('legal.partials.datos')

        <h2>2. Qué datos recogemos</h2>
        <ul>
            <li>Datos de registro: nombre, apellidos, NIF, email y contraseña (guardada cifrada).</li>
            <li>Datos de compra: dirección de envío, código postal, ciudad y teléfono, y el contenido de los pedidos.</li>
            <li>Datos del pago: el pago se hace en PayPal; nosotros solo guardamos el identificador de la transacción, el importe, la moneda y la fecha. No recibimos ni guardamos los datos de tu cuenta ni de tu tarjeta.</li>
        </ul>

        <h2>3. Para qué los usamos y base jurídica</h2>
        <ul>
            <li>Gestionar tu cuenta y tus pedidos y entregar los productos: ejecución del contrato (art. 6.1.b RGPD).</li>
            <li>Cumplir obligaciones legales, como las fiscales y de facturación: obligación legal (art. 6.1.c RGPD).</li>
        </ul>
        <p>No usamos tus datos para publicidad ni tomamos decisiones automatizadas sobre ti.</p>

        <h2>4. Destinatarios</h2>
        <p>Los datos del pedido (nombre, dirección y teléfono) se comunican al puesto vendedor para poder prepararlo y entregarlo. PayPal trata los datos del pago como responsable independiente. No hay transferencias a terceros con otros fines.</p>

        <h2>5. Conservación</h2>
        <p>Conservamos los datos mientras mantengas tu cuenta y, después, durante los plazos legales aplicables (por ejemplo, los exigidos por la normativa fiscal y mercantil).</p>

        <h2>6. Tus derechos</h2>
        <p>Puedes ejercer los derechos de acceso, rectificación, supresión, oposición, limitación del tratamiento y portabilidad escribiendo a contacto@ecodirecto.example. Si consideras que no hemos tratado bien tus datos, puedes reclamar ante la Agencia Española de Protección de Datos (www.aepd.es).</p>
    </article>
@endsection
