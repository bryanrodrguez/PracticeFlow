@extends('layouts.app')

@section('title', 'Iniciar sesión')
@section('hide-errors', '1')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-aside">
            <div>
                <span class="brand-mark"><i class="bi bi-journal-check"></i></span>
                <h2>Gestión de Prácticas Profesionales</h2>
                <p>Plataforma académica para el seguimiento semanal, consultas y evaluación final de prácticas.</p>
                <ul class="auth-role-list">
                    <li><i class="bi bi-mortarboard"></i> Estudiantes: bitácoras, consultas e informe final</li>
                    <li><i class="bi bi-person-check"></i> Tutores: seguimiento semanal y retroalimentación</li>
                    <li><i class="bi bi-clipboard-check"></i> Jefes de carrera: evaluación y resolución final</li>
                    <li><i class="bi bi-building"></i> Centros de práctica: evaluación externa</li>
                </ul>
            </div>
            <div class="auth-aside-footer">Portal Académico de Prácticas</div>
        </div>

        <div class="auth-form-pane">
            <h1 class="h3 mb-1">Inicio de sesión</h1>
            <p class="small text-muted mb-4">Ingresa con tu correo institucional y contraseña.</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2 mb-3 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="nombre@demo.test" required autofocus autocomplete="username">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Ingresa tu contraseña" required autocomplete="current-password">
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Mostrar contraseña">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-secondary" for="remember">Mantener sesión iniciada</label>
                </div>
                <button type="submit" class="btn btn-brand w-100 py-2">Ingresar</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('togglePassword')?.addEventListener('click', function () {
    const input = document.getElementById('password');
    const icon = this.querySelector('i');
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
});
</script>
@endpush
