{{-- Condiciones de compra (página legal estática, sin controlador) --}}
@extends('miPortal.layout')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/ecodirecto.css') }}">
@endpush

@section('content')
    <header class="store-head">
        <h1>Condiciones de compra</h1>
        <p>Condiciones generales de contratación, desistimiento, envíos y devoluciones</p>
    </header>

    <article class="legal">
        <h2>1. Identificación del vendedor</h2>
        <p>Ecodirecto actúa como plataforma donde cada puesto vende sus productos. Los datos del titular del portal están en el <a href="{{ route('legal.aviso') }}">Aviso legal</a> (datos de ejemplo). En cada pedido se indica el puesto que vende los productos.</p>

        <h2>2. Proceso de compra</h2>
        <p>El cliente registrado añade productos de un único puesto al carrito, rellena los datos de envío, revisa el resumen y confirma el pedido. El contrato se perfecciona cuando el pago se completa correctamente. Los pasos se pueden corregir antes de confirmar. Las condiciones aceptadas se guardan en el pedido y el cliente puede consultarlas en esta página.</p>

        <h2>3. Precios y pago</h2>
        <p>Los precios se muestran en euros (EUR) e incluyen los impuestos aplicables. El pago se realiza con PayPal. El pedido queda "pendiente" hasta que se confirma el pago.</p>

        <h2>4. Envíos y entrega</h2>
        <p>Cada puesto indica si ofrece envío a domicilio o recogida en el puesto. El plazo de entrega lo informa el puesto y, salvo pacto distinto, no será superior a 30 días desde la confirmación del pedido (art. 66 bis del RDL 1/2007). Los gastos de envío, si los hubiera, se indican antes de pagar.</p>

        <h2>5. Derecho de desistimiento</h2>
        <p>El consumidor tiene derecho a desistir del contrato en 14 días naturales sin indicar el motivo, contados desde la recepción del producto (arts. 102 y siguientes del RDL 1/2007). Para ejercerlo basta con comunicarlo por escrito a contacto@ecodirecto.example, indicando el número de pedido. El reembolso se hará en un máximo de 14 días desde que se comunica el desistimiento, por el mismo medio de pago. El consumidor asume el coste de la devolución del producto.</p>
        <p><strong>Excepciones:</strong> no hay desistimiento en productos que puedan deteriorarse o caducar con rapidez (como fruta, verdura, lácteos frescos o pan) ni en productos precintados que no puedan devolverse por razones de higiene o salud una vez abiertos (art. 103 del RDL 1/2007). Como buena parte de los productos del mercadillo son de este tipo, se indicará en cada ficha cuando sea el caso.</p>

        <h2>6. Devoluciones y productos defectuosos</h2>
        <p>Si el producto llega dañado, es distinto del pedido o no es conforme, el cliente tiene derecho a su reparación, sustitución, rebaja del precio o resolución del contrato, conforme a la garantía legal del RDL 1/2007. Debe avisar lo antes posible a contacto@ecodirecto.example con el número de pedido y, si es posible, una foto.</p>

        <h2>7. Reclamaciones</h2>
        <p>El cliente puede enviar sus reclamaciones a contacto@ecodirecto.example. También puede acudir a la plataforma europea de resolución de litigios en línea: <em>ec.europa.eu/consumers/odr</em>.</p>

        <h2>8. Legislación aplicable</h2>
        <p>Estas condiciones se rigen por la legislación española, en particular el RDL 1/2007 (consumidores), la Ley 34/2002 (LSSI-CE), la Ley 7/1998 (condiciones generales de la contratación) y la Ley 7/1996 (comercio minorista).</p>
    </article>
@endsection
