import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../../environments/environment';
import { ListaReproduccion } from '../models/models';

@Injectable({ providedIn: 'root' })
export class ListasService {
  private http = inject(HttpClient);
  private base = environment.apiUrl;

  misListas(): Observable<ListaReproduccion[]> {
    return this.http.get<ListaReproduccion[]>(`${this.base}/mis-listas`);
  }

  publicas(): Observable<ListaReproduccion[]> {
    return this.http.get<ListaReproduccion[]>(`${this.base}/listas-publicas`);
  }

  get(id: number): Observable<ListaReproduccion> {
    return this.http.get<ListaReproduccion>(`${this.base}/listas/${id}`);
  }

  create(data: Partial<ListaReproduccion>): Observable<ListaReproduccion> {
    return this.http.post<ListaReproduccion>(`${this.base}/listas`, data);
  }

  update(id: number, data: Partial<ListaReproduccion>): Observable<ListaReproduccion> {
    return this.http.put<ListaReproduccion>(`${this.base}/listas/${id}`, data);
  }

  delete(id: number): Observable<{ message: string }> {
    return this.http.delete<{ message: string }>(`${this.base}/listas/${id}`);
  }

  agregarCancion(listaId: number, cancionId: number): Observable<ListaReproduccion> {
    return this.http.post<ListaReproduccion>(
      `${this.base}/listas/${listaId}/canciones`,
      { cancion_id: cancionId }
    );
  }

  quitarCancion(listaId: number, cancionId: number): Observable<{ message: string }> {
    return this.http.delete<{ message: string }>(
      `${this.base}/listas/${listaId}/canciones/${cancionId}`
    );
  }
}
