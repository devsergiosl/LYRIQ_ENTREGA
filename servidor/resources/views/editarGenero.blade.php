@extends('layouts.personalizada')

@section('contido')
<div class="container">
    <h1 class="my-4">Editar Género</h1>

    <form action="{{ route('actualizarGenero', $genero->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Nombre --}}
        <div class="mb-3">
            <label class="form-label">{{ __('idioma.nombre') }}</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $genero->nombre) }}" required>
            @error('nombre')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Descripción --}}
        <div class="mb-3">
            <label class="form-label">{{ __('idioma.descripcion') }}</label>
            <textarea name="descripcion" class="form-control">{{ old('descripcion', $genero->descripcion) }}</textarea>
            @error('descripcion')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Subgénero --}}
        <div class="mb-3">
            <label class="form-label">{{ __('idioma.subgenero') }}</label>
            <input type="text" name="subgenero" class="form-control" value="{{ old('subgenero', $genero->subgenero) }}">
            @error('subgenero')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Origen --}}
        <div class="mb-3">
            <label class="form-label">{{ __('idioma.origen') }}</label>
            <input type="text" name="origen" class="form-control" value="{{ old('origen', $genero->origen) }}">
            @error('origen')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Popularidad --}}
        <div class="mb-3">
            <label class="form-label">{{ __('idioma.popularidad') }}</label>
            <input type="number" name="popularidad" class="form-control" min="0" max="100" value="{{ old('popularidad', $genero->popularidad) }}">
            @error('popularidad')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">{{ __('idioma.editar') }}</button>
        <a href="{{ route('generos') }}" class="btn btn-secondary">{{ __('idioma.volver') }}</a>
    </form>
</div>
@endsection
