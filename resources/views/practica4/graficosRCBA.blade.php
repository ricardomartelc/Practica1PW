{{-- Práctica 4, Bloque 4 — JavaScript: librerías externas / gráficos (Rosalinda, RCBA)
     Ruta: /practica4/graficosRCBA   ·   Menú: Práctica4 > Gráficos RCBA
     Librería: Chart.js 4.4.1 (copia local del grupo: public/js/vendor/chart.umd.min.js)
     Nuestro código: public/js/practica4GraficosRCBA.js --}}
@extends('miPortal.layout')

@push('estilos')
    <style>
        .graficosRCBA { max-width: 900px; margin: 0 auto 40px; }
        .barraRCBA { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
        .barraRCBA button { font: inherit; padding: 8px 14px; border: none; border-radius: 6px; background: var(--moss); color: #fff; cursor: pointer; }
        .rejillaRCBA { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .cajaRCBA { border: 1px solid var(--border); border-radius: 8px; padding: 12px; }
        #estadoRCBA { margin: 0; font-weight: 600; }
    </style>
@endpush

@section('content')
    <header style="text-align: center; padding: 30px 0 10px;">
        <h1>Práctica 4 · Resumen de los sensores (RCBA)</h1>
        <p>Dos gráficos de dona: estado de los sensores respecto a sus umbrales y su periodicidad.</p>
    </header>

    <section class="graficosRCBA">
        <div class="barraRCBA">
            <button type="button" id="actualizarRCBA">Actualizar</button>
            <p id="estadoRCBA">Cargando...</p>
        </div>

        <div class="rejillaRCBA">
            <div class="cajaRCBA"><canvas id="graficoEstadoRCBA"></canvas></div>
            <div class="cajaRCBA"><canvas id="graficoPeriodicidadRCBA"></canvas></div>
        </div>
    </section>

    {{-- Primero la librería (define Chart) y después nuestro código --}}
    <script src="{{ asset('js/vendor/chart.umd.min.js') }}"></script>
    <script src="{{ asset('js/practica4GraficosRCBA.js') }}"></script>
@endsection
