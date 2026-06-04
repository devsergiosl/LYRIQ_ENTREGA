@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">Crear Nuevo Artista</h1>
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('guardarArtista') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre del Artista</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            
            <div class="mb-3">
                <label for="nacionalidad" class="form-label">Nacionalidad</label>
                <input type="text" class="form-control" id="nacionalidad" name="nacionalidad" required>
            </div>
            
            <div class="mb-3">
                <label for="genero_id" class="form-label">Género</label>
                <select class="form-control" id="genero_id" name="genero_id" required>
                    <option value="">Seleccione un género</option>
                    @foreach ($generos as $genero)
                        <option value="{{ $genero->id }}">{{ $genero->nombre }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="discografica" class="form-label">Discográfica</label>
                <input type="text" class="form-control" id="discografica" name="discografica" value="{{ old('discografica', 'Desconocida') }}">
            </div>
            
            <div class="mb-3">
                <label for="numero_albumes" class="form-label">Número de Álbumes</label>
                <input type="number" class="form-control" id="numero_albumes" name="numero_albumes" min="0">
            </div>
            
            <div class="mb-3">
                <label for="seguidores" class="form-label">Número de Seguidores</label>
                <input type="number" class="form-control" id="seguidores" name="seguidores" min="0">
            </div>
            
            <div class="mb-3">
                <label for="anos_activo" class="form-label">Años Activo</label>
                <input type="number" class="form-control" id="anos_activo" name="anos_activo" min="0">
            </div>
            
            <button type="submit" class="btn btn-success">Guardar Artista</button>
            <a href="{{ route('artistas') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection
