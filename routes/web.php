<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\GestionPuestoController;
use App\Http\Controllers\MuroController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProductorController;
use App\Http\Controllers\VendedorController;
use App\Http\Middleware\ClienteLogueado;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Ruta raíz por defecto
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Bloque 3, apartado 3.2 — Rutas públicas de los miembros del grupo
| http://pweb26.test/Ricardo, /Rosalinda, /Adrian
|--------------------------------------------------------------------------
*/
Route::get('/Ricardo', function () {
    return redirect('RicardoPublico.html');
});

Route::get('/Rosalinda', function () {
    return redirect('RosalindaPublico.html');
});

Route::get('/Adrian', function () {
    return redirect('AdrianPublico.html');
});

/*
|--------------------------------------------------------------------------
| Bloque 3, apartado 3.3 — Rutas privadas
| Los archivos viven en /practica, FUERA de public, por lo que no son
| accesibles directamente por URL; esta ruta los sirve a través de Laravel.
| http://pweb26.test/RicardoPrivado, /RosalindaPrivado, /AdrianPrivado
|--------------------------------------------------------------------------
*/
Route::get('/RicardoPrivado', function () {
    $path = base_path('practica/RicardoPrivado.html');
    if (!file_exists($path)) {
        abort(404, 'Archivo no encontrado.');
    }
    return response()->file($path);
});

Route::get('/RosalindaPrivado', function () {
    $path = base_path('practica/RosalindaPrivado.html');
    if (!file_exists($path)) {
        abort(404, 'Archivo no encontrado.');
    }
    return response()->file($path);
});

Route::get('/AdrianPrivado', function () {
    $path = base_path('practica/AdrianPrivado.html');
    if (!file_exists($path)) {
        abort(404, 'Archivo no encontrado.');
    }
    return response()->file($path);
});

/*
|--------------------------------------------------------------------------
| Bloque 4, apartado 4.2 — Ruta con parámetro + plantilla paginaPersonal_Grupo4
| http://pweb26.test/paginaPersonal/Ricardo (también Rosalinda, Adrian...)
|--------------------------------------------------------------------------
*/
Route::get('/paginaPersonal/{nombre}', function ($nombre) {
    $path = base_path("practica/{$nombre}Privado.html");

    if (!file_exists($path)) {
        abort(404, 'Página privada no encontrada.');
    }

    $html = file_get_contents($path);

    if (preg_match('/<body[^>]*>(.*?)<\/body>/s', $html, $matches)) {
        $contenido = $matches[1];
        $contenido = preg_replace('/<nav\b[^>]*>(.*?)<\/nav>/is', '', $contenido);
    } else {
        $contenido = $html;
    }

    return view('paginaPersonal_Grupo4', [
        'nombre' => $nombre,
        'contenido' => $contenido,
    ]);
});

/*
|--------------------------------------------------------------------------
| Bloque 4, apartado 4.3 — Ruta y plantilla para el grupo
| http://pweb26.test/elGrupo
|--------------------------------------------------------------------------
*/
Route::get('/elGrupo', function () {
    return view('elGrupo');
});

/*
|--------------------------------------------------------------------------
| Bloque 5, apartado 5.2 — Home del portal global del curso
| http://pweb26.test/miPortal y http://pweb26.test/miPortal/home
|--------------------------------------------------------------------------
*/
Route::get('/miPortal', function () {
    return view('miPortal.home');
});

Route::get('/miPortal/home', function () {
    return view('miPortal.home');
});

/*
|--------------------------------------------------------------------------
| Bloque 5, apartado 5.3 — Resto de opciones del menú del portal: Acerca de
| http://pweb26.test/miPortal/acerca
|--------------------------------------------------------------------------
*/
Route::get('/miPortal/acerca', function () {
    return view('miPortal.acerca');
});

/*
|--------------------------------------------------------------------------
| Práctica 3, Bloque 4 — Catálogo de productos (ProductoController)
| http://pweb26.test/productos               → lista de productos
| http://pweb26.test/productos/{producto}    → ficha de un producto
|--------------------------------------------------------------------------
*/
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/productos/{producto}', [ProductoController::class, 'show'])->name('productos.show');

/*
|--------------------------------------------------------------------------
| Práctica 3, Bloque 4 — Puestos (VendedorController)
| http://pweb26.test/puestos               → lista de puestos
| http://pweb26.test/puestos/{vendedor}    → página de un puesto con sus productos
|--------------------------------------------------------------------------
*/
Route::get('/puestos', [VendedorController::class, 'index'])->name('puestos.index');
Route::get('/puestos/{vendedor}', [VendedorController::class, 'show'])->name('puestos.show');

/*
|--------------------------------------------------------------------------
| Práctica 3, Bloque 4 — Productores (ProductorController)
| http://pweb26.test/productores               → lista de productores
| http://pweb26.test/productores/{productor}   → ficha de un productor
|--------------------------------------------------------------------------
*/
Route::get('/productores', [ProductorController::class, 'index'])->name('productores.index');
Route::get('/productores/{productor}', [ProductorController::class, 'show'])->name('productores.show');

/*
|--------------------------------------------------------------------------
| Práctica 3, Bloque 4 — Caso de uso 4: gestión de los productos de un puesto
| (GestionPuestoController, tabla tienda_vendedores)
| GET    /puestos/{vendedor}/gestion                     → lista + formulario de añadir
| POST   /puestos/{vendedor}/gestion                     → añadir producto
| GET    /puestos/{vendedor}/gestion/{producto}/editar   → formulario de editar
| PUT    /puestos/{vendedor}/gestion/{producto}          → guardar cambios
| DELETE /puestos/{vendedor}/gestion/{producto}          → quitar del puesto
|--------------------------------------------------------------------------
*/
Route::get('/puestos/{vendedor}/gestion', [GestionPuestoController::class, 'index'])->name('gestion.index');
Route::post('/puestos/{vendedor}/gestion', [GestionPuestoController::class, 'store'])->name('gestion.store');
Route::get('/puestos/{vendedor}/gestion/{producto}/editar', [GestionPuestoController::class, 'edit'])->name('gestion.edit');
Route::put('/puestos/{vendedor}/gestion/{producto}', [GestionPuestoController::class, 'update'])->name('gestion.update');
Route::delete('/puestos/{vendedor}/gestion/{producto}', [GestionPuestoController::class, 'destroy'])->name('gestion.destroy');

/*
|--------------------------------------------------------------------------
| Práctica 4, Bloque 1 — JavaScript: manejo básico del DOM (Ricardo, RMC)
| http://pweb26.test/practica4/basicoRMC
| Menú: Práctica4 > Básico RMC
|--------------------------------------------------------------------------
*/
Route::get('/practica4/basicoRMC', function () {
    return view('practica4.basicoRMC');
})->name('practica4.basicoRMC');

/*
|--------------------------------------------------------------------------
| Práctica 4, Bloque 2 — JavaScript: manejo de formularios / sensores (Ricardo, RMC)
| http://pweb26.test/practica4/sensoresRMC
| Menú: Práctica4 > Sensores RMC
|--------------------------------------------------------------------------
*/
Route::get('/practica4/sensoresRMC', function () {
    $sensores = \App\Models\Sensor::with('vendedor')->orderBy('id')->get();
    return view('practica4.sensoresRMC', ['sensores' => $sensores]);
})->name('practica4.sensoresRMC');

/*
|--------------------------------------------------------------------------
| Práctica 4, Bloque 4 — JavaScript: librerías externas / gráficos (Ricardo, RMC)
| http://pweb26.test/practica4/graficosRMC
| Menú: Práctica4 > Gráficos RMC
|--------------------------------------------------------------------------
*/
Route::get('/practica4/graficosRMC', function () {
    return view('practica4.graficosRMC');
})->name('practica4.graficosRMC');

/*
|--------------------------------------------------------------------------
| Práctica 4, Bloque 1 — JavaScript: manejo básico del DOM (Adrián, APM)
| http://pweb26.test/practica4/basicoAPM
| Menú: Práctica4 > Básico APM
|--------------------------------------------------------------------------
*/
Route::get('/practica4/basicoAPM', function () {
    return view('practica4.basicoAPM');
})->name('practica4.basicoAPM');

/*
|--------------------------------------------------------------------------
| Práctica 4, Bloques 2 y 3 — JavaScript: formulario de sensores + AJAX (Adrián, APM)
| http://pweb26.test/practica4/sensoresAPM
| Menú: Práctica4 > Sensores APM
| Los sensores no se pasan a la vista: los pide el JavaScript a la API
|--------------------------------------------------------------------------
*/
Route::get('/practica4/sensoresAPM', function () {
    return view('practica4.sensoresAPM');
})->name('practica4.sensoresAPM');

/*
|--------------------------------------------------------------------------
| Práctica 4, Bloque 4 — JavaScript: librerías externas / gráficos (Adrián, APM)
| http://pweb26.test/practica4/graficosAPM
| Menú: Práctica4 > Gráficos APM
|--------------------------------------------------------------------------
*/
Route::get('/practica4/graficosAPM', function () {
    return view('practica4.graficosAPM');
})->name('practica4.graficosAPM');


/*
|--------------------------------------------------------------------------
| Práctica 4, Bloque 1 — JavaScript: manejo básico del DOM (Rosalinda, RCBA)
| http://pweb26.test/practica4/basicoRCBA
| Menú: Práctica4 > Básico RCBA
|--------------------------------------------------------------------------
*/
Route::get('/practica4/basicoRCBA', function () {
    return view('practica4.basicoRCBA');
})->name('practica4.basicoRCBA');

/*
|--------------------------------------------------------------------------
| Práctica 4, Bloque 2 — JavaScript: manejo de formularios / sensores (Rosalinda, RCBA)
| http://pweb26.test/practica4/sensoresRCBA
| Menú: Práctica4 > Sensores RCBA
|--------------------------------------------------------------------------
*/
Route::get('/practica4/sensoresRCBA', function () {
    return view('practica4.sensoresRCBA');
})->name('practica4.sensoresRCBA');

/*
|--------------------------------------------------------------------------
| Práctica 4, Bloque 4 — JavaScript: librerías externas / gráficos (Rosalinda, RCBA)
| http://pweb26.test/practica4/graficosRCBA
| Menú: Práctica4 > Gráficos RCBA
|--------------------------------------------------------------------------
*/
Route::get('/practica4/graficosRCBA', function () {
    return view('practica4.graficosRCBA');
})->name('practica4.graficosRCBA');

/*
|--------------------------------------------------------------------------
| Práctica 5, Bloque 1 — Páginas legales (enlaces en el footer)
|--------------------------------------------------------------------------
*/
Route::get('/aviso-legal', function () { return view('legal.aviso'); })->name('legal.aviso');
Route::get('/privacidad', function () { return view('legal.privacidad'); })->name('legal.privacidad');
Route::get('/cookies', function () { return view('legal.cookies'); })->name('legal.cookies');
Route::get('/condiciones-de-compra', function () { return view('legal.condiciones'); })->name('legal.condiciones');

/*
|--------------------------------------------------------------------------
| Práctica 5 — Login, registro y logout (AuthController, sesión de Laravel)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/registro', [AuthController::class, 'formRegistro'])->name('registro');
Route::post('/registro', [AuthController::class, 'registro'])->name('registro.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Práctica 5, Bloques 2 y 3 — Carrito, compra y pago (solo clientes con sesión iniciada)
|--------------------------------------------------------------------------
*/
Route::middleware(ClienteLogueado::class)->group(function () {
    // Carrito (guardado en la sesión)
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/anadir', [CarritoController::class, 'anadir'])->name('carrito.anadir');
    Route::put('/carrito/{producto}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
    Route::delete('/carrito/{producto}', [CarritoController::class, 'quitar'])->name('carrito.quitar');
    Route::delete('/carrito', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');

    // Compra: datos de envío -> resumen -> confirmar (crea el pedido pendiente)
    Route::get('/compra', [CompraController::class, 'formulario'])->name('compra.formulario');
    Route::post('/compra', [CompraController::class, 'guardarDatos'])->name('compra.guardar');
    Route::get('/compra/resumen', [CompraController::class, 'resumen'])->name('compra.resumen');
    Route::post('/compra/confirmar', [CompraController::class, 'confirmar'])->name('compra.confirmar');

    // Pedido y pago con PayPal
    Route::get('/pedidos/{pedido}', [PagoController::class, 'show'])->name('pedidos.show');
    Route::post('/pedidos/{pedido}/pagar', [PagoController::class, 'pagar'])->name('pago.pagar');
    Route::get('/pedidos/{pedido}/paypal/retorno', [PagoController::class, 'retorno'])->name('pago.retorno');
    Route::get('/pedidos/{pedido}/paypal/cancelado', [PagoController::class, 'cancelado'])->name('pago.cancelado');
});

/*
|--------------------------------------------------------------------------
| Práctica 6 — Muros (MuroController). El control de acceso está en el controlador:
| visitante -> login; vendedor solo en 'vendedores'; cliente solo en 'usuarios'.
| GET  /muro/vendedores y /muro/usuarios → ver el muro y formulario
| POST /muro/vendedores y /muro/usuarios → publicar un mensaje
|--------------------------------------------------------------------------
*/
Route::get('/muro/{muro}', [MuroController::class, 'index'])->where('muro', 'vendedores|usuarios')->name('muro.index');
Route::post('/muro/{muro}', [MuroController::class, 'store'])->where('muro', 'vendedores|usuarios')->name('muro.store');
