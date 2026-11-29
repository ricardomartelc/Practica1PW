// =====================================================================
// practica4GraficosAPM.js — Práctica 4, Bloque 4: librerías externas (Adrián, APM)
// Plantilla: resources/views/practica4/graficosAPM.blade.php
// Librería: Chart.js (crea gráficos dentro de un <canvas>)
//
// Monitor en directo: cada 2 segundos pide a la API el valor del sensor
// elegido y lo añade como un punto nuevo en un gráfico de líneas.
// =====================================================================

// ---------- Elementos de la página ----------
const selectSensor = document.getElementById('sensorAPM');
const textoEstado = document.getElementById('estadoAPM');

const API = window.location.origin + '/api';
const MAX_PUNTOS = 30;   // como mucho se ven los 30 últimos puntos

// Timer que pregunta a la API (null = parado)
let temporizador = null;


// ---------- Crear el gráfico vacío con Chart.js ----------
// new Chart(canvas, configuración) dibuja el gráfico dentro del <canvas>
const grafico = new Chart(document.getElementById('graficoAPM'), {
    type: 'line',   // gráfico de líneas
    data: {
        labels: [],   // eje X: la hora de cada punto
        datasets: [
            { label: 'Valor', data: [], borderColor: '#3a4a2f', backgroundColor: '#3a4a2f', tension: 0.3 },
            { label: 'Umbral mínimo', data: [], borderColor: '#2b6cb0', borderDash: [6, 6], pointRadius: 0 },
            { label: 'Umbral máximo', data: [], borderColor: '#b3261e', borderDash: [6, 6], pointRadius: 0 },
        ],
    },
    options: {
        animation: false,
        plugins: { title: { display: true, text: 'Ningún sensor elegido' } },   // título encima del gráfico
        scales: { y: { title: { display: true, text: 'Valor del sensor' } } },
    },
});


// ---------- AJAX: pedir algo a la API y devolver el JSON ----------
async function pedirApi(url) {
    const respuesta = await fetch(url, { headers: { 'Accept': 'application/json' } });
    if (!respuesta.ok) {
        throw new Error('el servidor respondió con el código ' + respuesta.status);
    }
    return respuesta.json();
}


// ---------- Rellenar el desplegable con los sensores (al abrir la página) ----------
async function cargarSensores() {
    try {
        const sensores = await pedirApi(API + '/sensores');
        selectSensor.options[0].textContent = '-- Elige un sensor --';
        for (const sensor of sensores) {
            const opcion = document.createElement('option');
            opcion.value = sensor.id;
            opcion.textContent = sensor.codigo_dispositivo + ' (' + sensor.tipo + ')';
            selectSensor.appendChild(opcion);
        }
    } catch (error) {
        selectSensor.options[0].textContent = 'Error al cargar los sensores';
        textoEstado.textContent = 'Error: ' + error.message;
    }
}


// ---------- Pedir el valor actual del sensor y añadir un punto ----------
async function anadirPunto() {
    try {
        const sensor = await pedirApi(API + '/sensores/' + selectSensor.value);

        // Hora actual como etiqueta del eje X, por ejemplo 18:30:05
        grafico.data.labels.push(new Date().toLocaleTimeString());
        // Number(): la API manda los decimales como texto ("6.50")
        grafico.data.datasets[0].data.push(Number(sensor.valor_actual));
        grafico.data.datasets[1].data.push(Number(sensor.umbral_min));
        grafico.data.datasets[2].data.push(Number(sensor.umbral_max));

        // Si hay más de MAX_PUNTOS, se quita el más antiguo (shift quita el primero)
        if (grafico.data.labels.length > MAX_PUNTOS) {
            grafico.data.labels.shift();
            for (const serie of grafico.data.datasets) serie.data.shift();
        }

        grafico.update();   // vuelve a dibujar el gráfico con los datos nuevos
        textoEstado.textContent = 'En marcha · último valor: ' + sensor.valor_actual;
    } catch (error) {
        parar();
        textoEstado.textContent = 'Error: ' + error.message;
    }
}


// ---------- Empezar: vaciar el gráfico y preguntar cada 2 segundos ----------
function empezar() {
    if (selectSensor.value === '') {
        alert('Error: elige un sensor.');
        return;
    }
    parar();

    // Vaciar los datos anteriores
    grafico.data.labels = [];
    for (const serie of grafico.data.datasets) serie.data = [];
    grafico.options.plugins.title.text = selectSensor.options[selectSensor.selectedIndex].textContent;

    anadirPunto();                                   // un punto nada más empezar
    temporizador = setInterval(anadirPunto, 2000);   // y luego uno cada 2 segundos
}


// ---------- Parar el timer ----------
function parar() {
    clearInterval(temporizador);
    temporizador = null;
    textoEstado.textContent = 'Parado';
}


// ---------- Unir cada botón con su función ----------
document.getElementById('empezarAPM').addEventListener('click', empezar);
document.getElementById('pararAPM').addEventListener('click', parar);
selectSensor.addEventListener('change', parar);   // al cambiar de sensor, se para

cargarSensores();
