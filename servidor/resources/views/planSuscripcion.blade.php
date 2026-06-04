@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">{{ __('idioma.planSuscripcion') }}</h1>

        <a href="{{ route('nuevoPlan') }}" class="btn btn-primary mb-3">{{ __('idioma.nuevoPlanSuscripcion') }}</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div id="tablaPlanes">
            @include('parcialPlanSuscripcion', ['planes' => $planes])
        </div>
    </div>
@endsection
