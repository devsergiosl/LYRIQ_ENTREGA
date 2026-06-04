import { Component, OnInit, inject, signal } from '@angular/core'; // Decorador, ciclo de vida, DI y señales
import { DecimalPipe } from '@angular/common'; // Para formatear el número de seguidores en el template
import { RouterLink } from '@angular/router'; // Links al detalle y al formulario de edición
import { ArtistasService } from '../../core/services/artistas.service'; // CRUD de artistas
import { AuthService } from '../../core/services/auth.service'; // Muestra/oculta los controles de admin
import { Artista } from '../../core/models/models'; // Tipo del dominio

@Component({
  selector: 'app-artistas-list', // Nombre del componente en el árbol de componentes
  standalone: true, // Gestiona sus propias dependencias sin NgModule
  imports: [RouterLink, DecimalPipe], // RouterLink para los hrefs; DecimalPipe para formatear seguidores
  templateUrl: './artistas-list.component.html', // Template con la cuadrícula de artistas
  styleUrl: './artistas-list.component.css', // Estilos de la grid y las cards
})
export class ArtistasListComponent implements OnInit {
  private svc = inject(ArtistasService); // Servicio que llama a GET /api/artistas
  protected auth = inject(AuthService); // protected para que el template acceda a isAdmin()

  artistas = signal<Artista[]>([]); // Lista completa de artistas (sin paginación)
  loading = signal(false); // Spinner mientras se carga la lista

  ngOnInit() {
    this.load(); // Cargamos la lista al montar el componente
  }

  load() {
    this.loading.set(true); // Activamos el spinner
    this.svc.list().subscribe({
      next: (r) => { this.artistas.set(r); this.loading.set(false); }, // Guardamos y quitamos spinner
      error: () => this.loading.set(false), // Si falla, al menos ocultamos el spinner
    });
  }

  del(a: Artista) {
    if (!confirm(`¿Eliminar "${a.nombre}"?`)) return; // Confirmación antes de la acción irreversible
    this.svc.delete(a.id).subscribe({
      next: () => this.load(), // Recargamos el listado para reflejar el borrado
      // El backend rechaza el borrado si el artista tiene canciones; informamos al usuario del motivo
      error: () => alert('Error al eliminar el artista. Es posible que tenga canciones asociadas.'),
    });
  }
}
