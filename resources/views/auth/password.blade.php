@extends('layouts.app')
@section('title', 'Cambiar contraseña')
@section('content')
<div class="card card-body mx-auto" style="max-width:420px">
    <h1 class="h4">Cambiar contraseña</h1>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf @method('PUT')
        <label class="form-label">Contraseña actual</label><input type="password" name="current_password" class="form-control mb-2" required>
        <label class="form-label">Nueva contraseña</label><input type="password" name="password" class="form-control mb-2" required>
        <label class="form-label">Repite la nueva contraseña</label><input type="password" name="password_confirmation" class="form-control mb-3" required>
        <button class="btn btn-brand">Guardar</button>
    </form>
</div>
@endsection
