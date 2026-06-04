# Lyriq · Backend Laravel + Frontend Angular

```
proyecto-final/
├── servidor/            ← Backend Laravel 10 (API REST + tu app monolítica original)
└── cliente/   ← Frontend Angular 17 standalone
```

---

### Arrancar Servidor

```bash
cd servidor

# 1. Instalar dependencias
composer install

# 2. Instalar dependencias JS (para Vite)
npm install

# 3. Copiar .env en caso de no aparecer
cp .env.example .env
php artisan key:generate

# 4. Configura .env (BD MySQL/SQLite, etc.)
# DB_CONNECTION=mysql
# DB_DATABASE=lyriq
# DB_USERNAME=root
# DB_PASSWORD=abc123..

# 5. Migrar (no hace falta porque dentro de la aplicación puedes importar canciones desde la api externa)
php artisan migrate
# php artisan db:seed

# 6. Arrancar el servidor
php artisan serve
```

Backend escuchando en **http://localhost:8000**.

### Arrancar cliente

```bash
cd cliente

# 1. Instalar dependencias
npm install

# 2. Arrancar
npm start
```

Frontend escuchando en **http://localhost:4200**.

---

## Comprobación que la API funciona

```bash
# Listar canciones (público)
curl http://localhost:8000/api/canciones

# Registrar usuario
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"name":"Test","email":"test@test.com","password":"123456","password_confirmation":"123456"}'
```

El segundo comando devolverá un `token` que Angular usa automáticamente al hacer login desde su pantalla.

---

## Endpoints de la API

### Públicos
| Método | Ruta | Descripción |
|---|---|---|
| POST | `/api/login` | Iniciar sesión |
| POST | `/api/register` | Registrarse |
| GET | `/api/canciones?per_page=15&page=1` | Listar canciones (paginado) |
| GET | `/api/canciones/buscar?q=texto` | Buscar canciones |
| GET | `/api/canciones/{id}` | Ver canción |
| GET | `/api/artistas` | Listar artistas |
| GET | `/api/artistas/{id}` | Ver artista |
| GET | `/api/generos` | Listar géneros |
| GET | `/api/generos/{id}` | Ver género |
| GET | `/api/planes` | Listar planes de suscripción |

### Protegidos (header `Authorization: Bearer <token>`)
| Método | Ruta | Descripción |
|---|---|---|
| GET | `/api/me` | Usuario actual |
| POST | `/api/logout` | Cerrar sesión |
| POST/PUT/DELETE | `/api/canciones[/{id}]` | CRUD canciones |
| POST/PUT/DELETE | `/api/artistas[/{id}]` | CRUD artistas |
| POST/PUT/DELETE | `/api/generos[/{id}]` | CRUD géneros |
| GET | `/api/mis-listas` | Listas del usuario actual |
| GET | `/api/listas/{id}` | Ver lista con canciones |
| POST | `/api/listas` | Crear lista |
| PUT | `/api/listas/{id}` | Editar lista |
| DELETE | `/api/listas/{id}` | Eliminar lista |
| POST | `/api/listas/{id}/canciones` body: `{"cancion_id": N}` | Añadir canción a lista |
| DELETE | `/api/listas/{id}/canciones/{cancion_id}` | Quitar canción de lista |

---

## Funcionalidades del frontend

- Autenticación con token Sanctum (login + registro)
- CRUD completo de canciones, artistas y géneros
- Listas de reproducción privadas/públicas con añadir/quitar canciones
- Búsqueda de canciones con debounce
- Paginación
- Reproductor inferior tipo Spotify con cola, play/pausa, anterior/siguiente, barra de progreso
- Tema oscuro
- Lazy loading en todas las rutas

> Lyriq no almacena archivos de audio. El reproductor simula la reproducción avanzando una barra con un temporizador. Cuando añadas `url_audio` a las canciones, basta con enchufar un `HTMLAudioElement` en `cliente/src/app/core/services/player.service.ts`.

--

## Búsqueda de música (Deezer)

El buscador de música (sección **Spotify** en el frontend y la vista de inicio) usa la **API gratuita de Deezer** — no requiere ninguna clave de API ni cuenta de RapidAPI. Las llamadas se hacen directamente desde el backend a `api.deezer.com`.

- `GET /api/spotify/buscar?q=texto` → busca tracks en Deezer
- La vista de inicio (`/inicio`) muestra playlists del chart de Deezer
- Los admins pueden importar canciones encontradas a la BD de Lyriq con `POST /api/canciones/importar`
