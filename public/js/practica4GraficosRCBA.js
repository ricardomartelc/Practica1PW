// =====================================================================
// practica4GraficosRBP.js — Práctica 4, Bloque 4: librerías externas (Rosalinda, RCBA)
// Plantilla: resources/views/practica4/graficosRCBA.blade.php
// Librería: Chart.js (gráficos dentro de un <canvas>)
//
// Pide los sensores a la API (GET /api/sensores) y dibuja dos gráficos de dona:
//   1) Cuántos sensores están dentro de umbral, fuera de umbral o sin lectura
//   2) Cuántos sensores hay de cada periodicidad (minuto, hora, día)
// =====================================================================

const URL_API = window.location.origin + '/api';
const estado = document.getElementById('estadoRCBA');

// ---------- Crear los dos gráficos vacíos ----------
const graficoEstado = new Chart(document.getElementById('graficoEstadoRCBA'), {
    type: 'doughnut',
    data: {
        labels: ['Dentro de umbral', 'Fuera de umbral', 'Sin lectura'],
        datasets: [{ data: [0, 0, 0], backgroundColor: ['#7c9f77', '#b3261e', '#d9d3c5'] }],
    },
    options: { plugins: { title: { display: true, text: 'Estado de los sensores' } } },
});

const graficoPeriodicidad = new Chart(document.getElementById('graficoPeriodicidadRCBA'), {
    type: 'doughnut',
    data: {
        labels: ['minuto', 'hora', 'dia'],
        datasets: [{ data: [0, 0, 0], backgroundColor: ['#2b6cb0', '#3a4a2f', '#c9a227'] }],
    },
    options: { plugins: { title: { display: true, text: 'Periodicidad de las muestras' } } },
});


// ---------- Pedir los sensores y recalcular los gráficos ----------
async function actualizar() {
    estado.textContent = 'Cargando...';
    try {
        const resp = await fetch(URL_API + '/sensores', { headers: { 'Accept': 'application/json' } });
        if (!resp.ok) throw new Error('código HTTP ' + resp.status);
        const sensores = await resp.json();

        // Contadores
        const cuentaEstado = [0, 0, 0];               // dentro, fuera, sin lectura
        const cuentaPeriodo = { minuto: 0, hora: 0, dia: 0 };

        sensores.forEach(s => {
            if (s.valor_actual === null) {
                cuentaEstado[2]++;
            } else {
                const v = Number(s.valor_actual);   // la API manda los decimales como texto
                if (v < Number(s.umbral_min) || v > Number(s.umbral_max)) cuentaEstado[1]++;
                else cuentaEstado[0]++;
            }
            if (s.periodicidad in cuentaPeriodo) cuentaPeriodo[s.periodicidad]++;
        });

        // Meter los datos nuevos y redibujar
        graficoEstado.data.datasets[0].data = cuentaEstado;
        graficoPeriodicidad.data.datasets[0].data = [cuentaPeriodo.minuto, cuentaPeriodo.hora, cuentaPeriodo.dia];
        graficoEstado.update();
        graficoPeriodicidad.update();

        estado.textContent = sensores.length + ' sensores · actualizado a las ' + new Date().toLocaleTimeString();
    } catch (e) {
        estado.textContent = 'Error al cargar los sensores: ' + e.message;
    }
}

document.getElementById('actualizarRCBA').addEventListener('click', actualizar);
actualizar();
