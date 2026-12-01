// =====================================================================
// practica4RCBA.js — Práctica 4, Bloque 1: manejo básico del DOM (Rosalinda, RCBA)
// Plantilla: resources/views/practica4/basicoRCBA.blade.php
// =====================================================================

// ---------- Elementos de la página que vamos a usar ----------
const texto1 = document.getElementById('text-1');
const areaTexto = document.getElementById('textarea');
const texto2 = document.getElementById('text-2');

// Guarda el timer que está en marcha (null = ninguno)
let temporizador = null;


// ---------- 1.1 boton1: añadir el texto de text-1 al textarea ----------
function anadirTexto() {
    // += pega el texto al final de lo que ya había; '\n' es un salto de línea
    areaTexto.value += texto1.value + '\n';
}


// ---------- 1.2 boton2: validar text-2 y crear un timer ----------
function repetirTexto() {
    const valor = texto2.value.trim();   // trim() quita los espacios de los lados
    const segundos = Number(valor);      // convierte el texto en número ('abc' da NaN)

    // Tiene que ser un número entero entre 1 y 60
    if (valor === '' || !Number.isInteger(segundos) || segundos < 1 || segundos > 60) {
        alert('Error: text-2 debe ser un número entero entre 1 y 60.');
        return;
    }

    // Si ya había un timer en marcha, se para antes de empezar otro
    clearInterval(temporizador);

    let veces = 0;
    // setInterval ejecuta la función cada 1000 ms (1 segundo)
    temporizador = setInterval(function () {
        anadirTexto();
        veces++;
        if (veces === segundos) {
            clearInterval(temporizador);   // al llegar a text-2 veces, se para
            temporizador = null;
        }
    }, 1000);
}


// ---------- 1.3 boton3: cambiar el color de FONDO del textarea al valor de text-1 ----------
// (Adrián cambia el color del título y Ricardo su elementoRMC; aquí se cambia el textarea)
function cambiarFondo() {
    const color = texto1.value.trim();

    // CSS.supports comprueba si el navegador entiende ese color
    if (!CSS.supports('background-color', color)) {
        alert('Error: escribe en text-1 un color válido, por ejemplo pink o #e0f0d8.');
        return;
    }

    areaTexto.style.backgroundColor = color;
}


// ---------- Cada botón ejecuta su función al hacer clic ----------
document.getElementById('boton1').addEventListener('click', anadirTexto);
document.getElementById('boton2').addEventListener('click', repetirTexto);
document.getElementById('boton3').addEventListener('click', cambiarFondo);
