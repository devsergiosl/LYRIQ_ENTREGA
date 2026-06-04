import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../../environments/environment';
import { Genero } from '../models/models';

@Injectable({ providedIn: 'root' })
export class GenerosService {
  private http = inject(HttpClient);
  private base = `${environment.apiUrl}/generos`;

  list(): Observable<Genero[]> {
    return this.http.get<Genero[]>(this.base);
  }

  get(id: number): Observable<Genero> {
    return this.http.get<Genero>(`${this.base}/${id}`);
  }

  create(data: Partial<Genero>): Observable<Genero> {
    return this.http.post<Genero>(this.base, data);
  }

  update(id: number, data: Partial<Genero>): Observable<Genero> {
    return this.http.put<Genero>(`${this.base}/${id}`, data);
  }

  delete(id: number): Observable<{ message: string }> {
    return this.http.delete<{ message: string }>(`${this.base}/${id}`);
  }
}
