{{-- Práctica 4, Bloques 2 y 3 — JavaScript: formulario de sensores + AJAX (Adrián, APM)
     Ruta: /practica4/sensoresAPM   ·   Menú: Práctica4 > Sensores APM
     Los datos de los sensores llegan por AJAX desde la API (/api/sensores)
     Las funciones JavaScript están en public/js/practica4SensoresAPM.js --}}
@extends('miPortal.layout')

@push('estilos')
    <style>
        .formSensoresAPM { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 16px; max-width: 760px; margin: 0 auto 40px; }
        .formSensoresAPM label { display: flex; flex-direction: column; gap: 4px; font-weight: 600; }
        .formSensoresAPM input, .formSensoresAPM select, .formSensoresAPM textarea { font: inherit; font-weight: normal; padding: 8px; border: 1px solid var(--border); border-radius: 6px; }
        .formSensoresAPM .anchoAPM { grid-column: 1 / -1; }
        .formSensoresAPM .checkAPM { flex-direction: row; align-items: center; gap: 8px; }
        .botonesAPM { display: flex; flex-wrap: wrap; gap: 10px; }
        .botonesAPM button { font: inherit; padding: 8px 14px; border: none; border-radius: 6px; background: var(--moss); color: #fff; cursor: pointer; }
        .botonesAPM button:disabled { opacity: 0.4; cursor: not-allowed; }
    </style>
@endpush

@section('content')
    <header style="text-align: center; padding: 30px 0 10px;">
        <h1>Práctica 4 · Sensores (APM)</h1>
        <p>Simula las llamadas a la API que guarda un nuevo valor de un sensor.</p>
    </header>

    <form class="formSensoresAPM">
        {{-- Campos del sensor --}}
        <label>sensor_id
            {{-- Empieza vacío: lo rellena el botón cargarSensores con AJAX (bloque 3.1) --}}
            <select id="sensor_id">
                <option value="">-- Pulsa cargarSensores --</option>
            </select>
        </label>
        <label>Descripción
            <input type="text" id="nombre" readonly>
        </label>
        <label>Periodicidad
            <input type="text" id="periodicidad" readonly>
        </label>
        <label>Valor
            <input type="text" id="valor" placeholder="Ej.: 6.5">
        </label>
        <label>Fecha
            <input type="date" id="fecha">
        </label>
        <label>Hora
            <input type="time" id="hora">
        </label>

        {{-- Otros campos --}}
        <label>repetirNveces (1-60)
            <input type="text" id="repetirNveces" value="5">
        </label>
        <label>incrementoValor
            <input type="text" id="incrementoValor" value="0.5">
        </label>
        <label class="checkAPM anchoAPM">
            <input type="checkbox" id="soloLocal" checked> soloLocal (marcado: solo simula · desmarcado: guarda en el servidor)
        </label>

        <textarea id="textarea" class="anchoAPM" rows="10" placeholder="Aquí aparecen las llamadas a la API"></textarea>

        {{-- Botones: type="button" para que no envíen el formulario --}}
        <div class="botonesAPM anchoAPM">
            <button type="button" id="anadir1vez">añadir1vez</button>
            <button type="button" id="anadirNveces">añadirNveces</button>
            <button type="button" id="cargarSensores">cargarSensores</button>
            <button type="button" id="cargarDatosSensor">cargarDatosSensor</button>
            <button type="button" id="borrar">borrar</button>
        </div>
    </form>

    <script src="{{ asset('js/practica4SensoresAPM.js') }}"></script>
@endsection
