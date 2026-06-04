@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">{{ __('idioma.editarPlanSuscripcion') }}</h1>

        <form action="{{ route('actualizarPlan', $plan->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nombre --}}
            <div class="mb-3">
                <label class="form-label">{{ __('idioma.nombre') }}</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $plan->nombre) }}" required>
                @error('nombre')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Precio --}}
            <div class="mb-3">
                <label class="form-label">{{ __('idioma.precio') }} (€)</label>
                <input type="number" name="precio" class="form-control" value="{{ old('precio', $plan->precio) }}" min="0" step="0.01" required>
                @error('precio')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Duración --}}
            <div class="mb-3">
                <label class="form-label">{{ __('idioma.duracion') }} ({{ __('idioma.meses') }})</label>
                <input type="number" name="duracion" class="form-control" value="{{ old('duracion', $plan->duracion) }}" min="1" required>
                @error('duracion')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Botones --}}
            <button type="submit" class="btn btn-success">{{ __('idioma.guardar') }}</button>
            <a href="{{ route('planSuscripcion') }}" class="btn btn-secondary">{{ __('idioma.volver') }}</a>
        </form>
    </div>
@endsection
