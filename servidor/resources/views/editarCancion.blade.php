@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">Editar Canción</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('actualizarCancion', $cancion->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $cancion->titulo) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Álbum</label>
                <input type="text" name="album" class="form-control" value="{{ old('album', $cancion->album) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Artista</label>
                <select name="artista_id" class="form-control" required>
                    <option value="">Seleccione un artista</option>
                    @foreach ($artistas as $artista)
                        <option value="{{ $artista->id }}" {{ $cancion->artista_id == $artista->id ? 'selected' : '' }}>
                            {{ $artista->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Género</label>
                <select name="genero_id" class="form-control" required>
                    <option value="">Seleccione un género</option>
                    @foreach ($generos as $genero)
                        <option value="{{ $genero->id }}" {{ $cancion->genero_id == $genero->id ? 'selected' : '' }}>
                            {{ $genero->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Año de Lanzamiento</label>
                <input type="number" name="anio_lanzamiento" class="form-control" value="{{ old('anio_lanzamiento', $cancion->anio_lanzamiento) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Duración (segundos)</label>
                <input type="number" name="duracion" class="form-control" value="{{ old('duracion', $cancion->duracion) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Número de Reproducciones</label>
                <input type="number" name="numero_reproducciones" class="form-control" min="0" value="{{ old('duracion', $cancion->numero_reproducciones) }}" required>
            </div>

            <button type="submit" class="btn btn-success">Guardar cambios</button>
            <a href="{{ route('canciones') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection
