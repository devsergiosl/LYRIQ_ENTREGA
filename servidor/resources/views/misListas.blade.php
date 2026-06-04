@extends('layouts.personalizada')

@section('contido')
    <br>
    <h1>{{ __('idioma.MisListas') }}</h1>
    <br>
    <div class="container">
        
        <a href="{{ route('nuevoLista') }}" class="btn btn-primary mb-3">{{ __('idioma.crear_lista') }}</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        
        
    <div class="row">
        @foreach ($listas as $lista)
            <div class="col-md-4 mb-4 d-flex align-items-stretch"> 
                <div class="card bg-dark text-white shadow-lg w-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $lista->nombre_lista }}</h5>
                        <p class="card-text"><strong>{{ __('idioma.fecha_creacion') }}:</strong> {{ $lista->fecha_creacion }}</p>
                        <p class="card-text"><strong>{{ __('idioma.privacidad') }}:</strong> {{ $lista->privacidad }}</p>
    
                        <div class="canciones-container flex-grow-1 mt-3">
                            <h6><strong>{{ __('idioma.canciones') }}:</strong></h6>
                            <ul class="list-group list-group-flush bg-dark">
                                @if ($lista->canciones && $lista->canciones->isNotEmpty())
                                @foreach ($lista->canciones as $cancion)
                                    <li class="list-group-item bg-dark text-white d-flex justify-content-between align-items-center">
                                        {{ $cancion->titulo ?? __('idioma.sin_titulo') }} - {{ $cancion->artista->nombre ?? __('idioma.sin_artista') }}
                                        
                                        <form action="{{ route('quitarCancion', ['lista_id' => $lista->id, 'cancion_id' => $cancion->id]) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('{{ __('idioma.confirmar_quitar_cancion') }}')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </li>
                                @endforeach
                                @else
                                    <li class="list-group-item bg-dark text-white">{{ __('idioma.sin_canciones') }}</li>
                                @endif
                            </ul>
                        </div>
    
                        <div class="d-flex justify-content-between mt-3">
                            <a href="{{ route('editarLista', $lista->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('lista.destroy', $lista->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('{{ __('idioma.confirmar_eliminar') }}')"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>    
@endsection

