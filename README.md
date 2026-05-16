# Tickets API

API REST para gestión de tickets de incidentes y asignación de dispositivos tecnológicos, desarrollada con Laravel 11, Docker y MySQL.

## Tecnologías

- PHP 8.3
- Laravel 11
- MySQL
- Docker + Docker Compose
- Laravel Sanctum (autenticación)
- Sentry (monitoreo de errores)
- Discord Webhooks (alertas)

## Requisitos previos

- Docker
- Docker Compose

## Instalación

1. Clona el repositorio:
```bash
git clone <tu-repositorio>
cd tickets-api
```

2. Copia el archivo de entorno:
```bash
cp .env.example .env
```

3. Configura las variables de entorno en `.env` (ver sección Variables de entorno)

4. Levanta los contenedores:
```bash
docker compose up -d --build
```

5. Ejecuta las migraciones:
```bash
docker compose exec app php artisan migrate
```

6. Genera la clave de la aplicación:
```bash
docker compose exec app php artisan key:generate
```

La API estará disponible en `http://localhost:8000`

## Variables de entorno

```env
APP_NAME=Laravel
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=tu_host
DB_PORT=3306
DB_DATABASE=tu_base_de_datos
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password

DISCORD_WEBHOOK_URL=https://discord.com/api/webhooks/...
SENTRY_LARAVEL_DSN=https://...@sentry.io/...
```

## Endpoints

### Autenticación

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| POST | /api/register | Registrar usuario |
| POST | /api/login | Iniciar sesión |

### Tickets (requieren autenticación)

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | /api/tickets | Obtener todos los tickets |
| GET | /api/tickets/{id} | Obtener ticket por ID |
| POST | /api/tickets | Crear ticket |
| PUT | /api/tickets/{id} | Actualizar ticket |
| DELETE | /api/tickets/{id} | Eliminar ticket |

### Dispositivos (requieren autenticación)

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | /api/devices | Obtener dispositivos |
| POST | /api/devices/assign | Asignar dispositivo |

## Autenticación

La API usa Laravel Sanctum. Para endpoints protegidos incluye el token en el header: