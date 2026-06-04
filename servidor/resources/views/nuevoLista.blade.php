@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">Crear Nueva Lista de Reproducción</h1>

        <form action="{{ route('guardarLista') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nombre de la Lista</label>
                <input type="text" name="nombre_lista" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Privacidad</label>
                <select name="privacidad" class="form-control" required>
                    <option value="público">Público</option>
                    <option value="privado">Privada</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="{{ route('listasReproduccion') }}" class="btn btn-secondary">Volver</a>
        </form>
    </div>
@endsection