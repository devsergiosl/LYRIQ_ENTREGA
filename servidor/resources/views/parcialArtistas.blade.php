<table class="table table-dark table-bordered">
    <thead>
        <tr>
            <th>{{ __('idioma.id') }}</th>
            <th>{{ __('idioma.nombre') }}</th>
            <th>{{ __('idioma.nacionalidad') }}</th>
            <th>{{ __('idioma.genero') }}</th>
            <th>{{ __('idioma.discografia') }}</th>
            <th>{{ __('idioma.numeroAlbumes') }}</th>
            <th>{{ __('idioma.numeroSeguidores') }}</th>
            <th>{{ __('idioma.anosActivo') }}</th>
            <th>{{ __('idioma.acciones') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($artistas as $artista)
            <tr>
                <td>{{ $artista->id }}</td>
                <td>{{ $artista->nombre }}</td>
                <td>{{ $artista->nacionalidad }}</td>
                <td>{{ $artista->genero->nombre ?? 'Sin género' }}</td>
                <td>{{ $artista->discografica }}</td>
                <td>{{ $artista->numero_albumes }}</td>
                <td>{{ $artista->seguidores }}</td>
                <td>{{ $artista->anos_activo }}</td>
                <td>
                    <a href="{{ route('editarArtista', $artista->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('artistas.destroy', $artista->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este género?')">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>                            
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Paginación -->
<div class="d-flex justify-content-center mt-3">
    {!! $artistas->links('vendor.pagination.bootstrap-4') !!}
</div>