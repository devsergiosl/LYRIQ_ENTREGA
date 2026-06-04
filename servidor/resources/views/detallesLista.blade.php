@extends('layouts.personalizada')

@section('contido')
<div class="container mt-5">
    <h1>{{ __('idioma.detallesLista') }}</h1>
    
    <div class="text-start mb-3">
        <a href="{{ route('inicio') }}" class="btn fw-bold" style="background-color: #2d2d50; color: white;"s>
            ⬅ {{ __('idioma.volver') }}
        </a>
    </div>
    <div class="card text-light shadow-lg rounded" style="background: linear-gradient(to bottom, #2d2d50, #6a0dad); padding: 20px; border-radius: 15px;">
        <div class="card-body">
            <h1 class="fw-bold">{{ $lista->nombre_lista }}</h1>
            <p><strong>{{ __('idioma.creador') }}:</strong> {{ $lista->usuarios->name ?? 'Sin usuario' }}</p>
            <p><strong>{{ __('idioma.fecha_creacion') }}:</strong> {{ $lista->fecha_creacion }}</p>

            <h2 class="mt-4">{{ __('idioma.canciones') }}</h2>
            @if ($lista->canciones->isEmpty())
                <p class="text-muted">{{ __('idioma.nohayCanciones') }}</p>
            @else
                <ul class="list-group border">
                    @foreach ($lista->canciones as $cancion)
                        <li class="list-group-item text-light" style="background: linear-gradient(to right, #2d2d50, #6a0dad); border: none;">
                            <strong>{{ $cancion->titulo }}</strong> - {{ $cancion->artista->nombre ?? 'Desconocido' }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
