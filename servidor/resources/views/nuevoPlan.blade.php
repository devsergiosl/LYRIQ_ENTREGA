@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">{{ __('idioma.nuevoPlanSuscripcion') }}</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('guardarPlan') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nombre" class="form-label">{{ __('idioma.nombre') }}</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
            </div>

            <div class="mb-3">
                <label for="precio" class="form-label">{{ __('idioma.precio') }}</label>
                <input type="number" class="form-control" id="precio" name="precio" value="{{ old('precio') }}" step="0.01" required>
            </div>

            <div class="mb-3">
                <label for="duracion" class="form-label">{{ __('idioma.duracion') }}</label>
                <input type="text" class="form-control" id="duracion" name="duracion" value="{{ old('duracion') }}" required>
            </div>

            <button type="submit" class="btn btn-primary">{{ __('idioma.guardar') }}</button>
            <a href="{{ route('planSuscripcion') }}" class="btn btn-secondary mb-3">{{ __('idioma.volver') }}</a>
        </form>
    </div>
@endsection
