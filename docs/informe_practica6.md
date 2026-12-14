# Informe Práctica 6 — Red social sencilla: MURO (Ecodirecto)

Muro: parte de Adrián (APM). Seeder, tests, estilo e informe: Ricardo. Proyecto Laravel + SQLite. Todo está probado con `php artisan test` (15/15: 9 anteriores + 6 del muro, ver sección 6).

## 1. Resumen y grado de realización

- **Hecho:** Bloque 1-alternativo, **Muro**: un muro para vendedores y otro para usuarios (clientes). Se pueden **crear** mensajes y **visualizar** el muro.
- **No hecho:** el *Blog* (la práctica pide implementar solo uno de los dos bloques) y **editar/borrar** mensajes (no se pide; el profesor pide "no ser ambicioso").

## 2. Decisiones de diseño y por qué

- **Dos muros en una sola tabla `mensajes`** con columna `muro` ('vendedores' / 'usuarios'). Los dos muros tienen los mismos campos; duplicar tabla, modelo y vista sería repetir código.
- **Una sola URL, `/muro`:** el muro que se ve y en el que se publica sale de la sesión, así que nadie puede pedir el muro ajeno.
- **`user_id` sin foreign key:** según el muro apunta a `vendedores.id` o a `clientes.id`, y una FK solo puede apuntar a una tabla.
- **Acceso con middleware `UsuarioLogueado`:** reutiliza la sesión del login de la práctica 5 (`vendedor_id` o `cliente_id`). Visitante → `/login`.
- **`user_id` siempre desde la sesión**, nunca del formulario: nadie puede publicar en nombre de otro (hay un test que lo intenta).
- **Fecha en la columna `fecha`** (sin `timestamps`), mostrada como `dd/mm/aaaa HH:MM`.
- **Una vista Blade** (`muro/index.blade.php`) para los dos muros; solo cambia la variable `$muro`.
- Orden: más reciente primero. Sin paginación.

## 3. Archivos

| Archivo | Qué hace |
|---|---|
| `database/migrations/2026_12_14_000001_create_mensajes_table.php` | Crea la tabla `mensajes` |
| `app/Models/Mensaje.php` | Modelo; relaciones `vendedor` y `cliente`, y `nombreAutor()` |
| `app/Http/Controllers/MuroController.php` | `index` (ver muro) y `store` (publicar y validar) |
| `app/Http/Middleware/UsuarioLogueado.php` | Solo deja pasar con sesión de cliente o de vendedor |
| `resources/views/muro/index.blade.php` | Vista única: formulario arriba, mensajes debajo |
| `database/seeders/MensajesSeeder.php` | 3 mensajes de demo por muro |
| `database/seeders/DatabaseSeeder.php` | **Modificado:** llama a `MensajesSeeder` |
| `routes/web.php` | **Modificado:** 2 rutas del muro |
| `resources/views/miPortal/partials/header.blade.php` | **Modificado:** enlace "Muro" en el menú |
| `tests/Feature/MuroTest.php` | Tests del muro |

## 4. Rutas nuevas

Salida de `php artisan route:list --path=muro`:

```
GET|HEAD  muro .. muro.index › MuroController@index
POST      muro .. muro.store › MuroController@store
```

| Método | URL | Controlador/acción | Protección |
|---|---|---|---|
| GET | `/muro` | MuroController@index | Middleware `UsuarioLogueado` |
| POST | `/muro` | MuroController@store | Igual + validación |

El enlace "Muro" del menú lleva a `/muro`; sin sesión, el middleware redirige al login.

## 5. Tabla `mensajes` y consulta

| Columna | Tipo | Nota |
|---|---|---|
| id | integer PK | |
| muro | enum | 'vendedores' o 'usuarios' |
| titulo | varchar(64) | |
| cuerpo | varchar(255) | |
| user_id | unsigned bigint | id del vendedor o cliente; sin FK |
| fecha | datetime | fecha de publicación |

Consulta para DBeaver (mensajes con nombre del autor):

```sql
SELECT m.id, m.muro, m.titulo, m.cuerpo,
       CASE m.muro WHEN 'vendedores' THEN v.nombre_puesto ELSE c.nombre || ' ' || c.apellidos END AS autor,
       m.fecha
FROM mensajes m
LEFT JOIN vendedores v ON m.muro = 'vendedores' AND v.id = m.user_id
LEFT JOIN clientes   c ON m.muro = 'usuarios'   AND c.id = m.user_id
ORDER BY m.muro, m.fecha DESC;
```

## 6. Validación y tests

Reglas (en `MuroController@store`): `titulo` required|string|max:64; `cuerpo` required|string|max:255. Mensajes en español. La vista muestra el primer error encima del formulario y usa `old()` para conservar lo escrito. El formulario tiene además `required` y `maxlength`.

Tests (`tests/Feature/MuroTest.php`):
1. Visitante redirigido a `/login` (GET y POST).
2. Cliente ve y publica en el muro de usuarios.
3. Vendedor ve y publica en el muro de vendedores.
4. Cada muro muestra solo sus mensajes.
5. Título de 65 y cuerpo de 256 rechazados; vacíos rechazados; 64 y 255 aceptados.
6. Se guarda el `user_id` de la sesión (aunque el formulario mande otro) y la vista muestra el nombre del autor.

Resultado: 15 tests, todos en verde.

## 7. Limitaciones y mejoras

Sin paginación, sin editar/borrar, sin moderación, sin respuestas ni "me gusta". Si se borra un usuario, sus mensajes quedan como "Usuario eliminado" o "Vendedor eliminado" (consecuencia de no tener FK).

## 8. Guion de demostración

Contraseña de todos los usuarios de prueba: `password`.
1. Sin login, abrir `http://pweb26.test/muro` → redirige al login con aviso.
2. Entrar como **Cliente** `ana.garcia@example.com` → pulsar "Muro" → *Muro de usuarios* con 3 mensajes de demo.
3. Publicar un mensaje → aparece arriba con nombre, apellidos y fecha.
4. Intentar escribir más de 64 caracteres en el título → el campo no deja pasar de 64.
5. Salir y entrar como **Vendedor** `lahuerta@example.com` → "Muro" → *Muro de vendedores*; publicar y ver el nombre "La Huerta Verde".

## 9. Posibles preguntas

- **¿Por qué una tabla y no dos?** Mismos campos y misma lógica; la columna `muro` los separa.
- **¿Por qué no hay FK?** `user_id` apunta a `clientes` o a `vendedores` según el muro.
- **¿Dónde se valida?** En `MuroController@store` con `$request->validate`.
- **¿Cómo se sabe quién publica?** Del `cliente_id` / `vendedor_id` de la sesión, no del formulario.
- **¿Cómo se restringe el acceso?** El middleware `UsuarioLogueado` exige sesión y el controlador elige el muro según el tipo de usuario.
- **¿Qué pasa con un visitante?** Se le redirige a `/login`.
- **¿Y la fecha?** La guarda el controlador en `fecha` con `now()`.
