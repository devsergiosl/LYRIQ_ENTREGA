@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">Añadir Canción</h1>

        <form action="{{ route('guardarCancion') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Álbum</label>
                <input type="text" name="album" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Artista</label>
                <select name="artista_id" class="form-control" required>
                    @foreach ($artistas as $artista)
                        <option value="{{ $artista->id }}">{{ $artista->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Género</label>
                <select name="genero_id" class="form-control" required>
                    @foreach ($generos as $genero)
                        <option value="{{ $genero->id }}">{{ $genero->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Año de Lanzamiento</label>
                <input type="number" name="anio_lanzamiento" class="form-control" min="1900" max="{{ date('Y') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Duración (min)</label>
                <input type="number" name="duracion" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Número de Reproducciones</label>
                <input type="number" name="numero_reproducciones" class="form-control" min="0" value="0" required>
            </div>

            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="{{ route('canciones') }}" class="btn btn-secondary">Volver</a>
        </form>
    </div>
@endsection
