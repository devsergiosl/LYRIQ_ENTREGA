@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">{{ __('idioma.listasReproduccion') }}</h1>
        
        <a href="{{ route('nuevoLista') }}" class="btn btn-primary mb-3">{{ __('idioma.nuevaLista') }}</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div id="tablaListas">
            @include('parcialListasReproduccion', ['listas' => $listas])
        </div>
    </div>
@endsection
@section('scripts')
<script>
$(document).ready(function() {
    $(document).on('click', '.pagination a', function(event) {
        event.preventDefault();
        let page = $(this).attr('href').split('page=')[1];

        /* Efecto de carga */
        $('#tablaListas').css('opacity', '0.5');

        $.ajax({
            url: "{{ route('listasReproduccion') }}?page=" + page,
            success: function(data) {
                $('#tablaListas').html(data);
                $('#tablaListas').css('opacity', '1');
            },
            error: function() {
                alert("Hubo un error al cargar los datos.");
                $('#tablaListas').css('opacity', '1');
            }
        });
    });
});
</script>
@endsection