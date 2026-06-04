# Lyriq Frontend (Angular 17)

Cliente Angular para la API REST de Lyriq (Laravel + Sanctum).

## Stack

- **Angular 17** con componentes standalone, signals, lazy loading
- **Laravel** como backend (proyecto Lyriq con cambios incluidos en `../lyriq-api-changes`)
- **Sanctum** para autenticación con Bearer tokens

## Estructura

```
src/app/
├── app.component.ts          # raíz
├── app.config.ts             # providers (HttpClient + router + interceptor)
├── app.routes.ts             # rutas con lazy loading
├── core/
│   ├── models/models.ts      # interfaces TypeScript (Cancion, Artista, Genero, etc.)
│   ├── services/             # servicios HTTP + reproductor
│   │   ├── auth.service.ts
│   │   ├── canciones.service.ts
│   │   ├── artistas.service.ts
│   │   ├── generos.service.ts
│   │   ├── listas.service.ts
│   │   └── player.service.ts # reproductor con cola, signals
│   ├── guards/auth.guard.ts
│   └── interceptors/auth.interceptor.ts  # añade Bearer + maneja 401
├── features/
│   ├── auth/         # login, register
│   ├── canciones/    # lista + form
│   ├── artistas/     # lista + form
│   ├── generos/      # lista + form
│   └── listas/       # lista + detalle + form
└── shared/components/
    ├── navbar/       # barra superior
    └── player/       # barra de reproductor inferior
```

## Cómo arrancar

### 1) Levanta el backend primero

Sigue las instrucciones en `../lyriq-api-changes/README.md` para aplicar los cambios sobre tu proyecto Lyriq y arrancar `php artisan serve` en `http://localhost:8000`.

### 2) Instala dependencias del frontend

Desde la carpeta `lyriq-frontend/`:

```bash
npm install
```

### 3) (Opcional) Ajusta la URL de la API

En `src/environments/environment.ts` cambia `apiUrl` si tu Laravel no está en `http://localhost:8000`.

### 4) Arranca Angular

```bash
npm start
```

Abre `http://localhost:4200`.

## Funcionalidades

### Públicas
- Listado de canciones con búsqueda y paginación
- Listado de artistas y géneros
- Login / registro

### Autenticadas
- CRUD completo de canciones, artistas y géneros
- Crear / editar / eliminar listas de reproducción propias
- Añadir y quitar canciones de las listas
- **Reproductor:** cola, play / pausa, siguiente / anterior, barra de progreso

> Importante: Lyriq no almacena archivos de audio, por lo que el reproductor **simula** la reproducción con un temporizador. Cuando integres archivos de audio reales (campo `url_audio` en `canciones`), solo tienes que añadir un `HTMLAudioElement` dentro de `PlayerService` — la API pública del servicio no cambia.

## Cómo se conecta con Lyriq

1. Al hacer login, el `AuthService` guarda en `localStorage` el token devuelto por `POST /api/login`.
2. El `authInterceptor` añade `Authorization: Bearer <token>` y `Accept: application/json` a todas las peticiones HTTP.
3. Si una respuesta llega con 401, el interceptor borra la sesión y redirige a `/login`.
4. Cada feature usa su servicio (`CancionesService`, `ArtistasService`, etc.) que llama a `http://localhost:8000/api/...`.

## Cosas que puedes mejorar fácilmente

- Añadir un campo `url_audio` a `canciones` en la migración y en el formulario para reproducir archivos reales.
- Sustituir los `alert()` y `confirm()` por un sistema de toasts y modales propios.
- Añadir subida de imágenes (portada de canción, foto de artista) con el storage de Laravel.
- Añadir un dashboard de admin con estadísticas (canciones más reproducidas, etc.).
