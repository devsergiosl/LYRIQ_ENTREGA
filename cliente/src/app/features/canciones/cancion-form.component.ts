import { Component, OnInit, inject, signal } from '@angular/core'; // Decorador, ciclo de vida, DI y señales
import { ActivatedRoute, Router, RouterLink } from '@angular/router'; // Ruta para detectar modo edición; Router para redirigir al guardar
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms'; // Construcción y validación del formulario reactivo
import { CancionesService } from '../../core/services/canciones.service'; // Crea o actualiza la canción
import { ArtistasService } from '../../core/services/artistas.service'; // Carga la lista de artistas para el select
import { GenerosService } from '../../core/services/generos.service'; // Carga la lista de géneros para el select
import { Artista, Genero } from '../../core/models/models'; // Tipos para los datos de los selects

@Component({
  selector: 'app-cancion-form', // Identificador del componente en el DOM
  standalone: true, // Sin módulo padre; gestiona sus propias importaciones
  imports: [ReactiveFormsModule, RouterLink], // ReactiveFormsModule para formGroup; RouterLink para el enlace de cancelar
  templateUrl: './cancion-form.component.html', // Template del formulario separado del TS
  styleUrl: './cancion-form.component.css', // Estilos del formulario
})
export class CancionFormComponent implements OnInit {
  private fb = inject(FormBuilder); // Crea el FormGroup con tipos seguros
  private cancionesSvc = inject(CancionesService); // Llama a POST o PUT según el modo
  private artistasSvc = inject(ArtistasService); // Precarga artistas para el select del formulario
  private generosSvc = inject(GenerosService); // Precarga géneros para el select del formulario
  private route = inject(ActivatedRoute); // Lee el parámetro :id de la URL
  private router = inject(Router); // Redirige al listado tras guardar correctamente

  isEdit = signal(false); // true si la URL tiene :id (modo edición); false si es creación
  loading = signal(false); // Bloquea el botón de guardar mientras se envía la petición
  errorMsg = signal<string | null>(null); // Muestra los errores de validación del servidor
  artistas = signal<Artista[]>([]); // Opciones del select de artistas
  generos = signal<Genero[]>([]); // Opciones del select de géneros
  // Se usa en el template como valor máximo del campo año, para no permitir años futuros
  anioActual = new Date().getFullYear();
  private id: number | null = null; // Id de la canción en modo edición; null al crear

  form = this.fb.group({
    titulo: ['', [Validators.required]], // Campo obligatorio; el backend también lo valida
    album: [''], // Opcional; puede estar vacío
    // null como valor inicial porque el select no tiene opción seleccionada al crear
    artista_id: [null as number | null, [Validators.required]],
    genero_id: [null as number | null, [Validators.required]], // Ídem para el género
    anio_lanzamiento: [null as number | null], // Opcional; el template usa anioActual como max
    duracion: ['', [Validators.required]], // Formato MM:SS; requerido por el modelo
  });

  ngOnInit() {
    this.artistasSvc.list().subscribe(r => this.artistas.set(r)); // Cargamos artistas en paralelo
    this.generosSvc.list().subscribe(r => this.generos.set(r)); // Cargamos géneros en paralelo

    // El mismo componente sirve para crear y editar; la presencia del param id lo determina
    const param = this.route.snapshot.paramMap.get('id');
    if (param) {
      this.id = Number(param); // Convertimos el string de la URL a número
      this.isEdit.set(true); // Activamos el modo edición
      this.cancionesSvc.get(this.id).subscribe(c => {
        this.form.patchValue({ // patchValue actualiza solo los campos que se le pasen
          titulo: c.titulo,
          album: c.album || '', // Normalizamos null/undefined a string vacío para el input
          artista_id: c.artista_id,
          genero_id: c.genero_id,
          // ?? null en lugar de || null para que el 0 no se trate como vacío
          anio_lanzamiento: c.anio_lanzamiento ?? null,
          duracion: c.duracion,
        });
      });
    }
  }

  submit() {
    if (this.form.invalid) return; // No enviamos si hay campos requeridos vacíos
    this.loading.set(true); // Bloqueamos el botón de guardar
    this.errorMsg.set(null); // Limpiamos cualquier error anterior

    // getRawValue incluye campos deshabilitados; getValue los omitiría
    const data = this.form.getRawValue();
    const obs = this.isEdit()
      ? this.cancionesSvc.update(this.id!, data as any) // PUT /api/canciones/:id
      : this.cancionesSvc.create(data as any); // POST /api/canciones

    obs.subscribe({
      next: () => {
        this.loading.set(false); // Desbloqueamos aunque no lo vea el usuario porque navegamos
        this.router.navigate(['/canciones']); // Volvemos al listado tras guardar
      },
      error: (err) => {
        this.loading.set(false); // Desbloqueamos el botón para que el usuario pueda reintentar
        // Laravel devuelve los errores de validación como { campo: ['mensaje1', 'mensaje2'] }
        const errors = err?.error?.errors;
        this.errorMsg.set(
          errors ? Object.values(errors).flat().join(' ') : (err?.error?.message || 'Error al guardar')
        );
      },
    });
  }
}
