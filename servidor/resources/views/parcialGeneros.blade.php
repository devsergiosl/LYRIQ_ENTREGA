<table class="table table-dark table-bordered">
    <thead>
        <tr>
            <th>{{ __('idioma.id') }}</th>
            <th>{{ __('idioma.nombre') }}</th>
            <th>{{ __('idioma.descripcion') }}</th>
            <th>{{ __('idioma.subgenero') }}</th>
            <th>{{ __('idioma.origen') }}</th>
            <th>{{ __('idioma.popularidad') }}</th>
            <th>{{ __('idioma.acciones') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($generos as $genero)
            <tr>
                <td>{{ $genero->id }}</td>
                <td>{{ $genero->nombre }}</td>
                <td>{{ $genero->descripcion }}</td>
                <td>{{ $genero->subgenero }}</td>
                <td>{{ $genero->origen }}</td>
                <td>{{ $genero->popularidad }}</td>
                <td>
                    <a href="{{ route('editarGenero', $genero->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('generos.destroy', $genero->id) }}" method="POST" class="d-inline">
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
<div class="d-flex justify-content-center">
    {{ $generos->links('vendor.pagination.bootstrap-4') }}
</div>
