{{-- Aviso legal (página legal estática, sin controlador) --}}
@extends('miPortal.layout')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/ecodirecto.css') }}">
@endpush

@section('content')
    <header class="store-head">
        <h1>Aviso legal</h1>
        <p>Información del titular según la Ley 34/2002 (LSSI-CE)</p>
    </header>

    <article class="legal">
        <h2>1. Titular del sitio web</h2>
        <p>En cumplimiento del artículo 10 de la Ley 34/2002, de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se informa de los datos del titular:</p>
        @include('legal.partials.datos')

        <h2>2. Objeto</h2>
        <p>Ecodirecto es un mercadillo online donde distintos puestos venden productos de km 0 de Gran Canaria a los usuarios registrados. El portal forma parte de un proyecto sobre desarrollo sostenible (ODS 12, producción y consumo responsables).</p>

        <h2>3. Condiciones de uso</h2>
        <p>El acceso al portal es gratuito. El usuario se compromete a hacer un uso adecuado del sitio, sin fines ilícitos ni que dañen los derechos de terceros ni el funcionamiento del portal. Para comprar es necesario registrarse como cliente.</p>

        <h2>4. Propiedad intelectual</h2>
        <p>Los textos, el diseño, el código y los logotipos del portal pertenecen a su titular o se usan con autorización. No está permitida su reproducción o distribución sin permiso, salvo para uso personal.</p>

        <h2>5. Responsabilidad</h2>
        <p>El titular procura que la información sea correcta y esté actualizada, pero no garantiza la ausencia total de errores ni la disponibilidad continua del servicio. Cada puesto es responsable de la información de sus productos. El titular no se responsabiliza de los contenidos de webs de terceros enlazadas.</p>

        <h2>6. Legislación y jurisdicción</h2>
        <p>Este aviso se rige por la legislación española. Para cualquier conflicto, y si el usuario es consumidor, serán competentes los juzgados de su domicilio, conforme a la normativa de consumidores.</p>
    </article>
@endsection
