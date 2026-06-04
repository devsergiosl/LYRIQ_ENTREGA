@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">{{ __('idioma.canciones') }}</h1>
        
        <a href="{{ route('nuevoCancion') }}" class="btn btn-primary mb-3">{{ __('idioma.nuevaCancion') }}</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div id="tablaCanciones">
            @include('parcialCanciones', ['canciones' => $canciones])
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
                    url: "{{ route('canciones') }}?page=" + page,
                    success: function(data) {
                        $('#tablaCanciones').html(data);
                    }
                });
            });
        });
    </script>
@endsection
