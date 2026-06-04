<table class="table table-dark table-hover text-center w-75" style="border-radius: 15px; overflow: hidden;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Fecha registro</th>
            <th>Plan suscripción</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($usuarios as $usuario)
            <tr>
                <td>{{ $usuario->id }}</td>
                <td>{{ $usuario->name }}</td>
                <td>{{ $usuario->email }}</td>
                <td>{{ $usuario->rol }}</td>
                <td>{{ $usuario->fecha_registro }}</td>
                <td>{{ $usuario->plan->nombre ?? 'Sin plan' }}</td>
                <td>
                    <a href="{{ route('editarUsuario', $usuario->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('usuario.destroy', $usuario->id) }}" method="POST" class="d-inline">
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

{{-- Paginación --}}
<div class="d-flex justify-content-center mt-3">
    {!! $usuarios->links('vendor.pagination.bootstrap-4') !!}
</div>
