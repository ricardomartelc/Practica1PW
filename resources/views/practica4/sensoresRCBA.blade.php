{{-- Práctica 4, Bloques 2 y 3 — JavaScript: formulario de sensores + AJAX (Rosalinda, RCBA)
     Ruta: /practica4/sensoresRCBA   ·   Menú: Práctica4 > Sensores RCBA
     Los sensores llegan por AJAX desde la API (/api/sensores) al pulsar cargarSensores
     Las funciones JavaScript están en public/js/practica4SensoresRCBA.js --}}
@extends('miPortal.layout')

@push('estilos')
    <style>
        .formSensoresRCBA { max-width: 780px; margin: 0 auto 40px; display: flex; flex-direction: column; gap: 14px; }
        .formSensoresRCBA fieldset { border: 1px solid var(--border); border-radius: 8px; padding: 12px 16px; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px 14px; }
        .formSensoresRCBA legend { font-weight: 700; padding: 0 6px; }
        .formSensoresRCBA label { display: flex; flex-direction: column; gap: 4px; font-weight: 600; }
        .formSensoresRCBA input, .formSensoresRCBA select, .formSensoresRCBA textarea { font: inherit; font-weight: normal; padding: 8px; border: 1px solid var(--border); border-radius: 6px; }
        .formSensoresRCBA .checkRCBA { flex-direction: row; align-items: center; gap: 8px; grid-column: 1 / -1; }
        .botonesRBP { display: flex; flex-wrap: wrap; gap: 10px; }
        .botonesRBP button { font: inherit; padding: 8px 14px; border: none; border-radius: 6px; background: var(--moss); color: #fff; cursor: pointer; }
        .botonesRBP button:disabled { opacity: 0.4; cursor: not-allowed; }
        #textarea { font-family: monospace; font-size: 0.9rem; }
    </style>
@endpush

@section('content')
    <header style="text-align: center; padding: 30px 0 10px;">
        <h1>Práctica 4 · Sensores (RCBA)</h1>
        <p>Con <b>soloLocal</b> marcado se simulan las llamadas a la API; desmarcado, se guardan en el servidor.</p>
    </header>

    <form class="formSensoresRCBA" id="formSensoresRCBA">
        {{-- Campos/atributos del sensor --}}
        <fieldset>
            <legend>Sensor</legend>
            <label>sensor_id
                {{-- Lo rellena cargarSensores con AJAX (bloque 3.1) --}}
                <select id="sensor_id">
                    <option value="">-- Pulsa cargarSensores --</option>
                </select>
            </label>
            <label>Descripción
                <input type="text" id="descripcion" readonly>
            </label>
            <label>Periodicidad
                <input type="text" id="periodicidad" readonly>
            </label>
            <label>Fecha
                <input type="date" id="fecha">
            </label>
            <label>Hora
                <input type="time" id="hora">
            </label>
            <label>Valor
                <input type="text" id="valor" placeholder="Ej.: 21.5">
            </label>
        </fieldset>

        {{-- Otros campos --}}
        <fieldset>
            <legend>Opciones</legend>
            <label>repetirNveces (1-60)
                <input type="text" id="repetirNveces" value="3">
            </label>
            <label>incrementoValor
                <input type="text" id="incrementoValor" value="1">
            </label>
            <span></span>
            <label class="checkRBP">
                <input type="checkbox" id="soloLocal" checked> soloLocal
            </label>
        </fieldset>

        <textarea id="textarea" rows="12" placeholder="Aquí aparecen las llamadas a la API"></textarea>

        {{-- Botones: type="button" para que no envíen el formulario --}}
        <div class="botonesRBP">
            <button type="button" id="anadir1vez">añadir1vez</button>
            <button type="button" id="anadirNveces">añadirNveces</button>
            <button type="button" id="cargarSensores">cargarSensores</button>
            <button type="button" id="cargarDatosSensor">cargarDatosSensor</button>
            <button type="button" id="borrar">borrar</button>
        </div>
    </form>

    <script src="{{ asset('js/practica4SensoresRCBA.js') }}"></script>
@endsection
