@extends('layouts.personalizada')

@section('contido')
    <div class="container mt-5">
        <h1 class="fw-bold">{{ __('idioma.inicio') }}</h1>
        
        {{-- Sección de lo más escuchado --}}
        <h2 class="text-center mt-4 mb-4">{{ __('idioma.lomasescuchado') }} 🎧</h2>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Carrusel --}}
        <div id="demo" class="carousel slide" data-ride="carousel">
            <div class="carousel-indicators">
                @foreach($top['playlists']['items'] as $index => $playlist)
                    <li data-target="#demo" data-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}"></li>
                @endforeach
            </div>
        
            <div class="carousel-inner rounded">
                @foreach($top['playlists']['items'] as $index => $playlist)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                        <img src="{{ $playlist['data']['images']['items'][0]['sources'][0]['url'] ?? 'https://via.placeholder.com/1100x500' }}" 
                        alt="{{ $playlist['data']['name'] }}">
                        <div class="carousel-caption text-white p-3 rounded">
                            <h3>{{ $playlist['data']['name'] }}</h3>
                            <p>
                                <a href="{{ $playlist['data']['uri'] }}" target="_blank" class="btn btn-success">
                                    {{ __('idioma.escucharenSpotify') }}
                                </a>
                            </p>
                        </div>   
                    </div>
                @endforeach
            </div>
        
            <a class="carousel-control-prev" href="#demo" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#demo" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>                

        {{-- Sección de listas --}}
        <div class="mt-5">
            <h2 class="text-center mt-4 mb-4">{{ __('idioma.listasReproduccion') }}</h2>

            @if (!isset($listas) || $listas->isEmpty())
                <p class="text-muted text-center">No hay listas disponibles.</p>
            @else
                <div class="row">
                    @foreach ($listas as $lista)
                        <div class="col-md-4 mb-4">
                            <div class="card bg-dark text-light shadow-lg rounded h-100">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">{{ $lista->nombre_lista }}</h5>
                                    <p class="card-text"><strong>{{ __('idioma.creador') }}:</strong> {{ $lista->usuarios->name ?? 'Sin usuario' }}</p>
                                    <p class="card-text"><strong>{{ __('idioma.fecha_creacion') }}:</strong> {{ $lista->fecha_creacion }}</p>
                                    <a href="{{ route('detallesLista', $lista->id) }}" classs="btn mt-auto">
                                        {{ __('idioma.verLista') }}
                                    </a>
                                </div>
                            </div>
                        </div>                   
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection