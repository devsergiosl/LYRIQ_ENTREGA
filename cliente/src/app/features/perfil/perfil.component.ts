import { Component, OnInit, inject, signal } from '@angular/core'; // Decorador, ciclo de vida, DI y señales
import { RouterLink, Router } from '@angular/router'; // RouterLink para las listas; Router para redirigir tras logout
import { AuthService } from '../../core/services/auth.service'; // Datos del usuario y gestión de sesión
import { ListasService } from '../../core/services/listas.service'; // Carga las listas del usuario
import { ListaReproduccion } from '../../core/models/models'; // Tipo de las listas de reproducción

@Component({
  selector: 'app-perfil', // Página de perfil del usuario autenticado
  standalone: true, // Sin NgModule
  imports: [RouterLink], // Links a las listas del usuario
  templateUrl: './perfil.component.html', // Template con cabecera, stats, datos y listas
  styleUrl: './perfil.component.css', // Estilos del perfil
})
export class PerfilComponent implements OnInit {
  protected auth = inject(AuthService); // protected para que el template acceda a user() e isAdmin()
  private listasSvc = inject(ListasService); // Carga las listas del usuario autenticado
  private router = inject(Router); // Redirige a /login tras cerrar sesión

  misListas = signal<ListaReproduccion[]>([]); // Listas del usuario; se usan para calcular las stats
  loadingListas = signal(false); // Spinner mientras carga las listas

  ngOnInit() {
    this.loadingListas.set(true); // Activamos el spinner antes de la petición
    this.listasSvc.misListas().subscribe({
      next: (r) => {
        this.misListas.set(r); // Guardamos las listas para la sección "Mis listas" y las stats
        this.loadingListas.set(false); // Ocultamos el spinner
      },
      error: () => this.loadingListas.set(false), // Si falla, al menos quitamos el spinner
    });
  }

  inicial(name: string): string {
    return name?.charAt(0).toUpperCase() || '?'; // '?' si el nombre está vacío o undefined
  }

  totalCanciones(): number {
    // canciones puede ser undefined si la lista se cargó sin eager loading
    return this.misListas().reduce((acc, l) => acc + (l.canciones?.length || 0), 0);
  }

  publicasCount(): number {
    return this.misListas().filter(l => l.privacidad === 'público').length; // Contamos solo las públicas
  }

  logout() {
    this.auth.logout().subscribe({
      next: () => this.router.navigate(['/login']), // Sesión cerrada correctamente
      error: () => {
        // Si el token ya caducó el servidor devuelve 401; limpiamos igualmente
        this.auth.forceLogout(); // Borramos el token local sin esperar confirmación del servidor
        this.router.navigate(['/login']); // Redirigimos al login independientemente del error
      },
    });
  }
}
