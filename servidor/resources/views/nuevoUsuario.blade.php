@extends('layouts.personalizada')

@section('contido')
    <div class="container">
        <h1 class="my-4">Crear Usuario</h1>

        <form action="{{ route('guardarUsuario') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Rol</label>
                <select name="rol" class="form-control">
                    <option value="usuario">Usuario</option>
                    <option value="admin">Administrador</option>
                </select>
                @error('rol')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Plan de Suscripción</label>
                <select name="plan_id" class="form-control">
                    <option value="">Sin plan</option>
                    @foreach ($planes as $plan)
                        <option value="{{ $plan->id }}">{{ $plan->nombre }}</option>
                    @endforeach
                </select>
                @error('plan_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="{{ route('usuarios') }}" class="btn btn-secondary">Volver</a>
        </form>
    </div>
@endsection
