# Informe Práctica 6 — Red social sencilla: MURO (Ecodirecto)

Parte de: Ricardo. Proyecto Laravel + SQLite. Todo está probado con `php artisan test` (15/15: 9 anteriores + 6 del muro, ver sección 6).

## 1. Resumen y grado de realización

- **Hecho:** Bloque 1-alternativo, **Muro**: un muro para vendedores y otro para usuarios (clientes). Se pueden **crear** mensajes y **visualizar** el muro.
- **No hecho:** el *Blog* (la práctica pide implementar solo uno de los dos bloques) y **editar/borrar** mensajes (no se pide; el profesor pide "no ser ambicioso").

## 2. Decisiones de diseño y por qué

- **Dos muros en una sola tabla `mensajes`** con columna `muro` ('vendedores' / 'usuarios'). Los dos muros tienen exactamente los mismos campos; duplicar tabla, modelo y vista sería repetir código sin ganar nada.
- **`user_id` sin foreign key:** según el muro apunta a `vendedores.id` o a `clientes.id`. Una FK solo puede apuntar a una tabla, así que no se puede declarar. La integridad la garantiza la aplicación (el id sale de la sesión).
- **Acceso por tipo de usuario:** se reutiliza la sesión del login de la práctica 5 (`vendedor_id` o `cliente_id`). Visitante → `/login`. Vendedor solo entra en `/muro/vendedores`; cliente solo en `/muro/usuarios`; si intenta el otro, se le redirige a su muro con un aviso.
- **`user_id` siempre desde la sesión**, nunca del formulario: así nadie puede publicar en nombre de otro (hay un test que lo intenta).
- **Fecha = `created_at`** (timestamps de Laravel), mostrada como `dd/mm/aaaa HH:MM`.
- **Una vista Blade reutilizada** (`muro/index.blade.php`) para los dos muros; solo cambia la variable `$muro`.
- Orden: más reciente primero. Sin paginación.

## 3. Archivos

| Archivo | Qué hace |
|---|---|
| `database/migrations/2026_12_11_000001_create_mensajes_table.php` | Crea la tabla `mensajes` |
| `app/Models/Mensaje.php` | Modelo; `nombreAutor()` busca el nombre en `vendedores` (`nombre_puesto`) o `clientes` (`nombre`) según `muro` |
| `app/Http/Controllers/MuroController.php` | `index` (ver muro) y `store` (publicar); validación y control de acceso |
| `resources/views/muro/index.blade.php` | Vista única: formulario arriba, mensajes debajo |
| `database/seeders/MensajesSeeder.php` | 3 mensajes de demo por muro (solo si existen vendedores y clientes) |
| `database/seeders/DatabaseSeeder.php` | **Modificado:** llama a `MensajesSeeder` |
| `routes/web.php` | **Modificado:** 2 rutas del muro |
| `resources/views/miPortal/partials/header.blade.php` | **Modificado:** enlace "Muro" en el menú |
| `tests/Feature/MuroTest.php` | Tests del muro |

## 4. Rutas nuevas

Salida real de `php artisan route:list --path=muro`:

```
GET|HEAD  muro/{muro} .. muro.index › MuroController@index
POST      muro/{muro} .. muro.store › MuroController@store
```

| Método | URL | Controlador/acción | Protección |
|---|---|---|---|
| GET | `/muro/vendedores`, `/muro/usuarios` | MuroController@index | Sesión; el tipo debe coincidir con el muro |
| POST | `/muro/vendedores`, `/muro/usuarios` | MuroController@store | Igual + validación |

El parámetro `{muro}` está restringido con `->where('muro', 'vendedores|usuarios')`; cualquier otro valor da 404.
El enlace "Muro" del menú lleva al muro del usuario logueado y, sin sesión, al login.

## 5. Tabla `mensajes` y consulta

| Columna | Tipo | Nota |
|---|---|---|
| id | integer PK | |
| muro | varchar(20) | 'vendedores' o 'usuarios' |
| user_id | unsigned bigint | id del vendedor o cliente; sin FK |
| titulo | varchar(64) | |
| cuerpo | varchar(255) | |
| created_at, updated_at | datetime | created_at = fecha de publicación |

Consulta para DBeaver (mensajes con nombre del autor):

```sql
SELECT m.id, m.muro, m.titulo, m.cuerpo,
       CASE m.muro WHEN 'vendedores' THEN v.nombre_puesto ELSE c.nombre END AS autor,
       m.created_at
FROM mensajes m
LEFT JOIN vendedores v ON m.muro = 'vendedores' AND v.id = m.user_id
LEFT JOIN clientes   c ON m.muro = 'usuarios'   AND c.id = m.user_id
ORDER BY m.muro, m.created_at DESC;
```

## 6. Validación y tests

Reglas (en `MuroController@store`): `titulo` required|max:64; `cuerpo` required|max:255. Mensajes en español ("El título no puede tener más de 64 caracteres.", "El campo titulo es obligatorio."). La vista usa `old()` para conservar lo escrito y `@error` para mostrar el fallo bajo cada campo.

Tests (`tests/Feature/MuroTest.php`):
1. Visitante redirigido a `/login` (GET y POST).
2. Cliente ve y publica en el muro de usuarios.
3. Vendedor ve y publica en el muro de vendedores.
4. Cliente no entra al muro de vendedores (ni publica) y al revés.
5. Título de 65 y cuerpo de 256 rechazados; vacíos rechazados; 64 y 255 aceptados.
6. Se guarda el `user_id` de la sesión (aunque el formulario mande otro) y la vista muestra el nombre del autor.

Resultado: 15 tests, todos en verde (los 9 anteriores siguen pasando).

## 7. Limitaciones y mejoras

Sin paginación, sin editar/borrar, sin moderación, sin respuestas ni "me gusta". Un usuario con sesión de cliente y de vendedor a la vez no es posible (el login borra la otra). Si se borra un usuario, sus mensajes quedan como "Desconocido" (consecuencia de no tener FK).

## 8. Guion de demostración

Contraseña de todos los usuarios de prueba: `password`.
1. Sin login, abrir `http://pweb26.test/muro/usuarios` → redirige al login con aviso.
2. Entrar como **Cliente** `ana.garcia@example.com` / `password` → pulsar "Muro" en el menú → se ve el *Muro de usuarios* con 3 mensajes de demo.
3. Publicar un mensaje → aparece arriba con "Ana" y la fecha.
4. Probar un título de más de 64 caracteres → error en español y se conserva lo escrito.
5. Escribir en la barra `http://pweb26.test/muro/vendedores` → redirige a tu muro con aviso.
6. Salir y entrar como **Vendedor** `lahuerta@example.com` / `password` → "Muro" → *Muro de vendedores*; publicar y ver el nombre "La Huerta Verde".

## 9. Posibles preguntas

- **¿Por qué una tabla y no dos?** Mismos campos y misma lógica; la columna `muro` los separa. Menos código.
- **¿Por qué no hay FK?** `user_id` apunta a `clientes` o a `vendedores` según el muro; una FK solo apunta a una tabla.
- **¿Dónde se valida?** En `MuroController@store` con `$request->validate`, y la BBDD limita además la longitud de las columnas.
- **¿Cómo se sabe quién publica?** Del `cliente_id` / `vendedor_id` de la sesión, no del formulario.
- **¿Cómo se restringe el acceso?** `sinAcceso()` en el controlador comprueba el tipo de sesión contra el muro pedido.
- **¿Qué pasa con un visitante?** Se le redirige a `/login`.
- **¿Y la fecha?** Es `created_at`, que Laravel rellena solo.
