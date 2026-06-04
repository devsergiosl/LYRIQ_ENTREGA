import { Component, OnInit, inject, signal } from '@angular/core'; // Decorador, ciclo de vida, DI y señales
import { RouterLink } from '@angular/router'; // Link al detalle de cada lista
import { ListasService } from '../../core/services/listas.service'; // Carga las listas del usuario
import { ListaReproduccion } from '../../core/models/models'; // Tipo del dominio

@Component({
  selector: 'app-listas-list', // Nombre del componente en el árbol
  standalone: true, // Sin NgModule
  imports: [RouterLink], // Solo necesita los links al detalle
  templateUrl: './listas-list.component.html', // Template con la cuadrícula de listas
  styleUrl: './listas-list.component.css', // Estilos de las cards de lista
})
export class ListasListComponent implements OnInit {
  private svc = inject(ListasService); // Servicio que llama a GET /api/mis-listas

  listas = signal<ListaReproduccion[]>([]); // Listas del usuario autenticado
  loading = signal(false); // Spinner mientras carga

  ngOnInit() {
    this.loading.set(true); // Activamos el spinner antes de la petición
    // misListas() filtra por usuario autenticado en el servidor; esta vista no muestra listas públicas ajenas
    this.svc.misListas().subscribe({
      next: (r) => { this.listas.set(r); this.loading.set(false); }, // Guardamos y quitamos spinner
      error: () => this.loading.set(false), // Si falla, ocultamos el spinner igualmente
    });
  }
}
