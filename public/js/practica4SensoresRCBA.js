// =====================================================================
// practica4SensoresRCBA.js — Práctica 4, Bloques 2 y 3: formulario de sensores + AJAX (Rosalinda, RCBA)
// Plantilla: resources/views/practica4/sensoresRCBA.blade.php
//
// APIs de la Práctica 3 (routes/api.php):
//   GET  /api/sensores                       → lista de sensores      (cargarSensores)
//   GET  /api/sensores/{id}                  → datos de un sensor     (cargarDatosSensor)
//   POST /api/sensores/{id}/lectura?valor=X  → guardar un valor nuevo (añadir1vez / añadirNveces)
//
// soloLocal marcado    → bloque 2: solo se escribe en el textarea la URL que se llamaría
// soloLocal desmarcado → bloque 3: se llama de verdad a la API con AJAX (fetch)
// =====================================================================

// ---------- Elementos del formulario ----------
const sensorId      = document.getElementById('sensor_id');
const descripcion   = document.getElementById('descripcion');
const periodicidad  = document.getElementById('periodicidad');
const fecha         = document.getElementById('fecha');
const hora          = document.getElementById('hora');
const valor         = document.getElementById('valor');
const repetirNveces = document.getElementById('repetirNveces');
const incremento    = document.getElementById('incrementoValor');
const soloLocal     = document.getElementById('soloLocal');
const textarea      = document.getElementById('textarea');

const btnAnadir1      = document.getElementById('anadir1vez');
const btnAnadirN      = document.getElementById('anadirNveces');
const btnCargarSens   = document.getElementById('cargarSensores');
const btnCargarDatos  = document.getElementById('cargarDatosSensor');
const btnBorrar       = document.getElementById('borrar');

// http://pweb26.test/api
const URL_API = window.location.origin + '/api';

// Lista de sensores recibida del servidor (para rellenar descripción y periodicidad)
let listaSensores = [];

// Timer de añadirNveces
let timerRBP = null;


// ---------- Habilitar / deshabilitar botones según soloLocal ----------
// Bloque 2: con soloLocal marcado se pueden usar los botones locales.
// Bloque 3.3: cargarDatosSensor solo funciona con soloLocal DESMARCADO.
function estadoBotones() {
    btnCargarDatos.disabled = soloLocal.checked;
}


// ---------- Fecha y hora actuales en los campos ----------
function fechaHoraActual() {
    const d = new Date();
    const dos = n => (n < 10 ? '0' : '') + n;
    fecha.value = d.getFullYear() + '-' + dos(d.getMonth() + 1) + '-' + dos(d.getDate());
    hora.value  = dos(d.getHours()) + ':' + dos(d.getMinutes()) + ':' + dos(d.getSeconds());
}


// ---------- Añadir una línea al textarea ----------
function linea(texto) {
    textarea.value += texto + '\n';
    textarea.scrollTop = textarea.scrollHeight;
}


// ---------- Al cambiar de sensor: descripción y periodicidad ----------
function sensorElegido() {
    const s = listaSensores.find(x => String(x.id) === sensorId.value);
    descripcion.value  = s ? s.codigo_dispositivo + ' (' + s.tipo + ')' : '';
    periodicidad.value = s ? s.periodicidad : '';
}


// ---------- Comprobar sensor y valor ----------
function comprobarDatos() {
    if (sensorId.value === '') {
        alert('Error: primero pulsa cargarSensores y elige un sensor.');
        return false;
    }
    if (valor.value.trim() === '' || isNaN(valor.value)) {
        alert('Error: el valor tiene que ser un número (decimales con punto).');
        return false;
    }
    return true;
}


// ---------- URL completa de la API para guardar un valor ----------
function urlLectura(v) {
    return URL_API + '/sensores/' + sensorId.value + '/lectura?valor=' + v;
}


// ---------- Guardar un valor: simulado (soloLocal) o real (AJAX) ----------
async function guardarValor(v) {
    fechaHoraActual();
    const url = urlLectura(v);

    // Bloque 2: solo simular la llamada, una línea por valor
    if (soloLocal.checked) {
        linea('[' + fecha.value + ' ' + hora.value + '] POST ' + url);
        return;
    }

    // Bloque 3.2: llamada real al servidor con fetch (AJAX)
    try {
        const resp = await fetch(url, { method: 'POST', headers: { 'Accept': 'application/json' } });
        if (!resp.ok) throw new Error('código HTTP ' + resp.status);
        const json = await resp.json();
        linea('[' + fecha.value + ' ' + hora.value + '] INSERTADO ' + json.sensor + ' = ' + json.valor
              + (json.alerta ? '  (¡fuera de umbral!)' : ''));
    } catch (e) {
        clearInterval(timerRBP);
        linea('ERROR al guardar: ' + e.message);
    }
}


// ---------- añadir1vez ----------
function anadir1vez() {
    if (comprobarDatos()) guardarValor(Number(valor.value));
}


// ---------- añadirNveces: N valores, uno por segundo, sumando incrementoValor ----------
function anadirNveces() {
    if (!comprobarDatos()) return;

    const n = Number(repetirNveces.value);
    const inc = Number(incremento.value);
    if (!Number.isInteger(n) || n < 1 || n > 60) {
        alert('Error: repetirNveces debe ser un entero entre 1 y 60.');
        return;
    }
    if (incremento.value.trim() === '' || isNaN(inc)) {
        alert('Error: incrementoValor debe ser un número.');
        return;
    }

    clearInterval(timerRBP);
    let actual = Number(valor.value);
    let hechas = 0;

    timerRBP = setInterval(() => {
        guardarValor(actual);
        actual = Math.round((actual + inc) * 100) / 100;   // 2 decimales
        hechas++;
        if (hechas >= n) {
            clearInterval(timerRBP);
            timerRBP = null;
        }
    }, 1000);
}


// ---------- 3.1 cargarSensores: inicializar el formulario con los sensores de la BD ----------
async function cargarSensores() {
    try {
        const resp = await fetch(URL_API + '/sensores', { headers: { 'Accept': 'application/json' } });
        if (!resp.ok) throw new Error('código HTTP ' + resp.status);
        listaSensores = await resp.json();

        // Vaciar el select y crear una opción por sensor
        sensorId.innerHTML = '';
        listaSensores.forEach(s => {
            const op = document.createElement('option');
            op.value = s.id;
            op.textContent = s.id + ' - ' + s.codigo_dispositivo;
            sensorId.appendChild(op);
        });

        // Valor inicial: el valor actual del primer sensor
        if (listaSensores.length > 0 && listaSensores[0].valor_actual !== null) {
            valor.value = Number(listaSensores[0].valor_actual);
        }
        sensorElegido();
        fechaHoraActual();
        linea('Cargados ' + listaSensores.length + ' sensores (GET ' + URL_API + '/sensores)');
    } catch (e) {
        linea('ERROR al cargar sensores: ' + e.message);
        alert('No se pudieron cargar los sensores.');
    }
}


// ---------- 3.3 cargarDatosSensor: borrar textarea y mostrar lo guardado del sensor ----------
async function cargarDatosSensor() {
    if (soloLocal.checked) return;
    if (sensorId.value === '') {
        alert('Error: primero pulsa cargarSensores y elige un sensor.');
        return;
    }

    textarea.value = '';
    try {
        const resp = await fetch(URL_API + '/sensores/' + sensorId.value, { headers: { 'Accept': 'application/json' } });
        if (!resp.ok) throw new Error('código HTTP ' + resp.status);
        const s = await resp.json();

        linea('Datos almacenados del sensor ' + s.id + ':');
        Object.entries(s).forEach(([campo, dato]) => linea('  ' + campo + ' = ' + (dato ?? '-')));
    } catch (e) {
        linea('ERROR al cargar los datos: ' + e.message);
    }
}


// ---------- borrar ----------
function borrar() {
    clearInterval(timerRBP);
    timerRBP = null;
    textarea.value = '';
}


// ---------- Eventos ----------
soloLocal.addEventListener('change', estadoBotones);
sensorId.addEventListener('change', sensorElegido);
btnAnadir1.addEventListener('click', anadir1vez);
btnAnadirN.addEventListener('click', anadirNveces);
btnCargarSens.addEventListener('click', cargarSensores);
btnCargarDatos.addEventListener('click', cargarDatosSensor);
btnBorrar.addEventListener('click', borrar);

// Estado inicial
estadoBotones();
fechaHoraActual();
