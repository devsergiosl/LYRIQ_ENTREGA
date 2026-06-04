import { Component, OnInit, inject, signal } from '@angular/core'; // Decorador, ciclo de vida, DI y señales
import { RouterLink } from '@angular/router'; // Links al detalle y al formulario de edición
import { GenerosService } from '../../core/services/generos.service'; // CRUD de géneros
import { AuthService } from '../../core/services/auth.service'; // Muestra/oculta los controles de admin
import { Genero } from '../../core/models/models'; // Tipo del dominio

@Component({
  selector: 'app-generos-list', // Listado de todos los géneros musicales
  standalone: true, // Sin NgModule
  imports: [RouterLink], // Links al detalle y al formulario de edición de cada género
  templateUrl: './generos-list.component.html', // Template con la tabla de géneros
  styleUrl: './generos-list.component.css', // Estilos de la tabla
})
export class GenerosListComponent implements OnInit {
  private svc = inject(GenerosService); // Llama a GET /api/generos y DELETE /api/generos/:id
  protected auth = inject(AuthService); // protected para que el template acceda a isAdmin()

  generos = signal<Genero[]>([]); // Lista completa de géneros (sin paginación)
  loading = signal(false); // Spinner mientras carga

  ngOnInit() {
    this.load(); // Cargamos al montar el componente
  }

  load() {
    this.loading.set(true); // Activamos el spinner
    this.svc.list().subscribe({
      next: (r) => { this.generos.set(r); this.loading.set(false); }, // Guardamos y quitamos spinner
      error: () => this.loading.set(false), // Si falla, al menos ocultamos el spinner
    });
  }

  del(g: Genero) {
    if (!confirm(`¿Eliminar "${g.nombre}"?`)) return; // Confirmación antes de la acción irreversible
    this.svc.delete(g.id).subscribe({
      // Géneros no tiene paginación, así que recargamos la lista completa
      next: () => this.load(),
      error: () => alert('Error al eliminar'), // El backend puede rechazarlo si tiene artistas o canciones asociadas
    });
  }
}
