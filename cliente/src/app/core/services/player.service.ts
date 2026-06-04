import { Injectable, computed, inject, signal } from '@angular/core';
import { Cancion } from '../models/models';
import { CancionesService } from './canciones.service';

/**
 * PlayerService — reproductor con audio real.
 *
 * Estrategia:
 * - Cada canción tiene (o no) un `preview_url` de Spotify (30 segundos).
 * - Si la canción no lo tiene, antes de reproducirla pedimos al backend
 *   `GET /api/canciones/{id}/preview` que lo busca en Spotify y lo cachea.
 * - Si finalmente no hay preview disponible, caemos en "modo simulado":
 *   la barra avanza con un temporizador pero no suena nada.
 *
 * Esta clase se mantiene como única fuente de verdad. El componente
 * <app-player-bar> sólo lee signals y dispara métodos.
 */
@Injectable({ providedIn: 'root' })
export class PlayerService {
  private cancionesSvc = inject(CancionesService);

  // === Audio HTML5 ===
  private audio: HTMLAudioElement;

  // === Estado ===
  private _queue = signal<Cancion[]>([]);
  private _currentIndex = signal<number>(-1);
  private _isPlaying = signal<boolean>(false);
  private _progressSec = signal<number>(0);
  private _loadingPreview = signal<boolean>(false);
  /**
   * - 'real': sonando con audio real
   * - 'simulated': temporizador, sin audio (no se encontró preview)
   * - 'idle': nada
   */
  private _mode = signal<'real' | 'simulated' | 'idle'>('idle');

  queue = this._queue.asReadonly();
  currentIndex = this._currentIndex.asReadonly();
  isPlaying = this._isPlaying.asReadonly();
  progressSec = this._progressSec.asReadonly();
  loadingPreview = this._loadingPreview.asReadonly();
  mode = this._mode.asReadonly();

  current = computed<Cancion | null>(() => {
    const idx = this._currentIndex();
    const q = this._queue();
    return idx >= 0 && idx < q.length ? q[idx] : null;
  });

  /** Duración real del audio, o la de la BD si estamos en modo simulado. */
  private _durationSec = signal<number>(0);
  durationSec = this._durationSec.asReadonly();

  private tickHandle: ReturnType<typeof setInterval> | null = null;

  constructor() {
    this.audio = new Audio();
    this.audio.preload = 'auto';

    // Mantener el progreso sincronizado con el audio
    this.audio.addEventListener('timeupdate', () => {
      if (this._mode() === 'real') {
        this._progressSec.set(Math.floor(this.audio.currentTime));
      }
    });

    this.audio.addEventListener('loadedmetadata', () => {
      if (this._mode() === 'real' && isFinite(this.audio.duration)) {
        this._durationSec.set(Math.floor(this.audio.duration));
      }
    });

    this.audio.addEventListener('ended', () => {
      this.next();
    });

    this.audio.addEventListener('error', () => {
      // Si el navegador no puede reproducir el preview (CORS, etc.), caemos a simulación
      this.switchToSimulated();
    });
  }

  // === Operaciones públicas ===

  playSingle(cancion: Cancion): void {
    this._queue.set([cancion]);
    this._currentIndex.set(0);
    this.loadAndPlayCurrent();
  }

  playQueue(canciones: Cancion[], startIndex: number = 0): void {
    if (canciones.length === 0) return;
    this._queue.set(canciones);
    this._currentIndex.set(Math.max(0, Math.min(startIndex, canciones.length - 1)));
    this.loadAndPlayCurrent();
  }

  addToQueue(cancion: Cancion): void {
    this._queue.update(q => [...q, cancion]);
    if (this._currentIndex() < 0) {
      this._currentIndex.set(0);
      this.loadAndPlayCurrent();
    }
  }

  play(): void {
    if (!this.current()) return;
    if (this._mode() === 'real') {
      this.audio.play().catch(() => this.switchToSimulated());
      this._isPlaying.set(true);
    } else if (this._mode() === 'simulated') {
      this._isPlaying.set(true);
      this.startSimulatedTicker();
    } else {
      // idle, intenta cargar
      this.loadAndPlayCurrent();
    }
  }

  pause(): void {
    this._isPlaying.set(false);
    if (this._mode() === 'real') {
      this.audio.pause();
    } else {
      this.stopSimulatedTicker();
    }
  }

  toggle(): void {
    this._isPlaying() ? this.pause() : this.play();
  }

  next(): void {
    const q = this._queue();
    const idx = this._currentIndex();
    if (idx < q.length - 1) {
      this._currentIndex.set(idx + 1);
      this.loadAndPlayCurrent();
    } else {
      this.pause();
      this._progressSec.set(0);
    }
  }

  prev(): void {
    if (this._progressSec() > 3) {
      // Si llevas más de 3s, reinicia la canción actual
      this.seek(0);
      return;
    }
    const idx = this._currentIndex();
    if (idx > 0) {
      this._currentIndex.set(idx - 1);
      this.loadAndPlayCurrent();
    } else {
      this.seek(0);
    }
  }

  seek(sec: number): void {
    const max = this._durationSec();
    const value = Math.max(0, Math.min(sec, max));
    this._progressSec.set(value);
    if (this._mode() === 'real') {
      this.audio.currentTime = value;
    }
  }

  // === Carga y reproducción de la canción actual ===

  private loadAndPlayCurrent(): void {
    this.stopSimulatedTicker();
    this.audio.pause();
    this._progressSec.set(0);

    const cancion = this.current();
    if (!cancion) {
      this._mode.set('idle');
      this._isPlaying.set(false);
      return;
    }

    // Si ya viene preview_url, usar directamente
    if (cancion.preview_url) {
      this.playReal(cancion.preview_url);
      return;
    }

    // Si no, pedir al backend que lo busque/cachee
    this._loadingPreview.set(true);
    this.cancionesSvc.getPreview(cancion.id).subscribe({
      next: (res) => {
        this._loadingPreview.set(false);

        // Por si la canción cambió mientras llegaba la respuesta
        if (this.current()?.id !== cancion.id) return;

        if (res.preview_url) {
          // Guardar en el objeto para no volver a pedirlo
          cancion.preview_url = res.preview_url;
          this.playReal(res.preview_url);
        } else {
          // Sin preview disponible — modo simulado
          this.switchToSimulated();
        }
      },
      error: () => {
        this._loadingPreview.set(false);
        this.switchToSimulated();
      },
    });
  }

  private playReal(url: string): void {
    this._mode.set('real');
    this.audio.src = url;
    this.audio.currentTime = 0;
    // No fijamos durationSec aquí — esperamos a 'loadedmetadata' (será ~30s)
    this._durationSec.set(30); // fallback inicial
    this.audio.play()
      .then(() => this._isPlaying.set(true))
      .catch(() => this.switchToSimulated());
  }

  private switchToSimulated(): void {
    this._mode.set('simulated');
    const cancion = this.current();
    this._durationSec.set(this.parseDuration(cancion?.duracion || '0:30'));
    this._isPlaying.set(true);
    this.startSimulatedTicker();
  }

  // === Ticker simulado (cuando no hay preview) ===

  private startSimulatedTicker(): void {
    this.stopSimulatedTicker();
    this.tickHandle = setInterval(() => {
      if (!this._isPlaying() || this._mode() !== 'simulated') return;
      const total = this._durationSec();
      const next = this._progressSec() + 1;
      if (next >= total) {
        this._progressSec.set(total);
        this.next();
      } else {
        this._progressSec.set(next);
      }
    }, 1000);
  }

  private stopSimulatedTicker(): void {
    if (this.tickHandle) {
      clearInterval(this.tickHandle);
      this.tickHandle = null;
    }
  }

  /** Convierte "HH:MM:SS" o "MM:SS" a segundos. */
  private parseDuration(d: string): number {
    if (!d) return 30;
    const parts = d.split(':').map(Number);
    if (parts.length === 3) return parts[0] * 3600 + parts[1] * 60 + parts[2];
    if (parts.length === 2) return parts[0] * 60 + parts[1];
    return Number(d) || 30;
  }
}
