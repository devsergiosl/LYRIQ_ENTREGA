import { Component, inject } from '@angular/core'; // Decorador e inyección de dependencias
import { PlayerService } from '../../../core/services/player.service'; // Estado completo del reproductor

@Component({
  selector: 'app-player-bar', // Barra de reproducción fija en la parte inferior de la app
  standalone: true, // Sin NgModule
  templateUrl: './player-bar.component.html', // Template con barra de progreso, controles e info de la canción
  styleUrl: './player-bar.component.css', // Estilos del reproductor fijo
})
export class PlayerBarComponent {
  protected player = inject(PlayerService); // protected para que el template acceda a current(), isPlaying(), etc.

  progressPercent() {
    const duration = this.player.durationSec(); // Duración total de la canción en segundos
    // Antes de que el audio haya cargado, duration es 0 y dividiríamos entre cero
    if (!duration) return 0;
    return (this.player.progressSec() / duration) * 100; // Porcentaje de progreso para el input range
  }

  onSeek(ev: Event) {
    const value = Number((ev.target as HTMLInputElement).value); // Posición en segundos elegida por el usuario
    this.player.seek(value); // Le decimos al servicio que salte a esa posición
  }

  formatTime(sec: number): string {
    // El audio emite NaN mientras carga; !sec también captura el 0 inicial
    if (!sec || isNaN(sec)) return '0:00';
    const m = Math.floor(sec / 60); // Minutos enteros
    const s = Math.floor(sec % 60); // Segundos restantes
    return `${m}:${s.toString().padStart(2, '0')}`; // Formato M:SS (ej. 3:07)
  }
}
