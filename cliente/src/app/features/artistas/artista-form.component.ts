import { Component, OnInit, inject, signal } from '@angular/core'; // Decorador, ciclo de vida, DI y señales
import { ActivatedRoute, Router, RouterLink } from '@angular/router'; // Ruta para el modo edición; Router para redirigir al guardar
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms'; // Formulario reactivo tipado
import { ArtistasService } from '../../core/services/artistas.service'; // POST y PUT de artistas
import { GenerosService } from '../../core/services/generos.service'; // Carga géneros para el select del formulario
import { Genero } from '../../core/models/models'; // Tipo del select de géneros

@Component({
  selector: 'app-artista-form', // Componente reutilizable para crear y editar artistas
  standalone: true, // Sin NgModule
  imports: [ReactiveFormsModule, RouterLink], // ReactiveFormsModule para formGroup; RouterLink para cancelar
  templateUrl: './artista-form.component.html', // Template del formulario
  styleUrl: './artista-form.component.css', // Estilos del formulario
})
export class ArtistaFormComponent implements OnInit {
  private fb = inject(FormBuilder); // Construye el FormGroup con control tipado
  private svc = inject(ArtistasService); // Llama a POST /api/artistas o PUT /api/artistas/:id
  private generosSvc = inject(GenerosService); // Carga la lista de géneros musicales
  private route = inject(ActivatedRoute); // Lee el parámetro :id de la ruta
  private router = inject(Router); // Redirige a /artistas tras guardar

  isEdit = signal(false); // true si la URL contiene :id; false en modo creación
  loading = signal(false); // Bloquea el botón guardar durante la petición
  errorMsg = signal<string | null>(null); // Errores del servidor mostrados debajo del formulario
  generos = signal<Genero[]>([]); // Opciones para el select de género musical
  private id: number | null = null; // Id del artista en modo edición; null al crear

  form = this.fb.group({
    nombre: ['', [Validators.required]], // Nombre artístico; único campo obligatorio junto al género
    nacionalidad: [''], // Opcional; país de origen del artista
    genero_id: [null as number | null, [Validators.required]], // Género musical principal; obligatorio
    discografica: [''], // Opcional; nombre del sello discográfico
    numero_albumes: [null as number | null], // Opcional; número total de álbumes publicados
    seguidores: [null as number | null], // Opcional; seguidores en Spotify u otra plataforma
    anos_activo: [null as number | null], // Opcional; años que lleva activo el artista
  });

  ngOnInit() {
    this.generosSvc.list().subscribe(g => this.generos.set(g)); // Cargamos géneros para poblar el select

    // Si hay id en la ruta, estamos editando; si no, creando
    const param = this.route.snapshot.paramMap.get('id');
    if (param) {
      this.id = Number(param); // Convertimos el string de la URL a número
      this.isEdit.set(true); // Cambiamos el título y el texto del botón en el template
      this.svc.get(this.id).subscribe(a => {
        this.form.patchValue({ // Rellenamos el formulario con los datos actuales del artista
          nombre: a.nombre,
          nacionalidad: a.nacionalidad || '', // Normalizamos null a string vacío
          genero_id: a.genero_id,
          discografica: a.discografica || '', // Ídem
          // ?? null para que el 0 (e.g. 0 álbumes) no se trate como vacío
          numero_albumes: a.numero_albumes ?? null,
          seguidores: a.seguidores ?? null, // Ídem para seguidores
          anos_activo: a.anos_activo ?? null, // Ídem para años activo
        });
      });
    }
  }

  submit() {
    if (this.form.invalid) return; // Validación client-side antes de enviar
    this.loading.set(true); // Bloqueamos el botón guardar
    this.errorMsg.set(null); // Limpiamos errores anteriores

    const data = this.form.getRawValue(); // getRawValue incluye campos deshabilitados
    const obs = this.isEdit()
      ? this.svc.update(this.id!, data as any) // PUT /api/artistas/:id
      : this.svc.create(data as any); // POST /api/artistas

    obs.subscribe({
      next: () => {
        this.loading.set(false); // Desbloqueamos (aunque navegamos inmediatamente)
        this.router.navigate(['/artistas']); // Volvemos al listado
      },
      error: (err) => {
        this.loading.set(false); // Desbloqueamos para que el usuario pueda corregir y reintentar
        // Laravel devuelve { campo: ['error1', 'error2'] }; los concatenamos en un solo string
        const errors = err?.error?.errors;
        this.errorMsg.set(
          errors ? Object.values(errors).flat().join(' ') : (err?.error?.message || 'Error al guardar')
        );
      },
    });
  }
}
