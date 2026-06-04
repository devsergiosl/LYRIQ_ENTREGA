import { Component, OnInit, computed, inject, signal } from '@angular/core'; // Señales, computed y ciclo de vida
import { ActivatedRoute, Router, RouterLink } from '@angular/router'; // Ruta para el :id; Router para redirigir tras borrar
import { ListasService } from '../../core/services/listas.service'; // CRUD de listas y gestión de canciones en ellas
import { PlayerService } from '../../core/services/player.service'; // Reproduce la lista completa o desde un índice
import { AuthService } from '../../core/services/auth.service'; // Comprueba quién es el usuario autenticado
import { SpotifyService } from '../../core/services/spotify.service'; // Exporta la lista a Spotify
import { ListaReproduccion } from '../../core/models/models'; // Tipo del dominio

@Component({
  selector: 'app-lista-detail', // Componente de detalle de una lista de reproducción
  standalone: true, // Sin NgModule
  imports: [RouterLink], // Links a canciones y al formulario de edición
  providers: [SpotifyService], // Instancia local de SpotifyService para no interferir con el buscador
  templateUrl: './lista-detail.component.html', // Template con el hero, la tabla y las acciones
  styleUrl: './lista-detail.component.css', // Estilos del hero y la tabla de canciones
})
export class ListaDetailComponent implements OnInit {
  private svc = inject(ListasService); // GET, DELETE y gestión de canciones de la lista
  private route = inject(ActivatedRoute); // Lee el :id de la URL
  private router = inject(Router); // Redirige al listado tras borrar la lista
  private player = inject(PlayerService); // Envía la cola de canciones al reproductor
  private auth = inject(AuthService); // Necesario para determinar si la lista es del usuario actual
  private spotifySvc = inject(SpotifyService); // Instancia local para exportar la lista

  lista = signal<ListaReproduccion | null>(null); // null mientras carga o si no existe
  exportandoSpotify = signal<boolean>(false); // Bloquea el botón mientras la exportación está en curso

  // Controla si se muestran los botones de editar/borrar; lo calcula el cliente
  // para evitar un round-trip extra, pero el backend sigue validando en cada petición
  esPropia = computed<boolean>(() => {
    const l = this.lista(); // Lista cargada (puede ser null)
    const u = this.auth.user(); // Usuario autenticado (puede ser null si no hay sesión)
    return !!l && !!u && l.usuario_id === u.id; // Solo true si ambos existen y el id coincide
  });

  ngOnInit() {
    this.load(); // Cargamos los datos de la lista al montar el componente
  }

  private load() {
    const id = Number(this.route.snapshot.paramMap.get('id')); // Extraemos el id de la URL
    this.svc.get(id).subscribe(l => this.lista.set(l)); // Cargamos y guardamos la lista
  }

  playAll() {
    const canciones = this.lista()?.canciones || []; // Extraemos las canciones de la lista
    if (canciones.length > 0) this.player.playQueue(canciones, 0); // Reproducimos desde el principio
  }

  playFrom(index: number) {
    const canciones = this.lista()?.canciones || []; // Extraemos las canciones
    if (canciones.length > 0) this.player.playQueue(canciones, index); // Reproducimos desde la fila pulsada
  }

  exportarASpotify(listaActual: ListaReproduccion) {
    this.exportandoSpotify.set(true); // Bloqueamos el botón y mostramos el spinner de exportación

    this.spotifySvc.exportarLista(listaActual).subscribe({
      next: (res) => {
        this.exportandoSpotify.set(false); // Desbloqueamos el botón
        if (res.success && res.url) {
          // _blank para que el usuario no pierda su sesión en Lyriq
          window.open(res.url, '_blank');
        } else {
          alert('El servidor no pudo procesar la lista correctamente.'); // Error inesperado del servidor
        }
      },
      error: (err) => {
        this.exportandoSpotify.set(false); // Desbloqueamos aunque haya fallado
        alert('Hubo un error al exportar la lista a Spotify'); // Alerta genérica para el usuario
        console.error(err); // Detalle técnico en la consola para depuración
      }
    });
  }

  quitar(cancionId: number) {
    const l = this.lista(); // Necesitamos el id de la lista para la petición
    if (!l) return; // La lista puede no haberse cargado todavía
    if (!confirm('¿Quitar esta canción de la lista?')) return; // Confirmación antes de la acción
    // Recargamos desde el servidor para que el orden y los metadatos sean fiables
    this.svc.quitarCancion(l.id, cancionId).subscribe(() => this.load());
  }

  del() {
    const l = this.lista(); // Necesitamos el nombre y el id para el confirm y el DELETE
    if (!l) return; // Guardamos ante posible estado de carga
    if (!confirm(`¿Eliminar la lista "${l.nombre_lista}"?`)) return; // Confirmación con el nombre
    this.svc.delete(l.id).subscribe(() => this.router.navigate(['/mis-listas'])); // Volvemos al listado
  }
}
