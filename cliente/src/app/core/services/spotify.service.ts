import { Injectable, inject } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../../environments/environment';
import { ListaReproduccion } from '../models/models';

export interface SpotifyArtista {
  nombre: string;
  url: string | null;
}

export interface SpotifyCancion {
  titulo: string;
  artistas: SpotifyArtista[];
  album: string;
  cover: string | null;
  duracion: string;
  shareUrl: string | null;
  preview_url: string | null;
}

export interface SpotifyBusquedaResponse {
  query: string;
  canciones: SpotifyCancion[];
}

export interface SpotifyPlaylist {
  nombre: string;
  descripcion: string | null;
  cover: string | null;
  shareUrl: string | null;
}

export interface SpotifyExportResponse {
  success: boolean;
  url: string;
  mensaje?: string;
}

@Injectable({ providedIn: 'root' })
export class SpotifyService {
  private http = inject(HttpClient);
  private base = `${environment.apiUrl}/spotify`;

  buscar(q: string): Observable<SpotifyBusquedaResponse> {
    const params = new HttpParams().set('q', q);
    return this.http.get<SpotifyBusquedaResponse>(`${this.base}/buscar`, { params });
  }

  destacadas(): Observable<SpotifyPlaylist[]> {
    return this.http.get<SpotifyPlaylist[]>(`${this.base}/destacadas`);
  }

  /**
   * Envía una lista al backend para crearla como playlist en Spotify.
   * NOTA: este endpoint todavía no está implementado en el backend.
   * Si lo necesitas, hay que crear la ruta POST /api/spotify/exportar.
   */
  exportarLista(lista: ListaReproduccion): Observable<SpotifyExportResponse> {
    const cancionesAProcesar = (lista.canciones || []).map(c => ({
      titulo: c.titulo,
      artista: c.artista?.nombre || 'Desconocido'
    }));

    const body = {
      nombre_lista: lista.nombre_lista,
      canciones: cancionesAProcesar
    };

    return this.http.post<SpotifyExportResponse>(`${this.base}/exportar`, body);
  }
}