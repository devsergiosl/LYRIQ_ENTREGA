@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">{{ __('idioma.artistas') }}</h1>
        
        <a href="{{ route('nuevoArtista') }}" class="btn btn-primary mb-3">{{ __('idioma.nuevoArtista') }}</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div id="tablaArtistas">
            @include('parcialArtistas', ['artistas' => $artistas])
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
            url: "{{ route('artistas') }}?page=" + page,
            success: function(data) {
                $('#tablaArtistas').html(data);
            }
        });
    });
});
</script>
@endsection