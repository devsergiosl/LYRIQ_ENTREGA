import { Component, inject, signal } from '@angular/core'; // Decorador, DI y señales
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms'; // Formulario reactivo tipado
import { Router, RouterLink } from '@angular/router'; // Redirige tras el registro; RouterLink para /login
import { AuthService } from '../../../core/services/auth.service'; // Llama al endpoint de registro

@Component({
  selector: 'app-register', // Página de creación de cuenta
  standalone: true, // Sin NgModule
  imports: [ReactiveFormsModule, RouterLink], // ReactiveFormsModule para el formulario; RouterLink para /login
  templateUrl: './register.component.html', // Template del formulario de registro
  styleUrl: './register.component.css', // Estilos compartidos con login
})
export class RegisterComponent {
  private fb = inject(FormBuilder); // Construye el FormGroup sin tipos nullable
  private auth = inject(AuthService); // Gestiona el registro y la sesión inicial
  private router = inject(Router); // Redirige al catálogo tras el registro

  loading = signal(false); // Bloquea el botón mientras se procesa la petición
  errorMsg = signal<string | null>(null); // Errores del servidor o validación client-side

  // nonNullable evita el tipo string | null en los valores del formulario
  form = this.fb.nonNullable.group({
    name: ['', [Validators.required]], // Nombre de usuario; obligatorio
    email: ['', [Validators.required, Validators.email]], // Email con validación de formato
    password: ['', [Validators.required, Validators.minLength(6)]], // Mínimo 6 caracteres
    password_confirmation: ['', [Validators.required]], // Se valida contra password en submit()
  });

  submit() {
    if (this.form.invalid) return; // Detenemos si hay errores de validación en cliente
    const { name, email, password, password_confirmation } = this.form.getRawValue(); // Extraemos los valores
    // Validamos en cliente para mostrar el error sin esperar el round-trip al servidor
    if (password !== password_confirmation) {
      this.errorMsg.set('Las contrasenas no coinciden');
      return; // Salimos sin enviar la petición
    }
    this.loading.set(true); // Bloqueamos el botón
    this.errorMsg.set(null); // Limpiamos errores anteriores

    this.auth.register(name, email, password, password_confirmation).subscribe({
      next: () => {
        this.loading.set(false); // Desbloqueamos antes de navegar
        this.router.navigate(['/canciones']); // El registro hace login automático; vamos al catálogo
      },
      error: (err) => {
        this.loading.set(false); // Desbloqueamos para que el usuario pueda corregir
        // Laravel puede devolver errores por campo o un mensaje general; manejamos ambos
        const errors = err?.error?.errors;
        if (errors) {
          this.errorMsg.set(Object.values(errors).flat().join(' ')); // Formato { campo: ['msg'] }
        } else {
          this.errorMsg.set(err?.error?.message || 'Error al registrar'); // Error genérico
        }
      },
    });
  }
}
