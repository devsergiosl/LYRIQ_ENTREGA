@extends('layouts.personalizada')

@section('contido')
    <div class="container py-4">
        <h1 class="my-4 text-center">{{ __('idioma.planSuscripcion') }}</h1>
        <p class="text-center">{{ __('idioma.tiposPlanes') }}</p>

        <div class="d-flex justify-content-center my-4">
            <span class="me-2">{{ __('idioma.mensual') }}</span>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="toggleAnnual" onchange="togglePricing()">
            </div>
            <span class="ms-2">{{ __('idioma.anual') }} <span class="text-success">(Ahorra 20%)</span></span>
        </div>
        
        <div class="row">
            @foreach ($planes as $plan)
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 shadow-purple-bottom text-white">
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $plan->nombre }}</h5>
                            <p class="card-text text-muted">{{ $plan->descripcion }}</p>
                            <div class="fs-4 fw-bold">
                                {{-- Precio mensual --}}
                                <span class="price-monthly">{{ number_format($plan->precio, 2) }}€</span>
                                {{-- Precio anual --}}
                                <span class="price-annual d-none">
                                    {{ number_format($plan->precio * 12 * 0.8, 2) }}€
                                </span>
                                <span class="">/ <span class="duration">{{ __('idioma.mes') }}</span></span>
                            </div>                            
                            <ul class="list-unstyled mt-3 text-start">
                                @if ($plan->nombre == 'Básico')
                                    <li><i class="fas fa-music text-primary"></i> {{ __('idioma.hasta_playlists') }}5</li>
                                    <li><i class="fas fa-headphones text-primary"></i> {{ __('idioma.calidad_estandar') }}</li>
                                    <li><i class="fas fa-wifi text-primary"></i> {{ __('idioma.reproduccion_online') }}</li>
                                    <li><i class="fas fa-star-half-alt text-primary"></i> {{ __('idioma.recomendaciones_basicas') }}</li>
                                @elseif ($plan->nombre == 'Estándar')
                                    <li><i class="fas fa-music text-primary"></i> {{ __('idioma.hasta_playlists') }}20</li>
                                    <li><i class="fas fa-headphones text-primary"></i> {{ __('idioma.calidad_hd') }}</li>
                                    <li><i class="fas fa-download text-primary"></i> {{ __('idioma.sincronizacion_offline') }}</li>
                                    <li><i class="fas fa-star text-primary"></i> {{ __('idioma.recomendaciones_personalizadas') }}</li>
                                    <li><i class="fas fa-user-shield text-primary"></i> {{ __('idioma.soporte_prioritario') }}</li>
                                @elseif ($plan->nombre == 'Premium')
                                    <li><i class="fas fa-infinity text-primary"></i> {{ __('idioma.hasta_playlists') }}∞</li>
                                    <li><i class="fas fa-headphones-alt text-primary"></i> {{ __('idioma.calidad_hifi') }}</li>
                                    <li><i class="fas fa-mobile-alt text-primary"></i> {{ __('idioma.sincronizacion_multidispositivo') }}s</li>
                                    <li><i class="fas fa-lock-open text-primary"></i> {{ __('idioma.contenido_exclusivo') }}</li>
                                    <li><i class="fas fa-life-ring text-primary"></i> {{ __('idioma.soporte_24_7') }}</li>
                                @elseif ($plan->nombre == 'Familiar')
                                    <li><i class="fas fa-users text-primary"></i> {{ __('idioma.perfiles_familia') }}6</li>
                                    <li><i class="fas fa-music text-primary"></i> {{ __('idioma.hasta_playlists') }}∞</li>
                                    <li><i class="fas fa-shield-alt text-primary"></i> {{ __('idioma.control_parental') }}</li>
                                    <li><i class="fas fa-cloud text-primary"></i> {{ __('idioma.sincronizacion_multidispositivo') }}</li>
                                    <li><i class="fas fa-headset text-primary"></i> {{ __('idioma.soporte_24_7') }}</li>
                                @endif
                            </ul>
                        </div>
                
                        <div class="card-footer text-center">
                            <button class="btn btn-secondary w-100" disabled>{{ __('idioma.proximamente') }}</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection