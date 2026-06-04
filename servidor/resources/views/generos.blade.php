@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">{{ __('idioma.generos') }}</h1>
        
        <a href="{{ route('nuevoGenero') }}" class="btn btn-primary mb-3">{{ __('idioma.crearGenero') }}</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div id="tablaGeneros">
            @include('parcialGeneros', ['generos' => $generos])
        </div>
    </div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $(document).on('click', '.pagination a', function(event) {
        event.preventDefault();
        let page = $(this).attr('href').split('page=')[1];

        $.ajax({
            url: "{{ route('generos') }}?page=" + page,
            success: function(data) {
                $('#tablaGeneros').html(data);
            }
        });
    });
});
</script>
@endsection