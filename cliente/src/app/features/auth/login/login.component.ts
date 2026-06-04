import { Component, inject, signal } from '@angular/core'; // Decorador, DI y señales (sin OnInit; no hay carga inicial)
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms'; // Formulario reactivo tipado
import { Router, RouterLink } from '@angular/router'; // Redirige tras el login; RouterLink para el enlace de registro
import { AuthService } from '../../../core/services/auth.service'; // Llama al endpoint de login y guarda el token

@Component({
  selector: 'app-login', // Página de inicio de sesión
  standalone: true, // Sin NgModule
  imports: [ReactiveFormsModule, RouterLink], // ReactiveFormsModule para el formulario; RouterLink para /register
  templateUrl: './login.component.html', // Template del formulario de login
  styleUrl: './login.component.css', // Estilos de la página de login
})
export class LoginComponent {
  private fb = inject(FormBuilder); // Construye el FormGroup sin null en los valores
  private auth = inject(AuthService); // Gestiona la sesión (login, logout, token)
  private router = inject(Router); // Redirige al catálogo tras el login

  loading = signal(false); // Bloquea el botón mientras se procesa la petición
  errorMsg = signal<string | null>(null); // Mensaje de error mostrado bajo el formulario

  // nonNullable evita el tipo string | null en los valores del formulario
  form = this.fb.nonNullable.group({
    email: ['', [Validators.required, Validators.email]], // Validamos formato de email en cliente
    password: ['', [Validators.required]], // Solo comprobamos que no esté vacío; el servidor valida el hash
  });

  submit() {
    if (this.form.invalid) return; // No enviamos si el formulario tiene errores de validación
    this.loading.set(true); // Bloqueamos el botón y mostramos el spinner
    this.errorMsg.set(null); // Limpiamos errores de intentos anteriores

    const { email, password } = this.form.getRawValue(); // Extraemos los valores del formulario
    this.auth.login(email, password).subscribe({
      next: () => {
        this.loading.set(false); // Desbloqueamos (aunque navegamos de inmediato)
        // El catálogo de canciones es la pantalla principal tras iniciar sesión
        this.router.navigate(['/canciones']);
      },
      error: (err) => {
        this.loading.set(false); // Desbloqueamos para que el usuario pueda reintentar
        // El backend devuelve un mensaje genérico para no revelar si el email existe o no
        this.errorMsg.set(err?.error?.message || 'Credenciales incorrectas');
      },
    });
  }
}
