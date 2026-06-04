import { Routes } from '@angular/router';
import { authGuard } from './core/guards/auth.guard';
import { adminGuard } from './core/guards/admin.guard';

export const routes: Routes = [
  // Home pública
  {
    path: '',
    loadComponent: () => import('./features/home/home.component').then(m => m.HomeComponent),
  },

  // Públicas
  {
    path: 'login',
    loadComponent: () => import('./features/auth/login/login.component').then(m => m.LoginComponent),
  },
  {
    path: 'register',
    loadComponent: () => import('./features/auth/register/register.component').then(m => m.RegisterComponent),
  },

  // Perfil del usuario autenticado
  {
    path: 'perfil',
    canActivate: [authGuard],
    loadComponent: () => import('./features/perfil/perfil.component').then(m => m.PerfilComponent),
  },

  // Canciones
  {
    path: 'canciones',
    loadComponent: () => import('./features/canciones/canciones-list.component').then(m => m.CancionesListComponent),
  },
  {
    path: 'canciones/nueva',
    canActivate: [adminGuard],
    loadComponent: () => import('./features/canciones/cancion-form.component').then(m => m.CancionFormComponent),
  },
  {
    path: 'canciones/:id/editar',
    canActivate: [adminGuard],
    loadComponent: () => import('./features/canciones/cancion-form.component').then(m => m.CancionFormComponent),
  },
  {
    path: 'canciones/:id',
    loadComponent: () => import('./features/canciones/cancion-detail.component').then(m => m.CancionDetailComponent),
  },

  // Artistas
  {
    path: 'artistas',
    loadComponent: () => import('./features/artistas/artistas-list.component').then(m => m.ArtistasListComponent),
  },
  {
    path: 'artistas/nuevo',
    canActivate: [adminGuard],
    loadComponent: () => import('./features/artistas/artista-form.component').then(m => m.ArtistaFormComponent),
  },
  {
    path: 'artistas/:id/editar',
    canActivate: [adminGuard],
    loadComponent: () => import('./features/artistas/artista-form.component').then(m => m.ArtistaFormComponent),
  },
  {
    path: 'artistas/:id',
    loadComponent: () => import('./features/artistas/artista-detail.component').then(m => m.ArtistaDetailComponent),
  },

  // Géneros
  {
    path: 'generos',
    loadComponent: () => import('./features/generos/generos-list.component').then(m => m.GenerosListComponent),
  },
  {
    path: 'generos/nuevo',
    canActivate: [adminGuard],
    loadComponent: () => import('./features/generos/genero-form.component').then(m => m.GeneroFormComponent),
  },
  {
    path: 'generos/:id/editar',
    canActivate: [adminGuard],
    loadComponent: () => import('./features/generos/genero-form.component').then(m => m.GeneroFormComponent),
  },

  // Buscador Spotify (público)
  {
    path: 'spotify',
    loadComponent: () => import('./features/spotify/spotify-buscador.component').then(m => m.SpotifyBuscadorComponent),
  },

  // Ver una lista pública (sin login). El componente comprueba si eres el dueño
  // para mostrar acciones de gestión.
  {
    path: 'listas/:id',
    loadComponent: () => import('./features/listas/lista-detail.component').then(m => m.ListaDetailComponent),
  },

  // Listas: cualquier usuario autenticado puede gestionar las suyas
  {
    path: 'mis-listas',
    canActivate: [authGuard],
    loadComponent: () => import('./features/listas/listas-list.component').then(m => m.ListasListComponent),
  },
  {
    path: 'mis-listas/nueva',
    canActivate: [authGuard],
    loadComponent: () => import('./features/listas/lista-form.component').then(m => m.ListaFormComponent),
  },
  {
    path: 'mis-listas/:id',
    canActivate: [authGuard],
    loadComponent: () => import('./features/listas/lista-detail.component').then(m => m.ListaDetailComponent),
  },
  {
    path: 'mis-listas/:id/editar',
    canActivate: [authGuard],
    loadComponent: () => import('./features/listas/lista-form.component').then(m => m.ListaFormComponent),
  },

  { path: '**', redirectTo: '' },
];
