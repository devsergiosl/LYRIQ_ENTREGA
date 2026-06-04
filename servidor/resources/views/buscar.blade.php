@extends('layouts.personalizada')

@section('contido')
    <div class="container mt-4">
        <h1 class="text-center">{{ __('idioma.explorar') }}</h1>

        {{-- Formulario de búsqueda --}}
        <form action="{{ route('buscar.resultados') }}" method="POST" class="d-flex justify-content-center mt-3">
            @csrf
            <div class="input-group w-50">
                <input type="text" name="query" class="form-control" placeholder="{{ __('idioma.holderbuscar') }}" required>
                <button class="btn btn-primary" type="submit">{{ __('idioma.botonbuscar') }}</button>
            </div>
        </form>

        @if(isset($query) && !empty($query))
            <h2 class="mt-4">{{ __('idioma.resultados') }}: <span class="text-primary">{{ $query }}</span></h2>

            @if(!empty($canciones))
                <div class="row g-4 mt-3">
                    @foreach($canciones as $cancion)
                        <div class="col-md-4">
                            <div class="card bg-dark text-white shadow-lg h-100">
                                <img src="{{ $cancion['cover'] }}" class="card-img-top img-fluid" alt="Cover Art">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ $cancion['titulo'] }}</h5>
                                    
                                    <p class="card-text">
                                        <strong>{{ __('idioma.artistas') }}:</strong> 
                                        @foreach($cancion['artistas'] as $artista)
                                            <a href="{{ $artista['url'] }}" target="_blank" class="text-info">
                                                {{ $artista['nombre'] }}
                                            </a>@if (!$loop->last), @endif
                                        @endforeach
                                    </p>

                                    <p class="card-text">
                                        <strong>{{ __('idioma.album') }}:</strong> 
                                        <a href="#" class="text-warning">{{ $cancion['album'] }}</a>
                                    </p>

                                    <p class="card-text">
                                        <strong>{{ __('idioma.duracion') }}:</strong> {{ $cancion['duracion'] }}
                                    </p>

                                    <div class="mt-auto">
                                        <a href="{{ $cancion['shareUrl'] }}" target="_blank" class="btn btn-success w-100">
                                            {{ __('idioma.escucharenSpotify') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-danger text-center mt-4">
                    {{ __('idioma.no_resultados') }}
                </div>
            @endif
        @endif
    </div>
@endsection
