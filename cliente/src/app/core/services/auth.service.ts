import { Injectable, computed, inject, signal } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable, tap } from 'rxjs';
import { environment } from '../../../environments/environment';
import { AuthResponse, Usuario } from '../models/models';

const TOKEN_KEY = 'lyriq_token';
const USER_KEY = 'lyriq_user';

@Injectable({ providedIn: 'root' })
export class AuthService {
  private http = inject(HttpClient);
  private base = environment.apiUrl;

  // Estado reactivo con signals
  private _user = signal<Usuario | null>(this.loadStoredUser());
  user = this._user.asReadonly();
  isAuthenticated = computed(() => this._user() !== null);
  isAdmin = computed(() => this._user()?.rol === 'admin');

  private loadStoredUser(): Usuario | null {
    const raw = localStorage.getItem(USER_KEY);
    return raw ? JSON.parse(raw) : null;
  }

  getToken(): string | null {
    return localStorage.getItem(TOKEN_KEY);
  }

  login(email: string, password: string): Observable<AuthResponse> {
    return this.http.post<AuthResponse>(`${this.base}/login`, { email, password })
      .pipe(tap(res => this.persist(res)));
  }

  register(name: string, email: string, password: string, password_confirmation: string): Observable<AuthResponse> {
    return this.http.post<AuthResponse>(`${this.base}/register`,
      { name, email, password, password_confirmation }
    ).pipe(tap(res => this.persist(res)));
  }

  logout(): Observable<unknown> {
    return this.http.post(`${this.base}/logout`, {}).pipe(
      tap(() => this.clear())
    );
  }

  // Logout local sin llamar al servidor (p.ej. cuando expira el token)
  forceLogout(): void {
    this.clear();
  }

  private persist(res: AuthResponse): void {
    localStorage.setItem(TOKEN_KEY, res.token);
    localStorage.setItem(USER_KEY, JSON.stringify(res.user));
    this._user.set(res.user);
  }

  private clear(): void {
    localStorage.removeItem(TOKEN_KEY);
    localStorage.removeItem(USER_KEY);
    this._user.set(null);
  }
}
