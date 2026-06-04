import { Injectable, inject } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../../environments/environment';
import { Cancion, Paginated } from '../models/models';

export interface ImportarSpotifyPayload {
  titulo: string;
  artista: string;
  album?: string | null;
  duracion: string;       // MM:SS o HH:MM:SS
  preview_url?: string | null;
  anio?: number | null;
}

export interface ImportarResponse {
  message: string;
  created: boolean;       // true si se creó, false si ya existía
  cancion: Cancion;
}

@Injectable({ providedIn: 'root' })
export class CancionesService {
  private http = inject(HttpClient);
  private base = `${environment.apiUrl}/canciones`;

  list(page: number = 1, perPage: number = 15): Observable<Paginated<Cancion>> {
    const params = new HttpParams()
      .set('page', page)
      .set('per_page', perPage);
    return this.http.get<Paginated<Cancion>>(this.base, { params });
  }

  buscar(q: string): Observable<Cancion[]> {
    const params = new HttpParams().set('q', q);
    return this.http.get<Cancion[]>(`${this.base}/buscar`, { params });
  }

  get(id: number): Observable<Cancion> {
    return this.http.get<Cancion>(`${this.base}/${id}`);
  }

  /**
   * Obtiene la URL del preview de 30s de Spotify para esta canción.
   * El backend la cachea en BD.
   */
  getPreview(id: number): Observable<{ preview_url: string | null; cached: boolean; message?: string }> {
    return this.http.get<{ preview_url: string | null; cached: boolean; message?: string }>(
      `${this.base}/${id}/preview`
    );
  }

  create(data: Partial<Cancion>): Observable<Cancion> {
    return this.http.post<Cancion>(this.base, data);
  }

  update(id: number, data: Partial<Cancion>): Observable<Cancion> {
    return this.http.put<Cancion>(`${this.base}/${id}`, data);
  }

  delete(id: number): Observable<{ message: string }> {
    return this.http.delete<{ message: string }>(`${this.base}/${id}`);
  }

  /**
   * Importa una canción a la BD local desde un resultado de Spotify.
   * Solo accesible para admins (el backend lo valida).
   */
  importarDesdeSpotify(payload: ImportarSpotifyPayload): Observable<ImportarResponse> {
    return this.http.post<ImportarResponse>(`${this.base}/importar`, payload);
  }
}
