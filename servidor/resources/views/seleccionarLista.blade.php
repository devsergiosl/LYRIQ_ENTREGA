@extends('layouts.personalizada')

@section('contido')
    <div class="container mt-4">
        <h1>{{ __('idioma.seleccionar_lista') }}</h1>

        <form method="POST" action="{{ route('agregarCancion') }}">
            @csrf
            <input type="hidden" name="cancion_id" value="{{ $cancion_id }}">
        
            <div class="mb-3">
                <label for="lista_id" class="form-label">{{ __('idioma.seleccione_lista') }}</label>
                <select name="lista_id" id="lista_id" class="form-control" required>
                    @foreach($listas as $lista)
                        <option value="{{ $lista->id }}">{{ $lista->nombre_lista }}</option>
                    @endforeach
                </select>
            </div>
        
            <button type="submit" class="btn btn-primary">{{ __('idioma.agregar') }}</button>       
        </form>        
    </div>
@endsection
