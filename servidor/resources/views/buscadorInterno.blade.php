@extends('layouts.personalizada')

@section('contido')
    <div class="container mt-4">
        <h2 class="mb-4">Buscador de canciones</h2>

        <input type="text" id="busqueda" class="form-control" placeholder="{{ __('idioma.ingrese_titulo') }}">

        <div id="resultados" class="mt-4"></div>
    </div>
@endsection

@section('scripts')
    
    <script>
        $(document).ready(function () {
            $('#busqueda').on('keyup', function () {
                let query = $(this).val();

                if (query.length > 1) {
                    $.ajax({
                        url: '{{ route("busqueda.ajax") }}',
                        type: 'GET',
                        data: { q: query },
                        success: function (data) {
                            let html = '';

                            if (data.length > 0) {
                                data.forEach(cancion => {
                                    html += `
                                        <div class="card mb-2 bg-dark text-white">
                                            <div class="card-body">
                                                <h5 class="card-title">${cancion.titulo}</h5>
                                                <p class="card-text"><strong>{{ __('idioma.artista') }}:</strong> ${cancion.artista.nombre}</p>
                                                <p class="card-text"><strong>{{ __('idioma.duracion') }}:</strong> ${cancion.duracion}</p>
                                                <a href="/seleccionarLista/${cancion.id}" class="btn btn-success btn-sm">{{ __('idioma.añadir') }}</a>
                                            </div>
                                        </div>
                                    `;
                                });
                            } else {
                                html = '<div class="alert alert-warning">No se han encontrado resultados.</div>';
                            }

                            $('#resultados').html(html);
                        },
                        error: function () {
                            $('#resultados').html('<div class="alert alert-danger">Error en la búsqueda.</div>');
                        }
                    });
                } else {
                    $('#resultados').empty();
                }
            });
        });
    </script>
@endsection
