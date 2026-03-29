
@include('partials.alerts')

@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow">
            <div class="card-header bg-warning">
                <h5 class="mb-0">Editar Usuario</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" value="{{ $usuario->nombre }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Apellido Paterno</label>
                            <input type="text" name="apellidoPaterno" class="form-control" value="{{ $usuario->apellidoPaterno }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Apellido Materno</label>
                            <input type="text" name="apellidoMaterno" class="form-control" value="{{ $usuario->apellidoMaterno }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" value="{{ $usuario->telefono }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="email" name="correoElectronico" class="form-control" value="{{ $usuario->correoElectronico }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de Nacimiento</label>
                            <input type="date" name="fechaNacimiento" class="form-control" value="{{ $usuario->fechaNacimiento }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nueva contraseña (opcional)</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        @if(session('usuarioAdmin'))
                            <div class="mb-3 form-check">
                                <input 
                                    type="checkbox" 
                                    class="form-check-input" 
                                    id="es_admin" 
                                    name="es_admin" 
                                    value="1"
                                    {{ $usuario->es_admin ? 'checked' : '' }}
                                >
                                <label class="form-check-label" for="es_admin">
                                    Administrador
                                </label>
                            </div>
                        @endif

                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary me-2">
                            Cancelar
                        </a>

                        <button type="submit" class="btn btn-warning">
                            Actualizar Usuario
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection