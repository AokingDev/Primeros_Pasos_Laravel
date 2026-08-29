# Documentación del proyecto — Gestión de Tareas (To-Do List)

Este documento describe cada archivo relevante del proyecto, siguiendo el mismo orden de los pasos solicitados originalmente: configuración inicial, base de datos, modelo, rutas/controlador y vistas.

## 1. Configuración inicial

### `.env`
**Ubicación:** `todo-app/.env`
**Qué hace:** Define las variables de entorno de la aplicación, incluida la conexión a la base de datos.
**Explicación:** Se configuró `DB_CONNECTION=mysql` apuntando al contenedor de Docker `mi_base_de_datos` (`127.0.0.1:3306`), con la base `mi_app_db`, usuario `usuario` y contraseña `password123`.

## 2. Base de datos

### `database/migrations/2026_08_29_031639_create_tasks_table.php`
**Ubicación:** `todo-app/database/migrations/2026_08_29_031639_create_tasks_table.php`
**Qué hace:** Migración que crea la tabla `tasks` en la base de datos.
**Explicación:** Define las columnas `id` (clave primaria autoincremental), `title` (string, obligatorio), `description` (text, nullable/opcional), `completed` (boolean, por defecto `false`) y los timestamps automáticos `created_at`/`updated_at`. Se ejecutó con `php artisan migrate` contra la base MySQL levantada en Docker.

## 3. Modelo

### `app/Models/Task.php`
**Ubicación:** `todo-app/app/Models/Task.php`
**Qué hace:** Modelo Eloquent que representa una fila de la tabla `tasks`.
**Explicación:** Define `protected $fillable = ['title', 'description', 'completed']` para permitir la asignación masiva de esos tres campos (por ejemplo desde `Task::create($validated)`), evitando el error de "mass assignment" de Eloquent.

## 4. Rutas y controlador

### `routes/web.php`
**Ubicación:** `todo-app/routes/web.php`
**Qué hace:** Define las rutas HTTP de la aplicación.
**Explicación:** `Route::resource('tasks', TaskController::class)` genera automáticamente las 7 rutas estándar (index, create, store, show, edit, update, destroy) para el recurso `tasks`. Además, `Route::redirect('/', '/tasks')` hace que la raíz del sitio redirija directamente al listado de tareas.

### `app/Http/Controllers/TaskController.php`
**Ubicación:** `todo-app/app/Http/Controllers/TaskController.php`
**Qué hace:** Controlador resource que contiene toda la lógica de negocio del CRUD de tareas.
**Explicación:**
- `index()`: obtiene todas las tareas (`Task::latest()->get()`) y las envía a la vista `tasks.index`.
- `create()`: muestra el formulario de creación (`tasks.create`).
- `store()`: valida los datos del formulario (`title` obligatorio, `description` opcional, `completed` booleano) y crea el registro.
- `show()`: muestra el detalle de una tarea (`tasks.show`) usando route model binding.
- `edit()`: muestra el formulario de edición (`tasks.edit`) precargado con los datos de la tarea.
- `update()`: valida y actualiza una tarea existente.
- `destroy()`: elimina una tarea de la base de datos.
Todas las acciones de escritura redirigen al listado con un mensaje flash de éxito (`session('success')`).

## 5. Vistas (Blade)

### `resources/views/layout.blade.php`
**Ubicación:** `todo-app/resources/views/layout.blade.php`
**Qué hace:** Plantilla base HTML compartida por todas las vistas.
**Explicación:** Define la estructura común (`<head>`, encabezado, contenedor principal) y los estilos CSS con una paleta de tonos azules (variables `--blue-900` a `--blue-50`) para botones, tarjetas, tablas, formularios, badges de estado y alertas. Las demás vistas la extienden con `@extends('layout')` y `@section('content')`.

### `resources/views/tasks/index.blade.php`
**Ubicación:** `todo-app/resources/views/tasks/index.blade.php`
**Qué hace:** Lista todas las tareas registradas.
**Explicación:** Muestra una tabla con título y estado (badge "Completada"/"Pendiente") de cada tarea, con botones para ver, editar o eliminar (este último mediante un formulario con método `DELETE` y confirmación en JavaScript).

### `resources/views/tasks/create.blade.php`
**Ubicación:** `todo-app/resources/views/tasks/create.blade.php`
**Qué hace:** Formulario para crear una nueva tarea.
**Explicación:** Envía una petición `POST` a `tasks.store` con los campos `title`, `description` y un checkbox `completed`.

### `resources/views/tasks/edit.blade.php`
**Ubicación:** `todo-app/resources/views/tasks/edit.blade.php`
**Qué hace:** Formulario para editar una tarea existente.
**Explicación:** Igual al formulario de creación, pero precargado con los valores actuales de la tarea y enviado como `PUT` (spoofed con `@method('PUT')`) a `tasks.update`.

### `resources/views/tasks/show.blade.php`
**Ubicación:** `todo-app/resources/views/tasks/show.blade.php`
**Qué hace:** Muestra el detalle completo de una tarea.
**Explicación:** Presenta título, estado, descripción y fechas de creación/actualización, con accesos directos para editar, volver al listado o eliminar la tarea.

## 6. Funcionalidad básica

Con los archivos anteriores, el controlador cubre las seis operaciones pedidas: listar todas las tareas, crear una nueva, mostrar una en detalle, editar/actualizar una existente y eliminarla. El flujo se probó de extremo a extremo (crear, listar, ver, actualizar y eliminar) contra la base de datos MySQL real levantada con Docker Compose.
