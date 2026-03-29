@extends('layouts.app')

@section('content')

<h2 class="mb-4">Registro de usuario</h2>

@include('partials.alerts')

<form action="{{ route('registro.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Apellido paterno</label>
        <input type="text" name="apellidoPaterno" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Apellido materno</label>
        <input type="text" name="apellidoMaterno" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="correoElectronico" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha de nacimiento</label>
        <input type="date" name="fechaNacimiento" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Confirmar contraseña</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Registrarse</button>
    <a href="{{ route('login') }}" class="btn btn-secondary">Volver al login</a>
</form>

@endsection