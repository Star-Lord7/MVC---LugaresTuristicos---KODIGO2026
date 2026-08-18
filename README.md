<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Catálogo Turístico de El Salvador

Aplicación web desarrollada con Laravel para demostrar la implementación del patrón arquitectónico MVC mediante un catálogo sencillo de lugares turísticos de El Salvador.

## Descripción

El sistema permite consultar diferentes destinos turísticos de El Salvador utilizando un archivo JSON como fuente de datos.

Los usuarios pueden:

- Consultar el listado de lugares turísticos.
- Ver información detallada de cada destino.
- Enviar una solicitud mediante un formulario de contacto.

El proyecto fue desarrollado con el objetivo de demostrar el funcionamiento del patrón MVC y el ciclo de vida de una petición HTTP en Laravel.

## Tecnologías utilizadas

- PHP
- Laravel 13
- Blade
- HTML
- CSS
- JSON

No se utiliza una base de datos, ya que los lugares turísticos son almacenados en un archivo JSON.

## Requisitos

Antes de instalar el proyecto se necesita tener instalado:

- PHP 8.2 o superior
- Composer
- Laravel
- Node.js y npm

## Instalación

### 1. Clonar el repositorio

```bash
git clone URL_DEL_REPOSITORIO
```

### 2. Entrar al proyecto

```bash
cd nombre-del-proyecto
```

### 3. Instalar las dependencias de PHP

```bash
composer install
```

### 4. Crear el archivo de configuración

Copiar el archivo `.env.example` y crear `.env`:

```bash
cp .env.example .env
```

En Windows también se puede copiar manualmente `.env.example` y cambiarle el nombre a `.env`.

### 5. Generar la clave de la aplicación

```bash
php artisan key:generate
```

### 6. Ejecutar el servidor

```bash
php artisan serve
```

La aplicación estará disponible normalmente en:

```text
http://127.0.0.1:8000
```

## Estructura MVC

El proyecto utiliza el patrón arquitectónico MVC:

### Modelo

El modelo `LugarTuristico` se encuentra en:

```text
app/Models/LugarTuristico.php
```

Su responsabilidad es acceder al archivo JSON y proporcionar los datos de los lugares turísticos.

El archivo utilizado como fuente de datos es:

```text
storage/app/data/lugares.json
```

El modelo contiene métodos para:

- Obtener todos los lugares turísticos.
- Buscar un lugar específico mediante su ID.

### Controlador

El controlador principal se encuentra en:

```text
app/Http/Controllers/LugarTuristicoController.php
```

El controlador recibe las peticiones relacionadas con los lugares turísticos.

El método `index()` obtiene todos los lugares mediante el modelo y los envía a la vista.

El método `show()` recibe el ID del lugar, solicita la información correspondiente al modelo y posteriormente envía los datos a la vista de detalle.

También existe:

```text
app/Http/Controllers/ContactoController.php
```

Este controlador se encarga de mostrar y procesar el formulario de contacto.

### Vistas

Las vistas se encuentran dentro de:

```text
resources/views/
```

Las principales vistas son:

```text
resources/views/lugares/index.blade.php
resources/views/lugares/show.blade.php
resources/views/contacto.blade.php
```

Las vistas utilizan Blade para mostrar dinámicamente la información recibida desde los controladores.

## Flujo de una petición HTTP

### Listado de lugares

Cuando el usuario visita:

```text
/lugares
```

el flujo es:

```text
Usuario
    ↓
Ruta /lugares
    ↓
LugarTuristicoController@index
    ↓
LugarTuristico::todos()
    ↓
lugares.json
    ↓
Datos retornados al controlador
    ↓
Vista lugares/index.blade.php
    ↓
Respuesta HTML al navegador
```

### Detalle de un lugar

Cuando el usuario selecciona un destino, se realiza una petición como:

```text
/lugares/1
```

El flujo es:

```text
Usuario
    ↓
Ruta /lugares/{id}
    ↓
LugarTuristicoController@show
    ↓
LugarTuristico::buscarPorId()
    ↓
lugares.json
    ↓
Lugar encontrado
    ↓
Vista lugares/show.blade.php
    ↓
Respuesta HTML al navegador
```

### Formulario de contacto

Cuando el usuario visita:

```text
/contacto
```

se muestra el formulario.

Al enviarlo mediante el método POST:

```text
POST /contacto
```

el flujo es:

```text
Usuario
    ↓
Formulario
    ↓
Ruta POST /contacto
    ↓
ContactoController@enviar
    ↓
Validación de los datos
    ↓
Vista de confirmación
    ↓
Respuesta al usuario
```

## Rutas principales

| Método | Ruta            | Acción                         |
| ------ | --------------- | ------------------------------ |
| GET    | `/`             | Redirige al catálogo           |
| GET    | `/lugares`      | Lista los lugares turísticos   |
| GET    | `/lugares/{id}` | Muestra el detalle de un lugar |
| GET    | `/contacto`     | Muestra el formulario          |
| POST   | `/contacto`     | Procesa el formulario          |

## Fuente de datos

Los datos utilizados por la aplicación se encuentran en:

```text
storage/app/data/lugares.json
```

El archivo contiene información como:

- ID
- Título
- Departamento
- Categoría
- Precio
- Horario
- Descripción
- Ubicación

## Capturas de pantalla

### Listado de lugares

Agregar aquí una captura de pantalla de la página `/lugares`.

### Detalle de un lugar

Agregar aquí una captura de pantalla de la página `/lugares/1`.

### Formulario de contacto

Agregar aquí una captura de pantalla de la página `/contacto`.

## Autor

Proyecto desarrollado como parte de una actividad evaluada sobre la implementación del patrón MVC en Laravel.
