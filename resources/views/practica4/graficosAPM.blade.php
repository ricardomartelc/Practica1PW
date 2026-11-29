{{-- Práctica 4, Bloque 4 — JavaScript: librerías externas / gráficos (Adrián, APM)
     Ruta: /practica4/graficosAPM   ·   Menú: Práctica4 > Gráficos APM
     Librería: Chart.js 4.4.1 (la misma copia local del grupo: public/js/vendor/chart.umd.min.js)
     Nuestro código: public/js/practica4GraficosAPM.js --}}
@extends('miPortal.layout')

@push('estilos')
    <style>
        .graficosAPM { max-width: 820px; margin: 0 auto 40px; }
        .barraAPM { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 10px; }
        .barraAPM select { font: inherit; padding: 8px; border: 1px solid var(--border); border-radius: 6px; }
        .barraAPM button { font: inherit; padding: 8px 14px; border: none; border-radius: 6px; background: var(--moss); color: #fff; cursor: pointer; }
        #estadoAPM { margin: 0; font-weight: 600; }
        .cajaGraficoAPM { border: 1px solid var(--border); border-radius: 8px; padding: 12px; margin-top: 18px; }
        .infoAPM { font-size: 0.9rem; color: var(--muted); }
    </style>
@endpush

@section('content')
    <header style="text-align: center; padding: 30px 0 10px;">
        <h1>Práctica 4 · Monitor de un sensor en directo (APM)</h1>
        <p>Gráfico de líneas que pregunta a la API cada 2 segundos y dibuja el valor del sensor.</p>
    </header>

    <section class="graficosAPM">
        <p class="infoAPM">
            Elige un sensor y pulsa <b>Empezar</b>. Cada 2 segundos se pide <code>GET /api/sensores/{id}</code>
            y se añade un punto. Las líneas discontinuas son los umbrales mínimo y máximo.
            Truco: abre <b>Sensores APM</b> en otra pestaña, desmarca soloLocal y añade valores: los verás aparecer aquí.
        </p>

        <div class="barraAPM">
            <select id="sensorAPM">
                <option value="">Cargando sensores...</option>
            </select>
            <button type="button" id="empezarAPM">Empezar</button>
            <button type="button" id="pararAPM">Parar</button>
            <p id="estadoAPM">Parado</p>
        </div>

        <div class="cajaGraficoAPM">
            <canvas id="graficoAPM"></canvas>
        </div>
    </section>

    {{-- Primero la librería (define Chart) y después nuestro código, que la usa --}}
    <script src="{{ asset('js/vendor/chart.umd.min.js') }}"></script>
    <script src="{{ asset('js/practica4GraficosAPM.js') }}"></script>
@endsection
