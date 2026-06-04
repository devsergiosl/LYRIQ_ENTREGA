@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">{{ __('idioma.usuarios') }}</h1>

        <a href="{{ route('nuevoUsuario') }}" class="btn btn-primary mb-3">{{ __('idioma.nuevoUsuario')}}</a>

        @if (session('success'))
            <div class="alert alert-success text-center w-75 mx-auto">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-center">
            <div id="tablaUsuarios">
                @include('parcialUsuarios', ['usuarios' => $usuarios])
            </div>
        </div>
    </div>
@endsection