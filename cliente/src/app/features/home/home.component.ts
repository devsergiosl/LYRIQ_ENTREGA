import { Component, OnInit, inject, signal } from '@angular/core'; // Decorador, ciclo de vida, DI y señales
import { RouterLink } from '@angular/router'; // Links a canciones, artistas y listas
import { ListasService } from '../../core/services/listas.service'; // Carga las listas públicas de Lyriq
import { SpotifyService, SpotifyPlaylist } from '../../core/services/spotify.service'; // Carga las playlists destacadas de Spotify
import { AuthService } from '../../core/services/auth.service'; // Muestra/oculta el acceso rápido según el rol
import { ListaReproduccion } from '../../core/models/models'; // Tipo de las listas de Lyriq

@Component({
  selector: 'app-home', // Página de inicio de la aplicación
  standalone: true, // Sin NgModule
  imports: [RouterLink], // Links de navegación a las distintas secciones
  providers: [SpotifyService], // Instancia local para no compartir estado con el buscador de Spotify
  templateUrl: './home.component.html', // Template con el hero, playlists y acceso rápido
  styleUrl: './home.component.css', // Estilos de la página de inicio
})
export class HomeComponent implements OnInit {
  private spotify = inject(SpotifyService); // Llama a GET /api/spotify/destacadas
  private listas = inject(ListasService); // Llama a GET /api/listas/publicas
  protected auth = inject(AuthService); // protected para que el template acceda a isAdmin() y user()

  spotifyPlaylists = signal<SpotifyPlaylist[]>([]); // Playlists destacadas de Spotify
  lyriqPlaylists = signal<ListaReproduccion[]>([]); // Listas públicas de usuarios de Lyriq
  // Estados de carga separados para que cada sección muestre su propio spinner de forma independiente
  loadingSpotify = signal(false); // Spinner de la sección de Spotify
  loadingLyriq = signal(false); // Spinner de la sección de listas de Lyriq

  ngOnInit() {
    // Las dos secciones se cargan en paralelo; no hay dependencia entre ellas
    this.cargarSpotify();
    this.cargarLyriq();
  }

  private cargarSpotify() {
    this.loadingSpotify.set(true); // Activamos el spinner de Spotify
    this.spotify.destacadas().subscribe({
      next: (res) => {
        this.spotifyPlaylists.set(res); // Guardamos las playlists recibidas
        this.loadingSpotify.set(false); // Ocultamos el spinner
      },
      // Si Spotify falla (token caducado, RapidAPI down) simplemente no mostramos esa sección
      error: () => this.loadingSpotify.set(false),
    });
  }

  private cargarLyriq() {
    this.loadingLyriq.set(true); // Activamos el spinner de Lyriq
    // publicas() no requiere autenticación; cualquier visitante ve las listas públicas
    this.listas.publicas().subscribe({
      next: (res) => {
        this.lyriqPlaylists.set(res); // Guardamos las listas públicas
        this.loadingLyriq.set(false); // Ocultamos el spinner
      },
      error: () => this.loadingLyriq.set(false), // Si falla, al menos quitamos el spinner
    });
  }
}
