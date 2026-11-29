// =====================================================================
// practica4SensoresAPM.js — Práctica 4, Bloques 2 y 3: formulario de sensores + AJAX (Adrián, APM)
// Plantilla: resources/views/practica4/sensoresAPM.blade.php
//
// APIs usadas (Práctica 3, Bloque 5):
//   GET  /api/sensores               → lista de sensores        (cargarSensores)
//   GET  /api/sensores/{id}          → datos de un sensor       (cargarDatosSensor)
//   POST /api/sensores/{id}/lectura  → guardar un valor nuevo   (añadir, con soloLocal desmarcado)
//
// soloLocal marcado    → los botones añadir solo escriben la URL en el textarea (bloque 2)
// soloLocal desmarcado → los botones añadir guardan de verdad en el servidor (bloque 3)
// =====================================================================

// ---------- Elementos de la página ----------
const selectSensor = document.getElementById('sensor_id');
const campoNombre = document.getElementById('nombre');
const campoPeriodicidad = document.getElementById('periodicidad');
const campoValor = document.getElementById('valor');
const campoFecha = document.getElementById('fecha');
const campoHora = document.getElementById('hora');
const campoRepetir = document.getElementById('repetirNveces');
const campoIncremento = document.getElementById('incrementoValor');
const checkSoloLocal = document.getElementById('soloLocal');
const areaTexto = document.getElementById('textarea');
const botonCargarDatos = document.getElementById('cargarDatosSensor');

// Dirección base de la API: http://pweb26.test/api
const API = window.location.origin + '/api';

// Timer de añadirNveces (null = ninguno en marcha)
let temporizador = null;


// ---------- Botones según soloLocal ----------
// cargarDatosSensor pide datos al servidor, así que solo funciona con soloLocal desmarcado
function actualizarBotones() {
    botonCargarDatos.disabled = checkSoloLocal.checked;
}


// ---------- Al elegir un sensor, rellenar descripción y periodicidad ----------
function mostrarDatosSensor() {
    // La opción elegida guarda los datos en sus atributos data-*
    const opcion = selectSensor.options[selectSensor.selectedIndex];
    campoNombre.value = opcion.dataset.nombre || '';
    campoPeriodicidad.value = opcion.dataset.periodicidad || '';
}


// ---------- Poner la fecha y la hora actuales ----------
function ponerFechaHoraActual() {
    const ahora = new Date();
    // padStart pone un 0 delante si hace falta: 9 -> '09'
    const dosCifras = (numero) => String(numero).padStart(2, '0');
    // El campo fecha espera 'año-mes-día'; getMonth() empieza en 0 (enero), por eso + 1
    campoFecha.value = ahora.getFullYear() + '-' + dosCifras(ahora.getMonth() + 1) + '-' + dosCifras(ahora.getDate());
    campoHora.value = dosCifras(ahora.getHours()) + ':' + dosCifras(ahora.getMinutes());
}


// ---------- Escribir una línea en el textarea ----------
function escribir(texto) {
    areaTexto.value += texto + '\n';
    areaTexto.scrollTop = areaTexto.scrollHeight;   // baja para ver la última línea
}


// ---------- Comprobar los datos antes de añadir ----------
// Devuelve true si el sensor y el valor son correctos
function datosValidos() {
    if (selectSensor.value === '') {
        alert('Error: elige un sensor (pulsa antes cargarSensores).');
        return false;
    }
    if (campoValor.value.trim() === '' || isNaN(Number(campoValor.value))) {
        alert('Error: el valor debe ser un número (usa punto para los decimales).');
        return false;
    }
    return true;
}


// ---------- AJAX: pedir algo a la API y devolver el JSON ----------
// fetch hace la petición sin recargar la página; await espera la respuesta
async function pedirApi(url, metodo) {
    const respuesta = await fetch(url, {
        method: metodo,
        headers: { 'Accept': 'application/json' },   // queremos la respuesta en JSON
    });
    if (!respuesta.ok) {
        // 404, 422, 500...: se lanza un error que recoge el catch de quien llama
        throw new Error('el servidor respondió con el código ' + respuesta.status);
    }
    return respuesta.json();
}


// ---------- Guardar un valor (o solo simularlo si soloLocal está marcado) ----------
async function enviarValor(valor) {
    const url = API + '/sensores/' + selectSensor.value + '/lectura?valor=' + valor;

    if (checkSoloLocal.checked) {
        // Bloque 2: solo se escribe la llamada que se haría
        escribir('POST ' + url);
        return;
    }

    // Bloque 3.2: se llama de verdad a la API y se escribe lo guardado como traza
    try {
        const datos = await pedirApi(url, 'POST');
        escribir('✔ Guardado en ' + datos.sensor + ': valor ' + datos.valor + (datos.alerta ? '  ⚠ ALERTA: fuera de umbral' : ''));
    } catch (error) {
        clearInterval(temporizador);   // si falla, no se sigue repitiendo
        escribir('✘ Error al guardar: ' + error.message);
        alert('No se pudo guardar el valor: ' + error.message);
    }
}


// ---------- añadir1vez: un valor (como boton1 del bloque 1) ----------
function anadir1vez() {
    if (!datosValidos()) return;
    enviarValor(Number(campoValor.value));
}


// ---------- añadirNveces: N valores, uno por segundo (como boton2 del bloque 1) ----------
function anadirNveces() {
    if (!datosValidos()) return;

    const n = Number(campoRepetir.value);
    if (!Number.isInteger(n) || n < 1 || n > 60) {
        alert('Error: repetirNveces debe ser un número entero entre 1 y 60.');
        return;
    }

    const incremento = Number(campoIncremento.value);
    if (campoIncremento.value.trim() === '' || isNaN(incremento)) {
        alert('Error: incrementoValor debe ser un número.');
        return;
    }

    clearInterval(temporizador);   // si había otro en marcha, se para

    let valor = Number(campoValor.value);
    let veces = 0;
    temporizador = setInterval(function () {
        enviarValor(valor);
        // Cada vez el valor sube el incremento; toFixed(2) evita decimales raros como 6.999999
        valor = Number((valor + incremento).toFixed(2));
        veces++;
        if (veces === n) {
            clearInterval(temporizador);
            temporizador = null;
        }
    }, 1000);
}


// ---------- 3.1 cargarSensores: rellenar el desplegable con los sensores del servidor ----------
async function cargarSensores() {
    try {
        const sensores = await pedirApi(API + '/sensores', 'GET');

        // Deja solo la primera opción y cambia su texto
        selectSensor.length = 1;
        selectSensor.options[0].textContent = '-- Elige un sensor --';

        // Un <option> por cada sensor recibido
        for (const sensor of sensores) {
            const opcion = document.createElement('option');
            opcion.value = sensor.id;
            opcion.textContent = sensor.id + ' — ' + sensor.codigo_dispositivo;
            opcion.dataset.nombre = sensor.codigo_dispositivo + ' · ' + sensor.tipo + ' · puesto ' + sensor.vendedor_id;
            opcion.dataset.periodicidad = sensor.periodicidad;
            selectSensor.appendChild(opcion);
        }

        mostrarDatosSensor();
        escribir('✔ ' + sensores.length + ' sensores cargados del servidor (GET ' + API + '/sensores)');
    } catch (error) {
        escribir('✘ Error al cargar los sensores: ' + error.message);
        alert('No se pudieron cargar los sensores: ' + error.message);
    }
}


// ---------- 3.3 cargarDatosSensor: borrar el textarea y mostrar los datos guardados del sensor ----------
async function cargarDatosSensor() {
    if (checkSoloLocal.checked) return;   // solo con soloLocal desmarcado
    if (selectSensor.value === '') {
        alert('Error: elige un sensor (pulsa antes cargarSensores).');
        return;
    }

    areaTexto.value = '';
    try {
        const sensor = await pedirApi(API + '/sensores/' + selectSensor.value, 'GET');

        escribir('Datos del sensor ' + sensor.codigo_dispositivo + ' guardados en el servidor:');
        // Una línea por cada dato: "campo: valor"
        for (const campo in sensor) {
            escribir('  ' + campo + ': ' + (sensor[campo] ?? '(sin dato)'));
        }
    } catch (error) {
        escribir('✘ Error al cargar los datos: ' + error.message);
        alert('No se pudieron cargar los datos del sensor: ' + error.message);
    }
}


// ---------- borrar: vacía el textarea ----------
function borrar() {
    clearInterval(temporizador);
    temporizador = null;
    areaTexto.value = '';
}


// ---------- Unir cada elemento con su función ----------
checkSoloLocal.addEventListener('change', actualizarBotones);
selectSensor.addEventListener('change', mostrarDatosSensor);
document.getElementById('anadir1vez').addEventListener('click', anadir1vez);
document.getElementById('anadirNveces').addEventListener('click', anadirNveces);
document.getElementById('cargarSensores').addEventListener('click', cargarSensores);
botonCargarDatos.addEventListener('click', cargarDatosSensor);
document.getElementById('borrar').addEventListener('click', borrar);

// Estado inicial al abrir la página
actualizarBotones();
ponerFechaHoraActual();
