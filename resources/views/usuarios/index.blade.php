@extends('layouts.app')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    
    <div>
        <h2 class="mb-0">Usuarios</h2>
        <small class="text-muted d-block">Listado general de usuarios registrados</small>

        <small class="text-primary fw-semibold">
            <i class="fa-solid fa-user me-1"></i>
            {{ session('usuarioNombre') }} {{ session('usuarioApellidoPaterno') }}
            ({{ session('usuarioAdmin') ? 'Administrador' : 'Usuario' }})
        </small>
    </div>

    <div class="d-flex gap-2 align-items-center">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger px-4 py-2">
                <i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar sesión
            </button>
        </form>

        @if(session('usuarioAdmin'))
            <a href="{{ route('usuarios.create') }}" class="btn btn-success px-4 py-2">
                <i class="fas fa-user-plus me-2"></i> Nuevo Usuario
            </a>
        @endif
    </div>

</div>

@include('partials.alerts')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-users me-1"></i> Tabla de Usuarios</span>
        <span class="badge bg-light text-dark">Total: {{ $usuarios->count() }}</span>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 80px;" class="text-center">ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th style="width: 140px;">Teléfono</th>
                        <th style="width: 160px;">Fecha Nacimiento</th>
                        <th style="width: 170px;" class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td class="text-center fw-semibold">{{ $usuario->id }}</td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $usuario->nombre }} {{ $usuario->apellidoPaterno }} {{ $usuario->apellidoMaterno }}
                                </div>
                            </td>

                            <td>
                                <i class="fa-solid fa-envelope me-1 text-secondary"></i>
                                {{ $usuario->correoElectronico }}
                            </td>

                            <td>
                                <i class="fa-solid fa-phone me-1 text-secondary"></i>
                                {{ $usuario->telefono }}
                            </td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $usuario->fechaNacimiento }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if(session('usuarioAdmin'))
                                    <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-warning btn-sm me-1">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('¿Seguro que deseas eliminar este usuario?')"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">Sin permisos</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fa-solid fa-circle-info me-1"></i>
                                    No hay usuarios registrados.
                                </div>

                                @if(session('usuarioAdmin'))
                                    <a href="{{ route('usuarios.create') }}" class="btn btn-success btn-sm mt-2">
                                        <i class="fa-solid fa-user-plus me-1"></i> Crear el primero
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection