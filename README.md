# API de Estudiantes con Laravel

Proyecto base en Laravel 12 para gestionar estudiantes mediante una API REST. Actualmente incluye operaciones para listar, consultar, crear, actualizar y eliminar estudiantes.

## Tecnologias usadas

- PHP 8.2 o superior
- Laravel 12
- Composer
- SQLite por defecto
- Node.js y npm
- Vite

## Requisitos previos

Antes de ejecutar el proyecto, asegúrate de tener instalado:

- `PHP 8.2+`
- `Composer`
- `Git`
- `Node.js` y `npm`

Puedes validar versiones con:

```bash
php -v
composer --version
git --version
npm -v
```

## Crear un proyecto Laravel desde cero

Si quieres crear un proyecto parecido desde cero:

```bash
composer create-project laravel/laravel api
cd api
php artisan serve
```

Si vas a trabajar con base de datos local usando SQLite:

```powershell
New-Item database/database.sqlite -ItemType File
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
```

## Clonar este proyecto

Para clonar y levantar este repositorio en otra maquina:

```bash
git clone <URL_DEL_REPOSITORIO>
cd api
composer install
npm install
```

Luego configura el entorno:

```powershell
Copy-Item .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File -Force
php artisan migrate
php artisan serve
```

## Configuracion del entorno

Este proyecto usa `SQLite` por defecto en el archivo `.env.example`.

1. Crea el archivo de entorno:

```powershell
Copy-Item .env.example .env
```

1. Crea la base de datos SQLite si no existe:

```powershell
New-Item database/database.sqlite -ItemType File -Force
```

1. Genera la key de la aplicacion:

```bash
php artisan key:generate
```

1. Ejecuta las migraciones:

```bash
php artisan migrate
```

Si prefieres MySQL o PostgreSQL, cambia las variables de conexion en `.env` antes de migrar.

## Instalacion rapida

Este proyecto ya trae un script de Composer para dejar el entorno listo.

Si usas SQLite, crea primero el archivo de base de datos:

```powershell
New-Item database/database.sqlite -ItemType File -Force
```

Luego ejecuta:

```bash
composer run setup
```

Ese comando ejecuta:

- `composer install`
- copia de `.env.example` a `.env` si no existe
- `php artisan key:generate`
- `php artisan migrate --force`
- `npm install`
- `npm run build`

## Ejecutar el proyecto

Tienes varias formas de levantar el entorno:

### Opcion 1: servidor Laravel

```bash
php artisan serve
```

La API quedara disponible normalmente en:

```text
http://127.0.0.1:8000
```

### Opcion 2: entorno de desarrollo completo

```bash
composer run dev
```

Este comando inicia:

- servidor Laravel
- cola de trabajos
- logs con `pail`
- Vite en modo desarrollo

## Estructura basica del proyecto

- `app/Http/Controllers/Api/studentController.php`: controlador principal de estudiantes
- `app/Models/Student.php`: modelo Eloquent
- `routes/api.php`: rutas de la API
- `database/migrations/`: migraciones de base de datos
- `database/database.sqlite`: base de datos local para desarrollo

## Endpoints disponibles

Base URL:

```text
http://127.0.0.1:8000/api
```

### Listar estudiantes

```http
GET /api/students
```

### Obtener un estudiante por ID

```http
GET /api/students/{id}
```

### Crear un estudiante

```http
POST /api/students
```

Ejemplo de body JSON recomendado:

```json
{
  "name": "Ale",
  "last_name": "Davila",
  "email": "ale@example.com",
  "phone": "1231231221"
}
```

### Actualizar un estudiante

```http
PUT /api/students/{id}
```

### Eliminar un estudiante

```http
DELETE /api/students/{id}
```

## Probar la API

Ejemplo con PowerShell para crear un estudiante:

```powershell
$body = @{
    name = "Ale"
    last_name = "Davila"
    email = "ale@example.com"
    phone = "1231231221"
} | ConvertTo-Json

Invoke-RestMethod `
  -Uri "http://127.0.0.1:8000/api/students" `
  -Method Post `
  -ContentType "application/json" `
  -Body $body
```

Tambien puedes probar con Postman, Insomnia o Thunder Client.

## Comandos utiles

```bash
php artisan migrate
php artisan migrate:fresh
php artisan test
php artisan route:list
composer run dev
composer run setup
npm run dev
```

## Notas importantes

- Usa `last_name` como nombre de campo recomendado en las peticiones.
- El email del estudiante debe ser unico.
- El proyecto tiene configuracion inicial para SQLite, pero puedes cambiar a MySQL o PostgreSQL editando el archivo `.env`.
- El archivo `.env` no debe subirse al repositorio.

## Documentacion oficial

- [Laravel](https://laravel.com/docs)
- [Composer](https://getcomposer.org/)
- [Vite](https://vite.dev/)

## Licencia

Este proyecto se distribuye bajo la licencia MIT.
