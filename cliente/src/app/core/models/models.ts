export interface Genero {
  id: number;
  nombre: string;
  descripcion?: string | null;
  subgenero?: string | null;
  origen?: string | null;
  popularidad?: number | null;
}

export interface Artista {
  id: number;
  nombre: string;
  nacionalidad?: string | null;
  genero_id: number;
  discografica?: string | null;
  numero_albumes?: number | null;
  seguidores?: number | null;
  anos_activo?: number | null;
  genero?: Genero;
}

export interface Cancion {
  id: number;
  titulo: string;
  album?: string | null;
  artista_id: number;
  genero_id: number;
  anio_lanzamiento?: number | null;
  duracion: string; // HH:MM:SS
  preview_url?: string | null;
  numero_reproducciones?: number;
  artista?: Artista;
  genero?: Genero;
}

export interface ListaReproduccion {
  id: number;
  nombre_lista: string;
  usuario_id: number;
  fecha_creacion?: string;
  privacidad: 'público' | 'privado';
  canciones?: Cancion[];
}

export interface Plan {
  id: number;
  nombre: string;
  precio: number;
  duracion: string;
}

export interface Usuario {
  id: number;
  name: string;
  email: string;
  rol?: string;
  plan_id?: number;
}

export interface AuthResponse {
  token: string;
  user: Usuario;
}

export interface Paginated<T> {
  data: T[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
  from?: number;
  to?: number;
}

// --- Spotify (API externa via RapidAPI) ---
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
}

export interface SpotifyBuscarResponse {
  query: string;
  canciones: SpotifyCancion[];
}

export interface SpotifyPlaylist {
  nombre: string;
  descripcion: string;
  cover: string | null;
  uri: string | null;
  shareUrl: string | null;
}
