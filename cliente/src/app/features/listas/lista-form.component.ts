import { Component, OnInit, inject, signal } from '@angular/core'; // Decorador, ciclo de vida, DI y señales
import { ActivatedRoute, Router, RouterLink } from '@angular/router'; // Ruta para detectar modo edición; Router para redirigir al guardar
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms'; // Formulario reactivo
import { ListasService } from '../../core/services/listas.service'; // POST y PUT de listas

@Component({
  selector: 'app-lista-form', // Componente para crear o editar una lista de reproducción
  standalone: true, // Sin NgModule
  imports: [ReactiveFormsModule, RouterLink], // ReactiveFormsModule para el formulario; RouterLink para cancelar
  templateUrl: './lista-form.component.html', // Template del formulario
  styleUrl: './lista-form.component.css', // Estilos del formulario
})
export class ListaFormComponent implements OnInit {
  private fb = inject(FormBuilder); // Crea el FormGroup tipado
  private svc = inject(ListasService); // Llama a POST /api/listas o PUT /api/listas/:id
  private route = inject(ActivatedRoute); // Lee el :id para detectar el modo edición
  private router = inject(Router); // Redirige a /mis-listas tras guardar

  isEdit = signal(false); // true si la URL tiene :id; false si estamos creando
  loading = signal(false); // Bloquea el botón guardar mientras se procesa la petición
  errorMsg = signal<string | null>(null); // Mensaje de error del servidor
  private id: number | null = null; // Id de la lista en modo edición; null al crear

  // nonNullable.group garantiza que los valores son siempre string, sin null
  form = this.fb.nonNullable.group({
    nombre_lista: ['', [Validators.required]], // Nombre de la lista; obligatorio
    privacidad: ['público' as 'público' | 'privado', [Validators.required]], // Por defecto pública
  });

  ngOnInit() {
    // Si hay id en la ruta, precargamos los datos de la lista existente
    const param = this.route.snapshot.paramMap.get('id');
    if (param) {
      this.id = Number(param); // Convertimos el string de la URL a número
      this.isEdit.set(true); // Activamos el modo edición
      this.svc.get(this.id).subscribe(l => {
        this.form.patchValue({ // Rellenamos el formulario con los valores actuales
          nombre_lista: l.nombre_lista,
          privacidad: l.privacidad, // 'público' o 'privado'
        });
      });
    }
  }

  submit() {
    if (this.form.invalid) return; // No enviamos si el nombre está vacío
    this.loading.set(true); // Bloqueamos el botón
    this.errorMsg.set(null); // Limpiamos errores anteriores

    const data = this.form.getRawValue(); // Obtenemos los valores del formulario
    const obs = this.isEdit()
      ? this.svc.update(this.id!, data) // PUT /api/listas/:id
      : this.svc.create(data); // POST /api/listas

    obs.subscribe({
      next: () => {
        this.loading.set(false); // Desbloqueamos (aunque navegamos de inmediato)
        this.router.navigate(['/mis-listas']); // Volvemos al listado de listas del usuario
      },
      error: (err) => {
        this.loading.set(false); // Desbloqueamos para que el usuario pueda reintentar
        // Laravel devuelve errores de validación como { campo: ['mensaje'] }
        const errors = err?.error?.errors;
        this.errorMsg.set(
          errors ? Object.values(errors).flat().join(' ') : (err?.error?.message || 'Error al guardar')
        );
      },
    });
  }
}
