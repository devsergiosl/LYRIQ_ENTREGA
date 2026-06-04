import { Component, inject } from '@angular/core'; // Decorador e inyección de dependencias
import { Router, RouterLink, RouterLinkActive } from '@angular/router'; // Navegación y estado activo de los links
import { AuthService } from '../../../core/services/auth.service'; // Estado de sesión y datos del usuario

@Component({
  selector: 'app-navbar', // Barra de navegación global; se usa en app.component.html
  standalone: true, // Sin NgModule
  imports: [RouterLink, RouterLinkActive], // RouterLink para los hrefs; RouterLinkActive para la clase active
  templateUrl: './navbar.component.html', // Template con logo, links de navegación y menú de usuario
  styleUrl: './navbar.component.css', // Estilos de la barra fija
})
export class NavbarComponent {
  protected auth = inject(AuthService); // protected para que el template acceda a user() e isAdmin()
  private router = inject(Router); // Redirige a /login tras el logout

  inicial(): string {
    return this.auth.user()?.name?.charAt(0).toUpperCase() || '?'; // Avatar de letra; '?' si no hay nombre
  }

  logout() {
    this.auth.logout().subscribe({
      next: () => this.router.navigate(['/login']), // Sesión cerrada correctamente en el servidor
      error: () => {
        // el token puede haber caducado ya en el servidor
        this.auth.forceLogout(); // Limpiamos el estado local aunque el servidor haya fallado
        this.router.navigate(['/login']); // Siempre redirigimos al login
      },
    });
  }
}
