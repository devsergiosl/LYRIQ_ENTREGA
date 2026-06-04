import { Component, OnInit, inject, signal } from '@angular/core'; // Decorador, ciclo de vida, DI y señales
import { ActivatedRoute, Router, RouterLink } from '@angular/router'; // Ruta para leer el :id; Router para navegar tras borrar
import { ArtistasService } from '../../core/services/artistas.service'; // Carga y elimina el artista
import { AuthService } from '../../core/services/auth.service'; // Visibilidad de los botones de admin
import { Artista } from '../../core/models/models'; // Tipo del dominio

@Component({
  selector: 'app-artista-detail', // El router renderiza este componente para la ruta /artistas/:id
  standalone: true, // Sin NgModule
  imports: [RouterLink], // Links a editar y a las canciones del artista
  templateUrl: './artista-detail.component.html', // Ficha de detalle del artista
  styleUrl: './artista-detail.component.css', // Estilos del hero y la ficha de datos
})
export class ArtistaDetailComponent implements OnInit {
  private svc = inject(ArtistasService); // GET y DELETE de artistas
  private route = inject(ActivatedRoute); // Acceso a los parámetros de la URL actual
  private router = inject(Router); // Redirige al listado tras eliminar
  protected auth = inject(AuthService); // protected para que el template pueda llamar a isAdmin()

  artista = signal<Artista | null>(null); // null mientras carga o si el id no existe
  loading = signal(false); // Controla el skeleton/spinner de la vista

  ngOnInit() {
    // paramMap en lugar de snapshot para que la navegación artista→artista recargue sin destruir el componente
    this.route.paramMap.subscribe(params => {
      const id = Number(params.get('id')); // Obtenemos el id como número desde la URL
      if (id) this.cargar(id); // Ignoramos si el param no es un número válido
    });
  }

  private cargar(id: number) {
    this.loading.set(true); // Mostramos el spinner antes de la petición
    this.svc.get(id).subscribe({
      next: (a) => { this.artista.set(a); this.loading.set(false); }, // Guardamos y ocultamos el spinner
      // null explícito para que el template distinga "cargando" de "no encontrado"
      error: () => { this.artista.set(null); this.loading.set(false); },
    });
  }

  eliminar(a: Artista) {
    if (!confirm(`¿Eliminar a "${a.nombre}"?`)) return; // Pedimos confirmación antes de destruir
    this.svc.delete(a.id).subscribe({
      next: () => this.router.navigate(['/artistas']), // Volvemos al listado tras borrar con éxito
      error: () => alert('Error al eliminar. Puede tener canciones asociadas.'), // El backend protege la FK
    });
  }

  formatNumber(n: number | null | undefined): string {
    if (n == null) return '—'; // Guión largo como convención para "dato no disponible"
    return n.toLocaleString('es-ES'); // Punto como separador de miles (convención española)
  }
}
