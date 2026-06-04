<table class="table table-dark">
    <thead>
        <tr>
            <th>{{ __('idioma.id') }}</th>
            <th>{{ __('idioma.nombre') }}</th>
            <th>{{ __('idioma.precio') }}</th>
            <th>{{ __('idioma.duracion') }}</th>
            <th>{{ __('idioma.acciones') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($planes as $plan)
            <tr>
                <td>{{ $plan->id }}</td>
                <td>{{ $plan->nombre }}</td>
                <td>{{ $plan->precio }}€</td>
                <td>{{ $plan->duracion }}</td>
                <td>
                    <a href="{{ route('editarPlan', $plan->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('planes.destroy', $plan->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este plan?')">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Links de paginación -->
<div class="d-flex justify-content-center">
    {!! $planes->links('vendor.pagination.bootstrap-4') !!}
</div>
