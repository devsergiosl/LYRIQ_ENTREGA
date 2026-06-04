import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../../environments/environment';
import { Artista } from '../models/models';

@Injectable({ providedIn: 'root' })
export class ArtistasService {
  private http = inject(HttpClient);
  private base = `${environment.apiUrl}/artistas`;

  list(): Observable<Artista[]> {
    return this.http.get<Artista[]>(this.base);
  }

  get(id: number): Observable<Artista> {
    return this.http.get<Artista>(`${this.base}/${id}`);
  }

  create(data: Partial<Artista>): Observable<Artista> {
    return this.http.post<Artista>(this.base, data);
  }

  update(id: number, data: Partial<Artista>): Observable<Artista> {
    return this.http.put<Artista>(`${this.base}/${id}`, data);
  }

  delete(id: number): Observable<{ message: string }> {
    return this.http.delete<{ message: string }>(`${this.base}/${id}`);
  }
}
