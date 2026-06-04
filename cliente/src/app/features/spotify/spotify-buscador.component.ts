import { Component, OnInit, inject, signal } from '@angular/core'; // Decorador, ciclo de vida, DI y señales
import { FormsModule } from '@angular/forms'; // ngModel para el input de búsqueda
import { SpotifyService, SpotifyCancion, SpotifyPlaylist } from '../../core/services/spotify.service'; // Búsqueda e importación desde Spotify
import { PlayerService } from '../../core/services/player.service'; // Reproduce el preview de la canción
import { CancionesService } from '../../core/services/canciones.service'; // Importa la canción a la BD de Lyriq
import { AuthService } from '../../core/services/auth.service'; // Controla la visibilidad del botón importar
import { Cancion } from '../../core/models/models'; // Tipo de la BD para construir el objeto fake del player

type ImportStatus = 'idle' | 'importing' | 'imported' | 'existed' | 'error'; // Estado de importación por fila

@Component({
  selector: 'app-spotify-buscador', // Buscador de canciones en Spotify con opción de importar
  standalone: true, // Sin NgModule
  imports: [FormsModule], // ngModel para el campo de búsqueda
  templateUrl: './spotify-buscador.component.html', // Template con búsqueda, resultados y playlists destacadas
  styleUrl: './spotify-buscador.component.css', // Estilos del buscador y las tarjetas de resultado
})
export class SpotifyBuscadorComponent implements OnInit {
  private svc = inject(SpotifyService); // Busca canciones y carga playlists destacadas vía RapidAPI
  private player = inject(PlayerService); // Reproduce el preview sin crear una canción real en la BD
  private cancionesSvc = inject(CancionesService); // Endpoint de importación desde Spotify
  protected auth = inject(AuthService); // protected para que el template muestre el botón solo a admins

  query = signal(''); // Texto del campo de búsqueda
  ultimaQuery = signal(''); // Guarda la última búsqueda para mostrarla en los resultados
  resultados = signal<SpotifyCancion[]>([]); // Canciones devueltas por la búsqueda
  playlists = signal<SpotifyPlaylist[]>([]); // Playlists destacadas de Spotify para la sección inferior
  loading = signal(false); // Spinner de búsqueda
  loadingPlaylists = signal(false); // Spinner de playlists destacadas (carga independiente)
  busquedaHecha = signal(false); // true tras la primera búsqueda; evita mostrar "sin resultados" al entrar
  errorMsg = signal<string | null>(null); // Error de búsqueda (RapidAPI down, clave inválida, etc.)

  private importStates = signal<Map<number, ImportStatus>>(new Map()); // Estado de importación por índice de fila

  importStatus(index: number): ImportStatus {
    return this.importStates().get(index) ?? 'idle'; // idle si la fila no ha iniciado importación
  }

  ngOnInit() {
    this.cargarDestacadas(); // Cargamos las playlists destacadas al entrar sin esperar una búsqueda
  }

  /**
   * Construye un objeto Cancion "virtual" para que el PlayerService pueda
   * reproducir el preview sin que la canción exista en la BD (id = -1).
   */
  reproducir(c: SpotifyCancion) {
    if (!c.preview_url) return; // Spotify no siempre devuelve preview; omitimos si no hay
    const fake: Cancion = {
      id: -1, // Id ficticio para que el player no lo confunda con una canción de la BD
      titulo: c.titulo,
      artista_id: 0, // No existe en la BD; valor de relleno
      genero_id: 0, // Ídem
      duracion: c.duracion,
      preview_url: c.preview_url, // URL del preview de 30 segundos de Spotify
      artista: c.artistas.length > 0
        ? { id: 0, nombre: c.artistas[0].nombre, genero_id: 0 } as any // Primer artista como objeto parcial
        : undefined, // Si no hay artistas, dejamos undefined
    };
    this.player.playSingle(fake); // Reproducimos el preview como si fuera una canción normal
  }

  buscar() {
    const q = this.query().trim(); // Eliminamos espacios del input
    if (q.length < 2) return; // Exigimos al menos 2 caracteres para evitar búsquedas vacías

    this.loading.set(true); // Mostramos el spinner
    this.errorMsg.set(null); // Limpiamos errores de búsquedas anteriores
    this.ultimaQuery.set(q); // Guardamos la query para mostrarla en la cabecera de resultados
    this.importStates.set(new Map()); // Reseteamos todos los estados de importación al buscar de nuevo

    this.svc.buscar(q).subscribe({
      next: (res) => {
        this.resultados.set(res.canciones); // Guardamos los resultados de la búsqueda
        this.busquedaHecha.set(true); // A partir de aquí ya podemos mostrar "sin resultados"
        this.loading.set(false); // Ocultamos el spinner
      },
      error: (err) => {
        this.loading.set(false); // Ocultamos el spinner aunque haya fallado
        this.errorMsg.set(
          err?.error?.message || 'Error al buscar en Spotify. Comprueba que RAPIDAPI_KEY está configurada.'
        );
      },
    });
  }

  /**
   * Solo accesible para admins; el backend lo valida con middleware admin.api.
   */
  importar(c: SpotifyCancion, index: number) {
    this.setImportStatus(index, 'importing'); // Marcamos la fila como "importando"

    const payload = {
      titulo:      c.titulo, // Título de la canción en Spotify
      artista:     c.artistas[0]?.nombre ?? 'Desconocido', // Nombre del primer artista o fallback
      album:       c.album, // Álbum al que pertenece
      duracion:    c.duracion, // Duración en formato MM:SS
      preview_url: c.preview_url, // URL del preview para poder reproducirla en Lyriq
      anio:        null, // Spotify no devuelve el año en esta versión de la API; lo dejamos vacío
    };

    this.cancionesSvc.importarDesdeSpotify(payload).subscribe({
      next: (res) => {
        this.setImportStatus(index, res.created ? 'imported' : 'existed'); // 'existed' si ya estaba en la BD
      },
      error: () => {
        this.setImportStatus(index, 'error'); // Marcamos la fila con el estado de error
      },
    });
  }

  private setImportStatus(index: number, status: ImportStatus) {
    this.importStates.update(m => {
      const next = new Map(m); // Clonamos el Map para no mutar el signal directamente
      next.set(index, status); // Actualizamos el estado de la fila concreta
      return next; // El signal detecta el cambio porque es una nueva referencia
    });
  }

  private cargarDestacadas() {
    this.loadingPlaylists.set(true); // Spinner de la sección de destacadas
    this.svc.destacadas().subscribe({
      next: (res) => {
        this.playlists.set(res); // Guardamos las playlists destacadas
        this.loadingPlaylists.set(false); // Ocultamos el spinner
      },
      error: () => this.loadingPlaylists.set(false), // Si falla, simplemente no mostramos la sección
    });
  }
}
