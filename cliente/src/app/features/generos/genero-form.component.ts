import { Component, OnInit, inject, signal } from '@angular/core'; // Decorador, ciclo de vida, DI y señales
import { ActivatedRoute, Router, RouterLink } from '@angular/router'; // Ruta para el modo edición; Router para redirigir al guardar
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms'; // Formulario reactivo
import { GenerosService } from '../../core/services/generos.service'; // POST y PUT de géneros

@Component({
  selector: 'app-genero-form', // Componente para crear o editar un género musical
  standalone: true, // Sin NgModule
  imports: [ReactiveFormsModule, RouterLink], // ReactiveFormsModule para el formulario; RouterLink para cancelar
  templateUrl: './genero-form.component.html', // Template del formulario
  styleUrl: './genero-form.component.css', // Estilos del formulario
})
export class GeneroFormComponent implements OnInit {
  private fb = inject(FormBuilder); // Construye el FormGroup tipado
  private svc = inject(GenerosService); // Llama a POST /api/generos o PUT /api/generos/:id
  private route = inject(ActivatedRoute); // Lee el :id para detectar modo edición
  private router = inject(Router); // Redirige a /generos tras guardar

  isEdit = signal(false); // true si la URL tiene :id; false si estamos creando
  loading = signal(false); // Bloquea el botón guardar durante la petición
  errorMsg = signal<string | null>(null); // Errores del servidor mostrados bajo el formulario
  private id: number | null = null; // Id del género en modo edición; null al crear

  form = this.fb.group({
    nombre: ['', [Validators.required]], // Nombre del género; único campo obligatorio
    descripcion: [''], // Descripción opcional del género
    subgenero: [''], // Subgénero opcional (ej. "Indie Pop" dentro de "Pop")
    origen: [''], // País o región de origen del género
    popularidad: [null as number | null], // Puntuación de popularidad 0-100; opcional
  });

  ngOnInit() {
    // Si hay id en la ruta, precargamos los datos del género a editar
    const param = this.route.snapshot.paramMap.get('id');
    if (param) {
      this.id = Number(param); // Convertimos el string de la URL a número
      this.isEdit.set(true); // Activamos el modo edición
      this.svc.get(this.id).subscribe(g => {
        this.form.patchValue({ // Rellenamos el formulario con los valores actuales
          nombre: g.nombre,
          descripcion: g.descripcion || '', // Normalizamos null a string vacío
          subgenero: g.subgenero || '', // Ídem
          origen: g.origen || '', // Ídem
          // ?? null para que popularidad=0 no se interprete como vacío
          popularidad: g.popularidad ?? null,
        });
      });
    }
  }

  submit() {
    if (this.form.invalid) return; // Detenemos si el nombre está vacío
    this.loading.set(true); // Bloqueamos el botón
    this.errorMsg.set(null); // Limpiamos errores anteriores

    const data = this.form.getRawValue(); // Obtenemos todos los valores del formulario
    const obs = this.isEdit()
      ? this.svc.update(this.id!, data as any) // PUT /api/generos/:id
      : this.svc.create(data as any); // POST /api/generos

    obs.subscribe({
      next: () => {
        this.loading.set(false); // Desbloqueamos antes de navegar
        this.router.navigate(['/generos']); // Volvemos al listado de géneros
      },
      error: (err) => {
        this.loading.set(false); // Desbloqueamos para que el usuario pueda reintentar
        // Laravel devuelve { campo: ['msg'] }; lo aplanamos en una sola cadena legible
        const errors = err?.error?.errors;
        this.errorMsg.set(
          errors ? Object.values(errors).flat().join(' ') : (err?.error?.message || 'Error al guardar')
        );
      },
    });
  }
}
