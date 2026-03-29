@extends('layouts.app')

@section('content')

<h2 class="mb-4">Inicio de sesión</h2>

@include('partials.alerts')

<form action="{{ route('login.post') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="correoElectronico" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Iniciar sesión</button>

    <a href="{{ route('registro') }}" class="btn btn-secondary">
        Registrarse
    </a>
</form>

@endsection