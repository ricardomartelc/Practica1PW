# Informe Práctica 5 — Comercio electrónico (Ecodirecto, ODS 12)

Proyecto: portal del mercadillo online **Ecodirecto** (Laravel, SQLite). Parte de: Ricardo.
Este documento es la base para la memoria en Word. Todo lo que pone aquí está implementado y probado con tests automáticos (`php artisan test`), salvo lo que se indica en "Limitaciones".

---

# BLOQUE 1 — Aspectos legales

## 1.1 Qué se pedía y qué he hecho

**Se pedía:** (a) un informe de máximo 2 páginas sobre los aspectos legales del comercio electrónico en España; (b) crear la documentación legal mínima y poner los enlaces en el footer.

**He hecho, paso a paso:**
1. Redactar el informe legal (apartado 1.5).
2. Crear 4 páginas Blade (aviso legal, privacidad, cookies, condiciones de compra), cada una con su ruta.
3. Poner los 4 enlaces en el footer (`partials/footer.blade.php`), que se incluye en todas las páginas del portal.
4. Los datos de la empresa son **ficticios y están marcados como "ejemplo"** en las propias páginas (Ecodirecto Mercadillo Online S.L., CIF B00000000, etc.).

## 1.2 Archivos

| Archivo | Para qué sirve |
|---|---|
| `resources/views/legal/aviso.blade.php` | Página del Aviso legal |
| `resources/views/legal/privacidad.blade.php` | Política de privacidad |
| `resources/views/legal/cookies.blade.php` | Política de cookies |
| `resources/views/legal/condiciones.blade.php` | Condiciones de compra (desistimiento, envíos, devoluciones) |
| `resources/views/legal/partials/datos.blade.php` | Trozo común con los datos ficticios de la empresa (se incluye en aviso y privacidad, así se cambian en un solo sitio) |
| `resources/views/partials/footer.blade.php` | **Modificado:** añade los 4 enlaces legales |
| `routes/web.php` | **Modificado:** 4 rutas GET que devuelven la vista |
| `public/css/grupo4.css` | **Modificado:** estilo de los enlaces del footer (`.footer-legal`) y de los mensajes de aviso/error |
| `public/css/ecodirecto.css` | **Modificado:** clase `.legal` (ancho y espaciado del texto) |

Rutas: `/aviso-legal`, `/privacidad`, `/cookies`, `/condiciones-de-compra` (nombres `legal.aviso`, `legal.privacidad`, `legal.cookies`, `legal.condiciones`).

Código importante: en el footer, `<a href="{{ route('legal.aviso') }}">` usa el **nombre** de la ruta; si cambia la URL, el enlace sigue funcionando. Como el footer se incluye desde el layout, los enlaces salen en todas las páginas del portal.

## 1.3 Decisiones

- Rutas con función (closure) que devuelven la vista, igual que ya hacía el proyecto con `/elGrupo`: son páginas estáticas, no necesitan controlador.
- La política de cookies dice que solo se usan cookies técnicas (sesión y token CSRF de Laravel). Es cierto en este proyecto; por eso no hay banner de consentimiento.
- Se incluye que los alimentos frescos **no tienen desistimiento** (art. 103 RDL 1/2007) porque el mercadillo vende fruta, queso, pan...

## 1.4 Limitaciones (honestidad)

- Los textos son **orientativos y de ejemplo**, no los ha revisado un abogado. Ni la empresa, ni el CIF, ni el registro mercantil existen.
- No se guarda en la base de datos que el cliente aceptó las condiciones (solo es una casilla obligatoria del formulario de compra).
- No hay banner de cookies porque no se usan cookies no técnicas.
- El footer está en el layout `miPortal` y en las páginas que incluyen `partials.footer` (también `elGrupo` y las páginas personales). Las páginas HTML estáticas de `public/` (p. ej. `RicardoPublico.html`) no son Blade y no lo tienen.

## 1.5 Informe legal (máx. 2 páginas, listo para la memoria)

### Aspectos legales del comercio electrónico en España

**Introducción.** Quien vende por internet en España debe cumplir varias normas a la vez: unas regulan el propio servicio electrónico, otras la protección de los datos personales y otras los derechos de los consumidores. Para un mercadillo online como Ecodirecto las principales son las siguientes.

**1. Leyes que lo regulan**

- **Ley 34/2002, de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE).** Es la ley básica. Obliga a identificar al titular del sitio web, regula la contratación por vía electrónica, la publicidad por correo electrónico y el uso de cookies (art. 22.2).
- **Reglamento (UE) 2016/679 (RGPD) y Ley Orgánica 3/2018 (LOPDGDD).** Regulan el tratamiento de datos personales: para qué se recogen, con qué base legal, cuánto tiempo se guardan y qué derechos tienen las personas.
- **Real Decreto Legislativo 1/2007, Ley General para la Defensa de los Consumidores y Usuarios (TRLGDCU).** Protege al consumidor: información previa, derecho de desistimiento de 14 días, garantía legal, plazos de entrega y cláusulas abusivas. Incluye la regulación de los contratos a distancia.
- **Ley 7/1998, de Condiciones Generales de la Contratación.** Las condiciones de compra son cláusulas predispuestas para muchos contratos: deben ser claras, estar accesibles y poder aceptarse antes de contratar; las abusivas son nulas.
- **Ley 7/1996, de Ordenación del Comercio Minorista.** Regula la venta a consumidores finales, incluida la venta a distancia, los precios y la información que debe darse sobre los productos.

**2. Obligaciones legales del sitio web con sus usuarios**

1. *Identificarse:* mostrar nombre o razón social, NIF/CIF, domicilio, email de contacto y datos de inscripción registral (art. 10 LSSI-CE).
2. *Informar antes de contratar:* características del producto, precio final con impuestos, gastos de envío, formas de pago, plazo de entrega y derecho de desistimiento.
3. *Facilitar el proceso de compra:* explicar los pasos, permitir corregir errores antes de confirmar y confirmar el pedido al cliente.
4. *Respetar el desistimiento y la garantía:* 14 días naturales para desistir (salvo excepciones como los productos perecederos) y garantía legal por productos no conformes.
5. *Proteger los datos personales:* informar de quién los trata y para qué, tratarlos solo con una base legal, aplicar medidas de seguridad y atender los derechos de acceso, rectificación, supresión, oposición, limitación y portabilidad.
6. *Cookies:* informar y pedir consentimiento para las que no sean estrictamente necesarias.
7. *Comunicaciones comerciales:* no enviar publicidad por email sin consentimiento previo.
8. *Atender reclamaciones* y facilitar un canal de contacto (y la plataforma europea de resolución de litigios en línea).

**3. Documentos legales mínimos del sitio web**

| Documento | Qué contiene | Ley principal |
|---|---|---|
| **Aviso legal** | Datos del titular, objeto del sitio, condiciones de uso, propiedad intelectual, responsabilidad, ley aplicable | LSSI-CE |
| **Política de privacidad** | Responsable, datos recogidos, finalidad y base jurídica, destinatarios, plazo de conservación, derechos y cómo ejercerlos | RGPD y LOPDGDD |
| **Política de cookies** | Qué cookies se usan, para qué, duración, cómo rechazarlas | LSSI-CE art. 22 |
| **Condiciones de compra** | Proceso de contratación, precios y pago, envíos, desistimiento, devoluciones y garantía, reclamaciones | RDL 1/2007, Ley 7/1998, Ley 7/1996 |

**Conclusión.** En Ecodirecto se han redactado estos cuatro documentos con datos de empresa ficticios y se enlazan desde el pie de las páginas del portal. En un proyecto real habría que sustituir los datos por los de la sociedad inscrita y revisar los textos con un profesional.

## 1.6 Texto completo de los documentos legales

Se incluye al final de este informe, en el **ANEXO A**.

---

# BLOQUE 2 — Carrito de compras

## 2.1 Qué se pedía y qué he hecho

**Se pedía:** que un usuario registrado compre; carrito en la **sesión** de Laravel (añadir, cambiar cantidad, quitar, vaciar, total); pantalla de carrito, formulario de compra y resumen antes de pagar; al confirmar, guardar el pedido en la BBDD en estado pendiente con sus líneas (precio unitario guardado); y que cliente y vendedor no puedan ser el mismo usuario.

**He hecho, paso a paso:**
1. **Login y registro** (el proyecto no tenía): `AuthController` con la sesión de Laravel sobre las tablas `clientes` y `vendedores`. En sesión se guarda `cliente_id` o `vendedor_id` y el nombre para el menú. Solo los clientes pueden comprar.
2. **Carrito en sesión** (`CarritoController` + clase auxiliar `App\Carrito`). El carrito es de **un solo puesto**: si intentas añadir de otro puesto, no se añade y se avisa.
3. **Botón "Añadir"** en la página de cada puesto y en la ficha de cada producto (tabla "Dónde comprarlo").
4. **Compra en 3 pantallas** (`CompraController`): formulario de datos de envío → resumen → confirmar. Al confirmar se crean el pedido (`pedidos`) y sus líneas (`detalles`).
5. **Bloqueo de compra propia**: `Cliente::esElVendedor()` compara NIF y email del cliente con los del vendedor del puesto. Se comprueba al añadir y otra vez en el formulario, el resumen y al confirmar.
6. Los productos con precio y vendedor **ya existían** (`tienda_vendedores`), pero esa tabla estaba **vacía** y no estaba en `DatabaseSeeder`. He añadido solo `TiendaVendedoresSeeder` a la lista (el SQL ya existía) y lo he ejecutado.

## 2.2 Archivos

| Archivo | Para qué sirve |
|---|---|
| `app/Http/Controllers/AuthController.php` | Login, registro de clientes y logout |
| `app/Http/Controllers/CarritoController.php` | Ver carrito, añadir, cambiar cantidad, quitar, vaciar |
| `app/Http/Controllers/CompraController.php` | Formulario de envío, resumen y confirmación (crea el pedido) |
| `app/Carrito.php` | Clase auxiliar: lee el carrito de la sesión y calcula líneas y total con precios de la BBDD |
| `app/Http/Middleware/ClienteLogueado.php` | Solo deja pasar a clientes con sesión; si no, redirige al login |
| `app/Models/Cliente.php` | **Modificado:** método `esElVendedor()` |
| `app/Models/Pedido.php` | **Modificado:** campos nuevos de pago en `$fillable` y `$casts` |
| `database/seeders/DatabaseSeeder.php` | **Modificado:** llama a `TiendaVendedoresSeeder` |
| `routes/web.php` | **Modificado:** rutas de login, carrito, compra y pago |
| `resources/views/auth/login.blade.php`, `registro.blade.php` | Pantallas de login y registro |
| `resources/views/carrito/index.blade.php` | Pantalla del carrito |
| `resources/views/carrito/partials/anadir.blade.php` | Mini formulario "cantidad + Añadir" reutilizado |
| `resources/views/compra/formulario.blade.php` | Formulario de datos de envío |
| `resources/views/compra/resumen.blade.php` | Resumen antes de pagar |
| `resources/views/partials/mensajes.blade.php` | Muestra los mensajes de aviso y error de la sesión (incluido en el layout) |
| `resources/views/miPortal/layout.blade.php` | **Modificado:** incluye los mensajes |
| `resources/views/miPortal/partials/header.blade.php` | **Modificado:** enlaces Productos, Puestos, Carrito (n), Entrar/Registro o usuario + Salir |
| `resources/views/puestos/show.blade.php`, `productos/show.blade.php` | **Modificados:** columna con el botón Añadir |
| `public/css/ecodirecto.css`, `grupo4.css` | **Modificados:** estilos nuevos (mensajes, simulación, legal, footer) |
| `tests/Feature/CompraTest.php` | Tests del flujo completo |

### Partes importantes del código, explicadas

- **Carrito en sesión.** Se guarda como `carrito = ['vendedor_id' => 1, 'lineas' => [producto_id => cantidad]]`. Solo guardamos ids y cantidades, **no precios**: el precio se lee de la BBDD cada vez que se muestra (así nadie puede manipularlo). La sesión de Laravel se guarda en la tabla `sessions` (`SESSION_DRIVER=database`) y se identifica con una cookie.
- **Un solo puesto.** En `CarritoController@anadir`: si el carrito ya tiene un `vendedor_id` distinto, se devuelve un mensaje ("Vacía el carrito o termina esa compra...") y no se añade. Así un pedido tiene un solo `vendedor_id`, como pide la tabla `pedidos`.
- **Stock.** Al añadir o cambiar la cantidad se comprueba que no supere el stock del puesto. (No se descuenta stock al comprar; ver limitaciones.)
- **Bloqueo de compra propia** (`Cliente::esElVendedor`): `return $this->nif === $vendedor->nif || $this->email === $vendedor->email;`. Como cliente y vendedor son tablas distintas, "ser la misma persona" se interpreta como mismo NIF o mismo email.
- **Middleware `ClienteLogueado`.** Se aplica a un grupo de rutas (`Route::middleware(...)->group(...)`). Si no hay `cliente_id` en la sesión, redirige a `/login`. Un vendedor logueado tampoco puede entrar a comprar.
- **Confirmar pedido** (`CompraController@confirmar`): usa `DB::transaction` para que o se guarden el pedido y todas sus líneas, o ninguna. En `detalles.precio_aplicado` se guarda el precio unitario del momento de la compra; si el vendedor cambia el precio mañana, el pedido no cambia.
- **Contraseñas.** Las de los seeders son hashes bcrypt de la palabra `password`. En el login se usa `Hash::check()`. En el registro, el modelo `Cliente` ya tenía el cast `'hashed'`, así que `Cliente::create()` cifra la contraseña automáticamente: es el mismo método y no se rompe ningún dato existente.

## 2.3 Sitemap que da soporte a las compras

```
Portal (/miPortal)
├── Productos (/productos)
│   └── Ficha de producto (/productos/{id})      ── [Añadir al carrito]
├── Puestos (/puestos)
│   └── Puesto (/puestos/{id})                   ── [Añadir al carrito]
├── Entrar (/login)  ·  Registro (/registro)
├── Carrito (/carrito)                           (requiere cliente)
│   └── Datos de envío (/compra)
│       └── Resumen (/compra/resumen)
│           └── Pedido / Pago (/pedidos/{id})
│               ├── PayPal (sandbox) ── vuelve a /pedidos/{id}/paypal/retorno
│               │                     └ o /pedidos/{id}/paypal/cancelado
│               └── Pedido pagado (confirmación)
└── Footer: Aviso legal · Privacidad · Cookies · Condiciones de compra
```

## 2.4 Tabla de rutas

| Método | URL | Nombre | Controlador@método |
|---|---|---|---|
| GET | /login | login | AuthController@formLogin |
| POST | /login | login.post | AuthController@login |
| GET | /registro | registro | AuthController@formRegistro |
| POST | /registro | registro.post | AuthController@registro |
| POST | /logout | logout | AuthController@logout |
| GET | /carrito | carrito.index | CarritoController@index |
| POST | /carrito/anadir | carrito.anadir | CarritoController@anadir |
| PUT | /carrito/{producto} | carrito.actualizar | CarritoController@actualizar |
| DELETE | /carrito/{producto} | carrito.quitar | CarritoController@quitar |
| DELETE | /carrito | carrito.vaciar | CarritoController@vaciar |
| GET | /compra | compra.formulario | CompraController@formulario |
| POST | /compra | compra.guardar | CompraController@guardarDatos |
| GET | /compra/resumen | compra.resumen | CompraController@resumen |
| POST | /compra/confirmar | compra.confirmar | CompraController@confirmar |
| GET | /pedidos/{pedido} | pedidos.show | PagoController@show |
| POST | /pedidos/{pedido}/pagar | pago.pagar | PagoController@pagar |
| GET | /pedidos/{pedido}/paypal/retorno | pago.retorno | PagoController@retorno |
| GET | /pedidos/{pedido}/paypal/cancelado | pago.cancelado | PagoController@cancelado |
| GET | /aviso-legal, /privacidad, /cookies, /condiciones-de-compra | legal.aviso, legal.privacidad, legal.cookies, legal.condiciones | (vista directa, sin controlador) |

Las rutas de `/carrito`, `/compra` y `/pedidos` pasan por el middleware `ClienteLogueado`.

## 2.5 Controladores y vistas que usa cada uno

| Controlador | Métodos | Vistas |
|---|---|---|
| AuthController | formLogin, login, formRegistro, registro, logout | auth/login, auth/registro |
| CarritoController | index, anadir, actualizar, quitar, vaciar | carrito/index (y el partial carrito/partials/anadir, incluido en puestos/show y productos/show) |
| CompraController | formulario, guardarDatos, resumen, confirmar | compra/formulario, compra/resumen |
| PagoController (Bloque 3) | show, pagar, retorno, cancelado | pedidos/show |

Todas las vistas extienden `miPortal.layout` (cabecera, mensajes, footer) y usan `ecodirecto.css`, igual que el resto de la tienda.

## 2.6 Caso de uso: una compra paso a paso

Usuario: **cliente Ana García** (`ana.garcia@example.com` / `password`). Compra en el puesto **La Huerta Verde**.

| Paso | Qué hace el usuario | Qué ve |
|---|---|---|
| 1 | Entra en `/login`, elige "Cliente" y escribe email y contraseña | Mensaje "Has iniciado sesión como Ana", menú con "Cliente: Ana" y "Salir" |
| 2 | Va a Puestos → La Huerta Verde | Tabla de productos con precio, stock y botón **Añadir** |
| 3 | Pone cantidad 2 en "Tomate de ensalada" y pulsa Añadir | Mensaje "añadido al carrito"; el menú muestra "Carrito (2)" |
| 4 | Abre Carrito | Líneas con precio, cantidad, subtotal y total (4,40 €); botones Cambiar, Quitar, Vaciar |
| 5 | Pulsa "Realizar la compra" | Formulario de datos de envío (paso 1 de 3) |
| 6 | Rellena nombre, dirección, CP (5 cifras), ciudad, teléfono, marca la casilla de condiciones y pulsa "Ver resumen" | **Resumen de la compra** (paso 2 de 3): productos, total y datos de envío |
| 7 | Pulsa "Confirmar pedido" | Se guarda el pedido como pendiente; pantalla "Pedido nº X – Pendiente de pago" (paso 3 de 3) |
| 8 | Pulsa "Pagar" | Ver Bloque 3 |

**Cómo probar que cliente y vendedor no pueden ser el mismo:**
1. *Con dos usuarios distintos (caso normal):* cliente Ana compra en el puesto La Huerta Verde (vendedor `lahuerta@example.com`). Funciona.
2. *Caso bloqueado:* en `/registro` crea un cliente con el **email `lahuerta@example.com`** (o el NIF `35111111A`), que son los del vendedor de La Huerta Verde. Entra como ese cliente, ve al puesto La Huerta Verde y pulsa Añadir: sale *"No puedes comprar en tu propio puesto: el cliente y el vendedor no pueden ser el mismo usuario"* y no se añade nada. En otro puesto (p. ej. Lácteos y Quesos) sí podría comprar.
3. *Un vendedor no puede comprar:* si entras en `/login` como "Vendedor" (`lahuerta@example.com` / `password`) y pulsas Añadir, te manda al login con el mensaje de que hay que ser cliente.
4. *Un solo puesto:* con Ana, añade un producto de La Huerta Verde y luego uno de Lácteos y Quesos: sale el aviso de vaciar el carrito.

## 2.7 Decisiones

- **Carrito en sesión** (lo pide el enunciado y es lo más simple: no hace falta tabla de carritos). Se pierde al cerrar sesión o al caducar (2 h).
- **Un solo puesto por carrito** (decisión acordada): un pedido, un `vendedor_id`, un pago.
- **Precios siempre desde la BBDD**, nunca desde el navegador. Se usa `precio_b2c` (precio particular).
- **Login propio y simple** sobre `clientes` y `vendedores` en vez de instalar paquetes (Breeze, etc.); la tabla `users` de Laravel no se toca.
- **Clase `App\Carrito`** en lugar de repetir el cálculo del total en cada controlador. Es una clase normal con funciones estáticas, sin patrones avanzados.

## 2.8 Limitaciones

- No se aplica el **precio de empresa** (`precio_b2b`) ni el **descuento** (`descuento_pct`), aunque existan en la BBDD: todos pagan `precio_b2c`.
- **No se descuenta el stock** al comprar (solo se comprueba al añadir). Dos clientes podrían comprar el mismo último producto.
- Si el usuario confirma el pedido, cancela el pago y vuelve a confirmar, se crea **otro pedido pendiente** (el carrito se conserva hasta pagar). No hay pantalla "mis pedidos" ni forma de borrar pendientes.
- Sin gastos de envío ni IVA desglosado; el total es la suma de precios.
- El login es básico: sin "recordarme", sin recuperar contraseña, sin límite de intentos. El vendedor puede entrar pero no tiene panel nuevo (la gestión de productos de la práctica 3 no se ha protegido con login: no era parte de esta práctica y no se ha tocado).
- La condición de "cliente y vendedor distintos" se comprueba por NIF/email; si alguien se registra con otros datos, no hay forma de detectar que es la misma persona.

---

# BLOQUE 3 — Pasarela de pago (PayPal)

## 3.1 Qué se pedía y qué he hecho

**Se pedía:** pagar el pedido con PayPal en modo sandbox, lo más simple posible (cliente HTTP de Laravel, sin SDK); credenciales en `.env` y `config/services.php`; al pagar, pedido "pagado" con id de transacción, importe, moneda (EUR) y fecha; vaciar carrito; pantalla de confirmación; si cancela, el pedido queda pendiente.

**He hecho:**
1. Migración nueva `2026_12_09_000001_add_pago_to_pedidos_table.php` que añade a `pedidos`: `estado_pago` (por defecto `pendiente`), `paypal_id`, `importe_pagado`, `moneda`, `fecha_pago`. **No se toca el enum `estado`** (es logístico: pendiente, listo_recoger, recogido, enviado, recibido).
2. `PagoController` con la API REST de PayPal usando `Http::` de Laravel (sin SDK ni paquetes).
3. Configuración en `config/services.php` (`services.paypal`) y variables en `.env` / `.env.example`.
4. **Modo simulado** (`PAYPAL_MODE=simulado`): como en el proyecto **no hay claves de PayPal**, está activo el modo simulado, que marca el pedido como pagado con un id falso `SIMULADO-XXXXXXXXXXXX` y lo avisa claramente en pantalla.

> **Estado de las pruebas (leer antes de escribir la memoria):**
> - **Probado con tests automáticos:** el flujo completo en modo simulado y el flujo de PayPal sandbox con respuestas *falsas* de PayPal (`Http::fake`): crear orden en EUR con el total, redirigir al enlace de aprobación, rechazar un token distinto, capturar y guardar `estado_pago`, `paypal_id`, `importe_pagado`, `moneda` y `fecha_pago`; cancelación y error de PayPal dejan el pedido pendiente con mensaje.
> - **Probado contra el PayPal sandbox real (09/12/2026):** la obtención del token OAuth (HTTP 200) y la creación de una orden de 4,40 EUR (HTTP 200, estado `PAYER_ACTION_REQUIRED` y enlace `payer-action` de aprobación).
> - **Pendiente de confirmar a mano:** el último tramo: aprobar el pago en la ventana de PayPal con la cuenta personal sandbox, volver a la web y que la captura deje el pedido `pagado` con un `paypal_id` que no empiece por `SIMULADO`. Hasta que hagas esa compra (apartado 3.7) y la captura nº 4, no lo escribas en la memoria como completamente probado.
> - Mientras `PAYPAL_MODE=simulado` (o falten las claves), el pago **NO es PayPal real**; la pantalla lo avisa.

## 3.2 Archivos

| Archivo | Para qué sirve |
|---|---|
| `database/migrations/2026_12_09_000001_add_pago_to_pedidos_table.php` | Nuevas columnas de pago en `pedidos` |
| `app/Http/Controllers/PagoController.php` | Pantalla del pedido, pagar, retorno de PayPal (captura) y cancelación |
| `app/Models/Pedido.php` | **Modificado:** campos de pago en `$fillable` y `$casts` |
| `config/services.php` | **Modificado:** bloque `paypal` (client_id, secret, mode) leído de `.env` |
| `.env` y `.env.example` | **Modificados:** `PAYPAL_CLIENT_ID=`, `PAYPAL_SECRET=`, `PAYPAL_MODE=simulado` (sin claves reales) |
| `resources/views/pedidos/show.blade.php` | Pedido pendiente con botón de pagar, o confirmación del pago |
| `public/css/ecodirecto.css` | **Modificado:** clase `.simulacion` (aviso amarillo) |

## 3.3 Flujo del pago de principio a fin

```
 CLIENTE                       NUESTRA APP (Laravel)                       PAYPAL (sandbox)
 -------                       ---------------------                       ----------------
 1. Carrito -> datos envío -> resumen
 2. "Confirmar pedido" ------> CompraController@confirmar
                               crea pedido (estado_pago = pendiente)
                               + líneas en detalles
 3. Ve "Pedido nº X pendiente"
 4. Pulsa "Pagar" -----------> PagoController@pagar
                               ¿modo simulado o sin claves?
                               |- SÍ -> marca pagado con id SIMULADO-xxx --> (salta al paso 9)
                               '- NO:
                               5. POST /v1/oauth2/token ------------------> devuelve access_token
                               6. POST /v2/checkout/orders (EUR, total) --> devuelve id de orden + enlace
                               guarda el id de la orden en sesión
 7. Redirige al navegador <--- redirect al enlace de PayPal
    El usuario inicia sesión con la cuenta sandbox y aprueba (o cancela)
 8a. Aprueba ----------------> GET /pedidos/X/paypal/retorno?token=ORDEN
                               comprueba que token == orden guardada
                               POST /v2/checkout/orders/{id}/capture ----> cobra y devuelve COMPLETED + id de captura
 8b. Cancela ----------------> GET /pedidos/X/paypal/cancelado
                               el pedido SIGUE pendiente + mensaje
 9. marcarPagado(): estado_pago = 'pagado', paypal_id = id de captura,
    importe_pagado, moneda = 'EUR', fecha_pago = ahora; se vacía el carrito
10. Pantalla "¡Pago completado!" con transacción, importe y fecha
```

Código importante, explicado:
- `esSimulado()`: es simulado si `PAYPAL_MODE` no es `sandbox` **o** faltan `PAYPAL_CLIENT_ID`/`PAYPAL_SECRET`. Así nunca se intenta llamar a PayPal sin claves.
- `Http::withBasicAuth(id, secret)->asForm()->post('.../v1/oauth2/token', ['grant_type' => 'client_credentials'])`: PayPal pide primero un *token de acceso* usando nuestras claves.
- `Http::withToken($token)->post('.../v2/checkout/orders', [...])`: crea la **orden** (`intent: CAPTURE`, importe del pedido en EUR, y las URL de retorno y cancelación). PayPal responde con una lista de `links`; buscamos la de tipo `payer-action`/`approve` y redirigimos al usuario ahí.
- `retorno()`: PayPal devuelve al usuario con `?token=<id de orden>`. Comprobamos que coincide con la orden guardada en sesión (para que nadie marque pedidos como pagados escribiendo la URL) y hacemos la **captura** (`.../capture`), que es el momento en que realmente se cobra. Solo si `status == COMPLETED` se marca pagado.
- Seguridad: cada acción comprueba que el pedido es del cliente logueado (`propio()`).
- Las claves solo se leen de `.env` con `config('services.paypal...')`; no hay ninguna clave en el código.

## 3.4 Decisiones

- **Http de Laravel + API REST** en lugar del SDK de PayPal: menos dependencias y se ve cada paso del flujo, más fácil de explicar.
- **Estado de pago aparte** (`estado_pago`) para no mezclar con el estado logístico (`estado`).
- **Modo simulado por defecto** para que el proyecto funcione y se pueda probar sin claves; se avisa en pantalla.
- **Se guarda el id de la captura** de PayPal como `paypal_id` (es el id de la transacción que aparece en el panel de PayPal).
- **El carrito se vacía al pagar**, no al confirmar, para poder reintentar el pago si se cancela.

## 3.5 Tablas de base de datos

**`pedidos`** (las 7 primeras columnas ya existían; las 5 últimas son nuevas)

| Columna | Tipo | Notas |
|---|---|---|
| id | entero, clave primaria | |
| cliente_id | entero, FK → clientes | quién compra |
| vendedor_id | entero, FK → vendedores | puesto al que se compra |
| fecha | fecha y hora | fecha de creación del pedido |
| total | decimal(10,2) | suma de las líneas |
| estado | enum | logístico: pendiente, listo_recoger, recogido, enviado, recibido (no se toca) |
| direccion_entrega | texto | nombre, dirección, CP, ciudad, teléfono |
| **estado_pago** | texto, por defecto `pendiente` | `pendiente` o `pagado` |
| **paypal_id** | texto, nulo | id de la transacción (captura) de PayPal; `SIMULADO-...` si es simulación |
| **importe_pagado** | decimal(10,2), nulo | importe cobrado |
| **moneda** | texto(3), nulo | `EUR` |
| **fecha_pago** | fecha y hora, nulo | momento del pago |

**`detalles`** (líneas del pedido; ya existía)

| Columna | Tipo | Notas |
|---|---|---|
| id | entero, PK | |
| pedido_id | entero, FK → pedidos | |
| producto_id | entero, FK → productos | |
| cantidad | entero | |
| precio_aplicado | decimal(10,2) | **precio unitario** en el momento de la compra |

(Además: `clientes`, `vendedores`, `productos`, `tienda_vendedores` —precios y stock por puesto— y `sessions`, donde Laravel guarda la sesión con el carrito.)

## 3.6 Consulta SQL para la herramienta de BBDD (DB Browser for SQLite)

Abre el archivo `database/database.sqlite` con DB Browser for SQLite → pestaña **Ejecutar SQL** → pega y ejecuta (F5). Esta consulta muestra el **último pedido** creado; para uno concreto cambia la condición por `WHERE p.id = 12`.

```sql
SELECT
    p.id            AS pedido,
    c.nombre        AS cliente,
    v.nombre_puesto AS vendedor,
    p.fecha,
    p.total,
    p.estado,
    p.estado_pago,
    p.paypal_id,
    p.importe_pagado,
    p.moneda,
    p.fecha_pago,
    pr.nombre       AS producto,
    d.cantidad,
    d.precio_aplicado,
    (d.cantidad * d.precio_aplicado) AS subtotal
FROM pedidos p
JOIN clientes   c  ON c.id  = p.cliente_id
JOIN vendedores v  ON v.id  = p.vendedor_id
JOIN detalles   d  ON d.pedido_id = p.id
JOIN productos  pr ON pr.id = d.producto_id
WHERE p.id = (SELECT MAX(id) FROM pedidos)
ORDER BY d.id;
```

Debe verse una fila por cada línea del pedido, repitiéndose los datos del pedido y del pago (`estado_pago = pagado`, `paypal_id`, `importe_pagado`, `moneda = EUR`, `fecha_pago`).

## 3.7 Cómo activar PayPal sandbox de verdad (lo tienes que hacer tú)

1. Entra en <https://developer.paypal.com> e inicia sesión con tu cuenta de PayPal (si no tienes, crea una).
2. Arriba a la derecha, comprueba que estás en modo **Sandbox** (no *Live*).
3. Menú **Apps & Credentials** → pestaña **Sandbox** → botón **Create App**.
4. Nombre: p. ej. `Ecodirecto`; tipo **Merchant**; pulsa **Create App**.
5. En la pantalla de la app copia el **Client ID**, y pulsa **Show** en **Secret key 1** para copiar el *Secret*.
6. En **Testing Tools → Sandbox Accounts** hay una cuenta **Personal** (comprador) de pruebas; pulsa `...` → **View/edit account** para ver su email y contraseña. Con esa cuenta pagarás en la ventana de PayPal.
7. En el archivo `.env` del proyecto pon:
   ```
   PAYPAL_CLIENT_ID=(tu Client ID)
   PAYPAL_SECRET=(tu Secret)
   PAYPAL_MODE=sandbox
   ```
8. Ejecuta `php artisan config:clear` y repite una compra. En el paso de pago el botón dirá **"Pagar con PayPal"** y no aparecerá el aviso de simulación.
9. **No subas el `.env` a Git** (ya está en `.gitignore`).

Entra siempre por el mismo dominio (p. ej. `http://localhost:8000` o `http://pweb26.test`) durante todo el proceso, para no perder la sesión al volver de PayPal. Las URL de retorno se generan con el dominio con el que abres la web.

## 3.8 Limitaciones

- **Del pago contra el PayPal sandbox real solo se ha probado el token y la creación de la orden; la aprobación y la captura hay que confirmarlas a mano** (ver el cuadro de estado de pruebas en 3.1). Los tests automáticos usan respuestas falsas de PayPal; el código sigue la API v2 (Orders) y gestiona los errores (sin conexión, certificado SSL, respuesta de error) mostrando un mensaje y dejando el pedido pendiente; los detalles técnicos van a `storage/logs/laravel.log`.
- No se gestionan reembolsos, webhooks ni pagos en estado "pendiente de revisión" de PayPal: solo `COMPLETED`.
- Si PayPal responde con error, se muestra un mensaje genérico y no se guarda el detalle.
- No se descuenta stock ni se avisa al vendedor tras el pago.
- Tras pagar no hay factura ni email de confirmación.
- No se comprueba que el importe capturado coincida con el total del pedido (se guarda lo que devuelve PayPal).

---

# CAPTURAS QUE TENGO QUE HACER YO

**Usuarios recomendados** (para que cuadre con el enunciado: cliente y vendedor distintos):
- **Cliente:** Ana García — `ana.garcia@example.com` / `password` (cliente nº 1, particular).
- **Vendedor:** La Huerta Verde — `lahuerta@example.com` / `password` (vendedor nº 1; solo es el titular del puesto donde se compra, no hace falta iniciar sesión con él).
- **Producto:** *Tomate de ensalada* (2,20 €/kg), cantidad 2, del puesto La Huerta Verde. Total: 4,40 €.

Servidor: `php artisan serve` → <http://localhost:8000>. Que se vea la barra de direcciones en la captura.

| Nº | URL a abrir | Usuario logueado | Qué debe verse | Sección de la memoria |
|---|---|---|---|---|
| 1 | `http://localhost:8000/miPortal` (bajar hasta el final de la página) | cualquiera o sin login | El **footer con los 4 enlaces**: Aviso legal, Política de privacidad, Política de cookies, Condiciones de compra. (Opcional: otra captura de una página legal, p. ej. `/condiciones-de-compra`) | Bloque 1 |
| 2 | `http://localhost:8000/compra` (con el carrito con 2 kg de tomate) | Ana García (cliente) | Formulario "Datos de envío" **relleno** con datos de ejemplo, casilla de condiciones marcada y el menú mostrando "Cliente: Ana" | Bloque 2 |
| 3 | `http://localhost:8000/compra/resumen` | Ana García | "Resumen de la compra": producto, cantidad, precio, **total 4,40 €** y datos de envío, antes de confirmar | Bloque 2 |
| 4 | `http://localhost:8000/pedidos/{id}` después de pulsar "Pagar" | Ana García | **Con claves de PayPal sandbox:** la ventana de PayPal con el pago y después la pantalla "¡Pago completado!". **Sin claves:** la pantalla "¡Pago completado!" con el aviso "Pago SIMULADO" (dejar claro en la memoria que es una simulación) | Bloque 3 |
| 5 | DB Browser for SQLite con `database/database.sqlite`, pestaña *Ejecutar SQL* con la consulta del apartado 3.6 | — | Resultado con el pedido, sus líneas (producto, cantidad, `precio_aplicado`) y el pago: `estado_pago = pagado`, `paypal_id`, `importe_pagado`, `moneda = EUR`, `fecha_pago` | Bloque 3 |

Capturas extra recomendadas (opcionales):
- **6.** Carrito (`/carrito`) con las líneas y el total → Bloque 2.
- **7.** Mensaje de bloqueo al comprar en el puesto propio (cliente registrado con email `lahuerta@example.com` pulsando Añadir en La Huerta Verde) → Bloque 2.
- **8.** Mensaje de "carrito de un solo puesto" → Bloque 2.

---

# CÓMO PROBARLO

```bash
# En la carpeta del proyecto
php artisan migrate                                   # crea las columnas de pago en pedidos (ya ejecutado)
php artisan db:seed --class=TiendaVendedoresSeeder    # SOLO si tienda_vendedores está vacía (ya ejecutado)
php artisan serve                                     # abre http://localhost:8000/miPortal
php artisan test                                      # ejecuta los tests (9 pasan)
```

Si quieres dejar la BBDD desde cero (¡borra todo, incluidos los pedidos de prueba!): `php artisan migrate:fresh --seed`.

**Usuarios de prueba** (todas las contraseñas son `password`):

| Tipo | Email | Notas |
|---|---|---|
| Cliente | ana.garcia@example.com | particular |
| Cliente | luis.martin@example.com | particular |
| Cliente | marta.suarez@example.com | particular |
| Cliente | compras@elmirador.example.com | empresa |
| Cliente | compras@hotelatlantico.example.com | empresa |
| Vendedor | lahuerta@example.com | puesto La Huerta Verde (id 1) |
| Vendedor | quesos@example.com | Lácteos y Quesos Artesanos (id 2) |
| Vendedor | horno@example.com | Panadería El Horno de Rosa (id 3) |

También puedes crear clientes nuevos en `/registro`.

**Recorrido rápido:** `/login` (cliente Ana) → `/puestos/1` → Añadir → `/carrito` → Realizar la compra → resumen → Confirmar → Pagar.

**Modo de pago:** por defecto `PAYPAL_MODE=simulado` (sin PayPal real). Para sandbox ver 3.7.

**Comprobaciones hechas:** migraciones ejecutadas y `php artisan test` (9 tests: los 2 de ejemplo y 7 nuevos: páginas legales, compra completa con pago simulado, bloqueo de compra propia, un solo puesto, login/registro, y el flujo PayPal sandbox con respuestas falsas, cancelación y error). `npm run build` no se ha podido ejecutar porque `node_modules` no está instalado; el portal usa CSS estáticos de `public/css`, no depende de Vite. Pint (formato) ya fallaba en ficheros antiguos del proyecto y no se ha reformateado nada.

---

# ANEXO A — Texto completo de los documentos legales

Textos de ejemplo; los datos de la empresa son ficticios.


### A.1 Aviso legal

#### 1. Titular del sitio web

En cumplimiento del artículo 10 de la Ley 34/2002, de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se informa de los datos del titular:


> **DATOS DE EJEMPLO (ficticios):** este portal es un trabajo académico de la ULPGC. Los datos de la empresa que aparecen a continuación son inventados y no corresponden a ninguna sociedad real.

- **Denominación social:** Ecodirecto Mercadillo Online S.L. (ejemplo)
- **CIF:** B00000000 (ejemplo, no es un CIF real)
- **Domicilio:** Calle Ejemplo 1, 35001 Las Palmas de Gran Canaria (ejemplo)
- **Email de contacto:** contacto@ecodirecto.example
- **Teléfono:** 900 000 000 (ejemplo)
- **Inscripción registral:** Registro Mercantil de Las Palmas, tomo 0000, folio 00, hoja GC-00000 (ejemplo)


#### 2. Objeto

Ecodirecto es un mercadillo online donde distintos puestos venden productos de km 0 de Gran Canaria a los usuarios registrados. El portal forma parte de un proyecto sobre desarrollo sostenible (ODS 12, producción y consumo responsables).

#### 3. Condiciones de uso

El acceso al portal es gratuito. El usuario se compromete a hacer un uso adecuado del sitio, sin fines ilícitos ni que dañen los derechos de terceros ni el funcionamiento del portal. Para comprar es necesario registrarse como cliente.

#### 4. Propiedad intelectual

Los textos, el diseño, el código y los logotipos del portal pertenecen a su titular o se usan con autorización. No está permitida su reproducción o distribución sin permiso, salvo para uso personal.

#### 5. Responsabilidad

El titular procura que la información sea correcta y esté actualizada, pero no garantiza la ausencia total de errores ni la disponibilidad continua del servicio. Cada puesto es responsable de la información de sus productos. El titular no se responsabiliza de los contenidos de webs de terceros enlazadas.

#### 6. Legislación y jurisdicción

Este aviso se rige por la legislación española. Para cualquier conflicto, y si el usuario es consumidor, serán competentes los juzgados de su domicilio, conforme a la normativa de consumidores.


### A.2 Política de privacidad

#### 1. Responsable del tratamiento


> **DATOS DE EJEMPLO (ficticios):** este portal es un trabajo académico de la ULPGC. Los datos de la empresa que aparecen a continuación son inventados y no corresponden a ninguna sociedad real.

- **Denominación social:** Ecodirecto Mercadillo Online S.L. (ejemplo)
- **CIF:** B00000000 (ejemplo, no es un CIF real)
- **Domicilio:** Calle Ejemplo 1, 35001 Las Palmas de Gran Canaria (ejemplo)
- **Email de contacto:** contacto@ecodirecto.example
- **Teléfono:** 900 000 000 (ejemplo)
- **Inscripción registral:** Registro Mercantil de Las Palmas, tomo 0000, folio 00, hoja GC-00000 (ejemplo)


#### 2. Qué datos recogemos

- Datos de registro: nombre, apellidos, NIF, email y contraseña (guardada cifrada).
- Datos de compra: dirección de envío, código postal, ciudad y teléfono, y el contenido de los pedidos.
- Datos del pago: el pago se hace en PayPal; nosotros solo guardamos el identificador de la transacción, el importe, la moneda y la fecha. No recibimos ni guardamos los datos de tu cuenta ni de tu tarjeta.

#### 3. Para qué los usamos y base jurídica

- Gestionar tu cuenta y tus pedidos y entregar los productos: ejecución del contrato (art. 6.1.b RGPD).
- Cumplir obligaciones legales, como las fiscales y de facturación: obligación legal (art. 6.1.c RGPD).

No usamos tus datos para publicidad ni tomamos decisiones automatizadas sobre ti.

#### 4. Destinatarios

Los datos del pedido (nombre, dirección y teléfono) se comunican al puesto vendedor para poder prepararlo y entregarlo. PayPal trata los datos del pago como responsable independiente. No hay transferencias a terceros con otros fines.

#### 5. Conservación

Conservamos los datos mientras mantengas tu cuenta y, después, durante los plazos legales aplicables (por ejemplo, los exigidos por la normativa fiscal y mercantil).

#### 6. Tus derechos

Puedes ejercer los derechos de acceso, rectificación, supresión, oposición, limitación del tratamiento y portabilidad escribiendo a contacto@ecodirecto.example. Si consideras que no hemos tratado bien tus datos, puedes reclamar ante la Agencia Española de Protección de Datos (www.aepd.es).


### A.3 Política de cookies

#### 1. Qué es una cookie

Una cookie es un pequeño archivo que el sitio web guarda en tu navegador para recordar información entre una página y otra.

#### 2. Qué cookies usa este portal

Este portal solo usa cookies **técnicas y necesarias**, imprescindibles para que funcione. No usa cookies de publicidad, análisis ni seguimiento.

| Cookie | Para qué sirve | Duración |
|---|---|---|
| laravel-session (nombre habitual) | Mantiene tu sesión iniciada y guarda el contenido del carrito de la compra. | 2 horas de inactividad |
| XSRF-TOKEN | Protege los formularios frente a envíos falsificados (seguridad). | Sesión |

#### 3. Consentimiento

Las cookies estrictamente necesarias están exentas de consentimiento (art. 22.2 LSSI-CE). Si en el futuro se añadiesen cookies de análisis o publicidad, se pediría tu consentimiento antes de instalarlas.

#### 4. Cómo desactivarlas

Puedes bloquear o borrar las cookies desde la configuración de tu navegador, pero entonces no podrás iniciar sesión ni comprar.

#### 5. Titular

Ecodirecto Mercadillo Online S.L. (datos de ejemplo, ver Aviso legal).


### A.4 Condiciones de compra

#### 1. Identificación del vendedor

Ecodirecto actúa como plataforma donde cada puesto vende sus productos. Los datos del titular del portal están en el Aviso legal (datos de ejemplo). En cada pedido se indica el puesto que vende los productos.

#### 2. Proceso de compra

El cliente registrado añade productos de un único puesto al carrito, rellena los datos de envío, revisa el resumen y confirma el pedido. El contrato se perfecciona cuando el pago se completa correctamente. Los pasos se pueden corregir antes de confirmar. Las condiciones aceptadas se guardan en el pedido y el cliente puede consultarlas en esta página.

#### 3. Precios y pago

Los precios se muestran en euros (EUR) e incluyen los impuestos aplicables. El pago se realiza con PayPal. El pedido queda "pendiente" hasta que se confirma el pago.

#### 4. Envíos y entrega

Cada puesto indica si ofrece envío a domicilio o recogida en el puesto. El plazo de entrega lo informa el puesto y, salvo pacto distinto, no será superior a 30 días desde la confirmación del pedido (art. 66 bis del RDL 1/2007). Los gastos de envío, si los hubiera, se indican antes de pagar.

#### 5. Derecho de desistimiento

El consumidor tiene derecho a desistir del contrato en 14 días naturales sin indicar el motivo, contados desde la recepción del producto (arts. 102 y siguientes del RDL 1/2007). Para ejercerlo basta con comunicarlo por escrito a contacto@ecodirecto.example, indicando el número de pedido. El reembolso se hará en un máximo de 14 días desde que se comunica el desistimiento, por el mismo medio de pago. El consumidor asume el coste de la devolución del producto.

**Excepciones:** no hay desistimiento en productos que puedan deteriorarse o caducar con rapidez (como fruta, verdura, lácteos frescos o pan) ni en productos precintados que no puedan devolverse por razones de higiene o salud una vez abiertos (art. 103 del RDL 1/2007). Como buena parte de los productos del mercadillo son de este tipo, se indicará en cada ficha cuando sea el caso.

#### 6. Devoluciones y productos defectuosos

Si el producto llega dañado, es distinto del pedido o no es conforme, el cliente tiene derecho a su reparación, sustitución, rebaja del precio o resolución del contrato, conforme a la garantía legal del RDL 1/2007. Debe avisar lo antes posible a contacto@ecodirecto.example con el número de pedido y, si es posible, una foto.

#### 7. Reclamaciones

El cliente puede enviar sus reclamaciones a contacto@ecodirecto.example. También puede acudir a la plataforma europea de resolución de litigios en línea: *ec.europa.eu/consumers/odr*.

#### 8. Legislación aplicable

Estas condiciones se rigen por la legislación española, en particular el RDL 1/2007 (consumidores), la Ley 34/2002 (LSSI-CE), la Ley 7/1998 (condiciones generales de la contratación) y la Ley 7/1996 (comercio minorista).
