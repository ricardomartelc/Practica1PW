{{-- Práctica 4, Bloque 1 — JavaScript: manejo básico del DOM (Adrián, APM)
     Ruta: /practica4/basicoAPM   ·   Menú: Práctica4 > Básico APM
     Las funciones JavaScript están en public/js/practica4APM.js --}}
@extends('miPortal.layout')

{{-- Estilos solo de esta página (se insertan en el <head> del layout) --}}
@push('estilos')
    <style>
        /* Rejilla como el dibujo del enunciado: izquierda los cuadros, derecha los botones */
        .formAPM { display: grid; grid-template-columns: 1fr 220px; gap: 12px; max-width: 760px; margin: 0 auto 40px; }
        .formAPM input, .formAPM textarea { font: inherit; padding: 8px; border: 1px solid var(--border); border-radius: 6px; }
        .formAPM button { font: inherit; padding: 8px 14px; border: none; border-radius: 6px; background: var(--moss); color: #fff; cursor: pointer; }
        .columnaAPM { display: flex; flex-direction: column; gap: 10px; }
    </style>
@endpush

@section('content')
    <header style="text-align: center; padding: 30px 0 10px;">
        {{-- Elemento propio que cambia boton3: el color de este título --}}
        <h1 id="tituloAPM">Práctica 4 · JavaScript básico (APM)</h1>
        <p>Escribe un texto en text-1 y prueba los tres botones. Para boton3, escribe un color (por ejemplo: red, green o #ff6600).</p>
    </header>

    {{-- Los botones son type="button" para que NO envíen el formulario ni recarguen la página --}}
    <form class="formAPM">
        {{-- Fila 1: text-1 y boton1 --}}
        <input type="text" id="text-1" placeholder="text-1: texto o color">
        <button type="button" id="boton1">Añadir texto</button>

        {{-- Fila 2: textarea y, a su derecha, boton2, text-2 y boton3 --}}
        <textarea id="textarea" rows="10" placeholder="Aquí aparecen los textos añadidos"></textarea>
        <div class="columnaAPM">
            <button type="button" id="boton2">Repetir cada segundo</button>
            <input type="text" id="text-2" placeholder="text-2: segundos (1-60)">
            <button type="button" id="boton3">Cambiar color del título</button>
        </div>
    </form>

    {{-- Fichero JavaScript con todas las funciones. Va al final para que los elementos ya existan --}}
    <script src="{{ asset('js/practica4APM.js') }}"></script>
@endsection
