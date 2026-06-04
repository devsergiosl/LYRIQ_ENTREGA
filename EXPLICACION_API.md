# Búsqueda e importación de canciones

La búsqueda de música usa la API gratuita de Deezer (`api.deezer.com`). No hace falta ninguna clave ni cuenta externa, las peticiones las hace el propio backend.

## Cómo funciona

### Búsqueda

El frontend llama a `GET /api/spotify/buscar?q=texto`. El backend consulta `api.deezer.com/search` y devuelve hasta 10 canciones con título, artista, álbum, duración y preview_url (fragmento de 30 s, cuando Deezer lo tiene disponible).

La vista de inicio Blade carga las playlists destacadas desde `api.deezer.com/chart/0/playlists`. Si Deezer tarda demasiado o falla, la página sigue cargando normalmente pero sin playlists.

### Importar una canción (solo admins)

Cuando un admin pulsa el botón Importar en un resultado:

1. El frontend manda `POST /api/canciones/importar` con los datos del track.
2. El backend busca o crea el género "Importado de Spotify", busca el artista por nombre (sin distinguir mayúsculas) y lo crea si no existe, y luego comprueba si ya hay una canción con ese título y ese artista. Si ya existe no la duplica, aunque sí actualiza el preview_url si la antigua no lo tenía. Si no existe, la crea con título, álbum, duración, preview_url y reproducciones a 0.

## Archivos que intervienen

### Backend (dentro de `servidor/`)
| Archivo | Qué hace |
|---|---|
| `app/Http/Controllers/Api/SpotifyApiController.php` | Método `buscar()`, consulta Deezer Search |
| `app/Http/Controllers/ApiExternaController.php` | Método `obtenerPlaylists()`, consulta Deezer Chart |
| `app/Http/Controllers/Api/CancionesApiController.php` | Método `importar()`, guarda la canción en BD |
| `routes/api.php` | Define `GET /api/spotify/buscar` y `POST /api/canciones/importar` |

### Frontend (dentro de `cliente/`)
| Archivo | Qué hace |
|---|---|
| `src/app/core/services/canciones.service.ts` | Método `importarDesdeSpotify()` e interfaces relacionadas |
| `src/app/features/spotify/spotify-buscador.component.ts` | Componente del buscador con el botón de importar |

## Arranque

Igual que siempre, dos terminales:

```bash
# Terminal 1
cd servidor
php artisan serve

# Terminal 2
cd cliente
npm start
```

## Verificación por terminal

```bash
# login como admin (necesitas jq instalado, o copia el token a mano)
TOKEN=$(curl -s -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@lyriq.com","password":"TU_PASSWORD"}' | jq -r .token)

# importar una canción de prueba
curl -X POST http://localhost:8000/api/canciones/importar \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"titulo":"Test Song","artista":"Test Artist","album":"Test Album","duracion":"03:30"}'
# devuelve 201 con created: true la primera vez
# devuelve 200 con created: false si ya existía
```

## Cosas a tener en cuenta

- Si una canción ya estaba en la base de datos pero sin preview_url, importarla de nuevo sí actualiza ese campo.
- Si un usuario que no es admin intenta llamar al endpoint directamente recibe un 403.
- El género "Importado de Spotify" se crea con popularidad 50. Se puede editar desde la vista de géneros.
- Para cambiar el género de una canción importada a algo más específico, edítala desde el panel de admin.
