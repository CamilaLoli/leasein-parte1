# Leasein - Validación de equipos

App fullstack para listar los equipos en alquiler, filtrarlos por columna y validar códigos pegados desde Excel contra la base de datos.

**Demo:** https://leasein-parte1.onrender.com
> Está en el plan gratuito de Render: si nadie la visitó hace un rato, la primera carga puede tardar unos 50 segundos.

## Tecnologías

| Capa | Herramientas |
|---|---|
| Backend | Laravel 13 - PHP 8.4 - PostgreSQL (Neon) |
| Frontend | Vue 3 - PrimeVue 4 (DataTable) - Vite - Tailwind CSS |
| Pruebas | PHPUnit (SQLite en memoria) |
| Despliegue | Docker - Render |

## Estructura

El proyecto Laravel está dentro de la carpeta `lease-equipos/`.

```
lease-equipos/
├── app/Http/Controllers/Api/EquipoController.php   # GET y POST de la API
├── app/Http/Requests/ValidarEquiposRequest.php     # validación del body (422)
├── app/Models/Equipo.php                           # normaliza el código y castea la fecha
├── database/migrations/..._create_equipos_table.php
├── database/seeders/EquipoSeeder.php               # 10 equipos de ejemplo
├── resources/js/App.vue                            # tabla, filtros y validación
├── routes/api.php
├── tests/Feature/EquipoApiTest.php
└── Dockerfile
```

## API

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/api/equipos` | Devuelve todos los equipos |
| POST | `/api/validar-equipos` | Separa los códigos que existen de los que no |

Ejemplo:

```http
POST /api/validar-equipos
Content-Type: application/json

{ "codigos": ["EQ001", "EQ002", "EQ999"] }
```

```json
{
  "encontrados": ["EQ001", "EQ002"],
  "no_encontrados": ["EQ999"]
}
```

Si `codigos` no viene o no es una lista, responde **422** con el detalle del error.

## Funcionalidades del frontend

- Tabla con PrimeVue DataTable: Código, Cliente, Tipo, Estado y Fecha de Entrega.
- Filtro por subcadena en cada columna (escribir `EQ` muestra EQ001, EQ-A12, etc.).
- Textarea para pegar códigos desde Excel (uno por línea).
- Botón **Filtrar por códigos pegados**: deja en la tabla solo las coincidencias por subcadena.
- Alerta con los códigos que no se encontraron, obtenidos de la API.

## Decisiones

- **Normalización de códigos:** se quitan espacios, se pasan a mayúsculas y se eliminan repetidos, tanto en el modelo como en la API. Así ` eq002 ` y `EQ002` cuentan como el mismo código.
- **Validación del body** con un Form Request, separada del controlador.
- **Una sola consulta** (`whereIn`) para validar todos los códigos, en lugar de una consulta por código.
- **Subcadena vs. coincidencia exacta:** el filtro de la tabla busca por subcadena, como pide el requerimiento. La alerta, en cambio, usa la respuesta de la API, que compara códigos exactos: si se pega `EQ`, la tabla muestra varios equipos, pero la alerta indica que el código `EQ` no existe como tal.
- **Seeder idempotente** (`updateOrCreate`): se puede ejecutar varias veces sin duplicar equipos. Los códigos usan formatos distintos (EQ001, EQ-A12, LP-1001, TB-310) para probar el filtro por subcadena.

## Levantar el proyecto manualmente

Requisitos: PHP 8.3 o superior (con `pdo_pgsql`), Composer, Node 22 y una base PostgreSQL.

```bash
git clone https://github.com/CamilaLoli/leasein-parte1.git
cd leasein-parte1/lease-equipos

composer install
npm install

cp .env.example .env
php artisan key:generate
```

En el `.env`, configura la base de datos:

```env
DB_CONNECTION=pgsql
DB_URL=postgresql://USUARIO:CLAVE@HOST/BASE?sslmode=require
```

> Con Neon, usa la conexión directa (sin `-pooler` en el host); las migraciones fallan con la conexión pooled.

Crea las tablas, carga los datos de ejemplo y levanta la app:

```bash
php artisan migrate --seed

php artisan serve    # terminal 1
npm run dev          # terminal 2
```

Abre http://127.0.0.1:8000

## Levantar con Docker

Desde `lease-equipos/`, con el `.env` ya configurado:

```bash
docker build -t leasein-equipos .
docker run -p 10000:10000 --env-file .env leasein-equipos
```

Abre http://localhost:10000. Al arrancar, el contenedor ejecuta las migraciones y el seeder.

El Dockerfile tiene dos etapas: Node compila el frontend y PHP 8.4 sirve la aplicación. Es el mismo que usa Render para el despliegue.

## Pruebas

```bash
php artisan test
```

Usan SQLite en memoria, así que no tocan la base real. Cubren:

- `GET /api/equipos` devuelve los 10 equipos.
- `POST /api/validar-equipos` separa encontrados y no encontrados, incluso con espacios y minúsculas.
- Un body inválido responde 422.

## Despliegue

- **Render** (Web Service con Docker, Root Directory `lease-equipos`).
- **Base de datos:** PostgreSQL en Neon.
- Variables de entorno en Render: `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `DB_CONNECTION=pgsql`, `DB_URL`, `LOG_CHANNEL=stderr`. Ninguna credencial está en el repositorio.

## Flujo de Git

- `main`: versión estable y desplegada.
- `develop`: integración.
- `feature/*`: una rama por funcionalidad (`feature/api-equipos`, `feature/frontend-tabla`), unidas a `develop` con `--no-ff`.
- Commits con Conventional Commits (`feat:`, `fix:`, `merge:`, `release:`).

## Mejoras con más tiempo

- Servir con Nginx + PHP-FPM o FrankenPHP en lugar de `artisan serve`.
- Paginación y filtros del lado del servidor para miles de equipos.
- Autenticación con Sanctum para proteger la API.
