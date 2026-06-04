@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">Editar Lista de Reproducción</h1>

        <form action="{{ route('actualizarLista', $lista->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nombre de la Lista</label>
                <input type="text" name="nombre_lista" class="form-control" value="{{ $lista->nombre_lista }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Privacidad</label>
                <select name="privacidad" class="form-control" required>
                    <option value="público" {{ $lista->privacidad == 'público' ? 'selected' : '' }}>Pública</option>
                    <option value="privado" {{ $lista->privacidad == 'privado' ? 'selected' : '' }}>Privado</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Actualizar</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Volver</a>
        </form>
    </div>
@endsection
