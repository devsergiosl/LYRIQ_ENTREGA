import { Component, OnInit, inject, signal } from '@angular/core';
import { Router, RouterLink } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { CancionesService } from '../../core/services/canciones.service';
import { ListasService } from '../../core/services/listas.service';
import { PlayerService } from '../../core/services/player.service';
import { AuthService } from '../../core/services/auth.service';
import { Cancion, ListaReproduccion } from '../../core/models/models';

@Component({
  selector: 'app-canciones-list',
  standalone: true,
  imports: [RouterLink, FormsModule],
  templateUrl: './canciones-list.component.html',
  styleUrl: './canciones-list.component.css',
})
export class CancionesListComponent implements OnInit {
  private cancionesSvc = inject(CancionesService);
  private listasSvc = inject(ListasService);
  protected player = inject(PlayerService); // protected: el template necesita acceder al estado del player
  protected auth = inject(AuthService);     // protected: el template muestra/oculta controles según el rol
  private router = inject(Router);

  canciones = signal<Cancion[]>([]);
  listas = signal<ListaReproduccion[]>([]); // Listas del usuario para el selector "añadir a lista"
  loading = signal(false);
  currentPage = signal(1);
  lastPage = signal(1);
  searchQuery = signal('');
  searchActive = signal(false); // Distingue si estamos mostrando resultados de búsqueda o la paginación normal
  toastMessage = signal<{ texto: string; tipo: 'success' | 'error' } | null>(null);

  // Guardamos las referencias para poder cancelarlos antes de crear nuevos (evita condiciones de carrera)
  private searchDebounce: ReturnType<typeof setTimeout> | null = null;
  private toastTimeout: ReturnType<typeof setTimeout> | null = null;

  ngOnInit() {
    this.load(1);
    // Las listas solo existen para usuarios autenticados; si no, la petición devolvería 401
    if (this.auth.isAuthenticated()) {
      this.listasSvc.misListas().subscribe(l => this.listas.set(l));
    }
  }

  load(page: number) {
    this.loading.set(true);
    this.searchActive.set(false); // Al volver a la paginación salimos del modo búsqueda
    this.cancionesSvc.list(page, 15).subscribe({
      next: (res) => {
        this.canciones.set(res.data);
        this.currentPage.set(res.current_page);
        this.lastPage.set(res.last_page);
        this.loading.set(false);
      },
      error: () => this.loading.set(false),
    });
  }

  goPage(p: number) {
    if (p < 1 || p > this.lastPage()) return;
    this.load(p);
  }

  onSearchInput() {
    if (this.searchDebounce) clearTimeout(this.searchDebounce);
    // 350 ms: suficiente para que el usuario termine de escribir sin que note el retraso
    this.searchDebounce = setTimeout(() => {
      const q = this.searchQuery().trim();
      // Si vacía la búsqueda volvemos a la vista paginada
      if (!q) { this.load(1); return; }
      this.loading.set(true);
      this.searchActive.set(true);
      this.cancionesSvc.buscar(q).subscribe({
        next: (res) => { this.canciones.set(res); this.loading.set(false); },
        error: () => this.loading.set(false),
      });
    }, 350);
  }

  clearSearch() {
    this.searchQuery.set('');
    this.load(1);
  }

  isCurrentSong(id: number): boolean {
    // Comparamos por id porque el player y la lista tienen instancias distintas del mismo objeto
    return this.player.current()?.id === id;
  }

  playFromList(index: number) {
    this.player.playQueue(this.canciones(), index);
  }

  addToList(cancionId: number, select: HTMLSelectElement) {
    const listaId = Number(select.value);
    if (!listaId) return;
    this.listasSvc.agregarCancion(listaId, cancionId).subscribe({
      next: () => {
        select.value = ''; // Reseteamos para que el usuario pueda añadir a otra lista sin recargar
        this.showNotification('Añadida a la lista con éxito', 'success');
      },
      error: () => this.showNotification('Error al añadir la canción', 'error'),
    });
  }

  private showNotification(texto: string, tipo: 'success' | 'error') {
    if (this.toastTimeout) clearTimeout(this.toastTimeout); // Cancelamos el anterior para no solapar
    this.toastMessage.set({ texto, tipo });
    this.toastTimeout = setTimeout(() => this.toastMessage.set(null), 3000);
  }

  del(c: Cancion) {
    if (!confirm(`¿Eliminar "${c.titulo}"?`)) return;
    this.cancionesSvc.delete(c.id).subscribe({
      next: () => this.load(this.currentPage()), // Recargamos la misma página para no perder la posición
      error: () => alert('Error al eliminar'),
    });
  }
}
