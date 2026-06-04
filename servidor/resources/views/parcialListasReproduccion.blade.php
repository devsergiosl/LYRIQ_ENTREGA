<table class="table table-dark table-bordered">
    <thead>
        <tr>
            <th>{{ __('idioma.id') }}</th>
            <th>{{ __('idioma.nombre') }}</th>
            <th>{{ __('idioma.creador') }}</th>
            <th>{{ __('idioma.fecha_creacion') }}</th>
            <th>{{ __('idioma.privacidad') }}</th>
            <th>{{ __('idioma.acciones') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($listas as $lista)
            <tr>
                <td>{{ $lista->id }}</td>
                <td>{{ $lista->nombre_lista }}</td>
                <td>{{ $lista->usuarios->name ?? 'Sin usuario' }}</td>
                <td>{{ $lista->fecha_creacion }}</td>
                <td>{{ $lista->privacidad }}</td>
                <td>
                    <a href="{{ route('editarLista', $lista->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                
                    <form action="{{ route('lista.destroy', $lista->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar esta lista?')">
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
    {{ $listas->links('vendor.pagination.bootstrap-4') }}
</div>
