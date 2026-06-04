import { Component, OnInit, inject, signal } from '@angular/core'; // Decorador, ciclo de vida, DI y señales
import { ActivatedRoute, Router, RouterLink } from '@angular/router'; // Ruta activa para leer el id; Router para navegar tras borrar
import { CancionesService } from '../../core/services/canciones.service'; // Carga y elimina la canción
import { PlayerService } from '../../core/services/player.service'; // Reproduce el preview
import { AuthService } from '../../core/services/auth.service'; // Controla la visibilidad de los botones de admin
import { Cancion } from '../../core/models/models'; // Tipo del dominio

@Component({
  selector: 'app-cancion-detail', // Elemento que usa el router para renderizar esta vista
  standalone: true, // Sin NgModule; las dependencias se declaran en imports
  imports: [RouterLink], // Solo necesita RouterLink para el enlace de volver y el del artista
  templateUrl: './cancion-detail.component.html', // Vista separada
  styleUrl: './cancion-detail.component.css', // Estilos encapsulados
})
export class CancionDetailComponent implements OnInit {
  private cancionesSvc = inject(CancionesService); // Servicio para GET y DELETE de la canción
  private player = inject(PlayerService); // Servicio singleton del reproductor
  protected auth = inject(AuthService); // protected para que el template pueda leer isAdmin()
  private route = inject(ActivatedRoute); // Acceso a los parámetros de la URL
  private router = inject(Router); // Para redirigir al listado tras eliminar

  cancion = signal<Cancion | null>(null); // null mientras carga o si no existe
  loading = signal(false); // Controla el spinner de carga inicial

  ngOnInit() {
    // Nos suscribimos a paramMap para que al navegar entre canciones el componente se recargue sin destruirse
    this.route.paramMap.subscribe(params => {
      const id = Number(params.get('id')); // Extraemos el id de la URL como número
      if (id) this.cargar(id); // Si el id es válido (distinto de 0 o NaN), cargamos
    });
  }

  private cargar(id: number) {
    this.loading.set(true); // Mostramos el spinner antes de la petición
    this.cancionesSvc.get(id).subscribe({
      next: (c) => {
        this.cancion.set(c); // Guardamos la canción recibida
        this.loading.set(false); // Ocultamos el spinner
      },
      error: () => {
        // Ponemos null explícitamente para que el template pueda mostrar un estado de "no encontrado"
        this.cancion.set(null);
        this.loading.set(false); // Siempre quitamos el spinner aunque haya error
      },
    });
  }

  reproducir(c: Cancion) {
    this.player.playSingle(c); // Reproduce solo esta canción sin crear cola
  }

  eliminar(c: Cancion) {
    if (!confirm(`¿Eliminar "${c.titulo}"?`)) return; // Confirmación nativa antes de la acción destructiva
    this.cancionesSvc.delete(c.id).subscribe({
      next: () => this.router.navigate(['/canciones']), // Volvemos al listado tras borrar
      error: () => alert('Error al eliminar'), // Alerta sencilla; puede ser un error de clave foránea
    });
  }

  inicial(name: string): string {
    return name?.charAt(0).toUpperCase() || '?'; // '?' como fallback si el nombre está vacío
  }

  formatNumber(n: number | null | undefined): string {
    // El guión largo es la convención estándar para campos sin dato en esta app
    if (n == null) return '—';
    // es-ES usa punto como separador de miles, que es lo esperado para un público hispanohablante
    return n.toLocaleString('es-ES');
  }
}
