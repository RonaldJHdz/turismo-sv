# 🇸🇻 Catálogo Turístico de El Salvador — Patrón MVC en Laravel

Aplicación web que muestra un catálogo de lugares turísticos de El Salvador usando **archivos JSON** como fuente de datos. Proyecto académico para demostrar el patrón **Modelo–Vista–Controlador (MVC)**, el enrutamiento y el ciclo de vida de una petición HTTP en Laravel.

## Funcionalidades

- Listado de destinos turísticos leídos desde `database/data/lugares.json`.
- Filtros por texto, departamento y categoría.
- Detalle de cada lugar: título, departamento, categoría, precios, horario, ubicación, mejor época y actividades.
- Formulario de contacto con validación; guarda las solicitudes en `storage/app/contactos.json`.
- Pruebas automáticas (PHPUnit) de las rutas principales.

## Requisitos

- PHP 8.2 o superior (con extensiones `mbstring`, `xml`, `curl`, `zip`)
- Composer 2.x
- Git

> No requiere base de datos: todo funciona con archivos JSON.

## Instalación

```bash
# 1. Clonar el repositorio
git clone https://github.com/ronaldjhdz/turismo-sv.git
cd turismo-sv

# 2. Instalar dependencias de PHP
composer install

# 3. Crear el archivo de entorno y la clave de la aplicación
cp .env.example .env
php artisan key:generate

# 4. Levantar el servidor de desarrollo
php artisan serve
```

Abre <http://127.0.0.1:8000>.

Ejecutar las pruebas: `php artisan test`

## Estructura relevante

```
app/
├── Http/Controllers/
│   ├── LugarController.php      ← Controlador: index() y show()
│   └── ContactoController.php   ← Controlador: create() y store()
└── Models/
    ├── Lugar.php                ← Modelo: lee y filtra lugares.json
    └── Contacto.php             ← Modelo: guarda contactos.json
database/data/lugares.json       ← Datos de prueba (9 destinos)
resources/views/
├── layouts/app.blade.php        ← Plantilla base
├── lugares/index.blade.php      ← Vista: listado
├── lugares/show.blade.php       ← Vista: detalle
└── contacto.blade.php           ← Vista: formulario
routes/web.php                   ← Enrutamiento
tests/Feature/LugarTest.php      ← Pruebas
```

## 🛣️ Rutas

| Método | URI              | Controlador@método         | Nombre            |
|--------|------------------|----------------------------|-------------------|
| GET    | `/`              | Redirige a `/lugares`      | —                 |
| GET    | `/lugares`       | `LugarController@index`    | `lugares.index`   |
| GET    | `/lugares/{id}`  | `LugarController@show`     | `lugares.show`    |
| GET    | `/contacto`      | `ContactoController@create`| `contacto.create` |
| POST   | `/contacto`      | `ContactoController@store` | `contacto.store`  |

## 🔄 Flujo MVC implementado

### Responsabilidad de cada capa

| Capa | Archivos | Responsabilidad |
|------|----------|-----------------|
| **Modelo** | `Lugar.php`, `Contacto.php` | Acceder y manipular los datos (leer/filtrar/guardar JSON). No conoce HTTP ni HTML. |
| **Vista** | `resources/views/*.blade.php` | Presentar los datos al usuario con Blade. No contiene lógica de negocio. |
| **Controlador** | `LugarController`, `ContactoController` | Recibir la petición, validar, pedir datos al modelo y elegir la vista. |

### Ciclo de vida de una petición: `GET /lugares/1`

```
 Navegador
    │  1. GET /lugares/1
    ▼
 public/index.php        (punto de entrada único; arranca Laravel)
    ▼
 HTTP Kernel + Middleware (sesión, cookies, CSRF…)
    ▼
 routes/web.php          2. El router asocia la URI con LugarController@show
    ▼
 LugarController::show() 3. El controlador recibe {id} = 1
    ▼
 Lugar::find(1)          4. El MODELO lee lugares.json y devuelve el array del lugar
    ▼
 view('lugares.show')    5. El controlador envía los datos a la VISTA (Blade)
    ▼
 Respuesta HTTP 200 (HTML) → Navegador
```

Si el id no existe, el controlador ejecuta `abort_if(..., 404)` y Laravel devuelve la página de error 404.

### Flujo de datos del formulario: `POST /contacto`

1. El usuario llena el formulario (vista `contacto.blade.php`, con token `@csrf`).
2. El router envía la petición a `ContactoController@store`.
3. El controlador **valida** los datos (`$request->validate()`). Si fallan, redirige con errores y el formulario conserva lo escrito con `old()`.
4. Si son válidos, el controlador llama a `Contacto::guardar()` (modelo), que escribe en `storage/app/contactos.json`.
5. El controlador redirige a `/contacto` con un mensaje flash, mostrado por la vista (patrón *Post/Redirect/Get*).

## Capturas de pantalla

| Listado | Detalle | Contacto |
|---------|---------|----------|
| ![Listado](docs/capturas/listado.png) | ![Detalle](docs/capturas/detalle.png) | ![Contacto](docs/capturas/contacto.png) |

## Nota sobre los datos

Los precios, horarios y descripciones son **referenciales** y se usan únicamente con fines de la actividad.
