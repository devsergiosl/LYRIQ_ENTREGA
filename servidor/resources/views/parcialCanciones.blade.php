<table class="table table-dark table-bordered">
    <thead>
        <tr>
            <th>{{ __('idioma.id') }}</th>
            <th>{{ __('idioma.titulo') }}</th>
            <th>{{ __('idioma.album') }}</th>
            <th>{{ __('idioma.artista') }}</th>
            <th>{{ __('idioma.genero') }}</th>
            <th>{{ __('idioma.añoLanzamiento') }}</th>
            <th>{{ __('idioma.duracion') }}</th>
            <th>{{ __('idioma.numeroReproducciones') }}</th>
            <th>{{ __('idioma.acciones') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($canciones as $cancion)
            <tr>
                <td>{{ $cancion->id }}</td>
                <td>{{ $cancion->titulo }}</td>
                <td>{{ $cancion->album }}</td>
                <td>{{ $cancion->artista->nombre ?? 'Sin artista' }}</td>
                <td>{{ $cancion->genero->nombre ?? 'Sin género' }}</td>
                <td>{{ $cancion->anio_lanzamiento }}</td>
                <td>{{ $cancion->duracion }}</td>
                <td>{{ $cancion->numero_reproducciones }}</td>
                <td>
                    <a href="{{ route('editarCancion', $cancion->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('cancion.destroy', $cancion->id) }}" method="POST" class="d-inline">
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
    {!! $canciones->links('vendor.pagination.bootstrap-4') !!}
</div>
