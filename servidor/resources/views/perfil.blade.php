@extends('layouts.personalizada')

@section('contido')
    <div class="container mt-5">
        <h1 class="mb-4">{{ __('idioma.Perfil') }}</h1>

        @if(Auth::check())
            @php
                $usuario = Auth::user();
            @endphp

            <div class="card bg-dark text-white p-4 mb-4 shadow">
                <h2 class="mb-3">{{ __('idioma.bienvenido') }}, {{ $usuario->name }}</h2>

                <p><strong>{{-- {{ __('idioma.email') }} --}}Nombre: </strong> {{ $usuario->name }}</p>
                <p><strong>{{-- {{ __('idioma.email') }} --}}Email: </strong> {{ $usuario->email }}</p>
                <p><strong>{{-- {{ __('idioma.rol') }} --}}Rol: </strong> {{ ucfirst($usuario->rol) }}</p>

                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-danger">{{ __('idioma.cerrar_sesion') }}</button>
                </form>
        
            </div>

        @else
            <p class="text-white">{{ __('idioma.noSesion') }}</p>
        @endif
    </div>
@endsection
