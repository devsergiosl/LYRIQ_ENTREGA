@extends('layouts.personalizada')

@section('contido')
<div class="container">
    <h1 class="my-4">Crear Género</h1>

    <form action="{{ route('guardarGenero') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Subgénero</label>
            <input type="text" name="subgenero" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Origen</label>
            <input type="text" name="origen" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Popularidad</label>
            <input type="number" name="popularidad" class="form-control" min="0" max="100">
        </div>

        <button type="submit" class="btn btn-success">{{ __('idioma.guardar') }}</button>
        <a href="{{ route('generos') }}" class="btn btn-secondary">{{ __('idioma.volver') }}</a>
    </form>
</div>
@endsection
