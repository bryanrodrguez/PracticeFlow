@extends('layouts.app')

@section('title', 'Crear centro de práctica')

@section('nav')
    @include('admin.partials.nav')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Nuevo centro de práctica</h1>
            <p class="text-muted mb-0">Registra una empresa o institución para asignar alumnos en práctica.</p>
        </div>
        <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.companies.store') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="rut" class="form-label">RUT empresa <span class="text-danger">*</span></label>
                        <input type="text" id="rut" name="rut" value="{{ old('rut') }}" class="form-control @error('rut') is-invalid @enderror" placeholder="76.123.456-7" maxlength="12" required>
                        @error('rut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="description" class="form-label">Nombre o descripción <span class="text-danger">*</span></label>
                        <input type="text" id="description" name="description" value="{{ old('description') }}" class="form-control @error('description') is-invalid @enderror" required>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="email" class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="boss_name" class="form-label">Nombre del jefe directo <span class="text-danger">*</span></label>
                        <input type="text" id="boss_name" name="boss_name" value="{{ old('boss_name') }}" class="form-control @error('boss_name') is-invalid @enderror" required>
                        @error('boss_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="boss_phone" class="form-label">Teléfono del jefe directo <span class="text-danger">*</span></label>
                        <input type="text" id="boss_phone" name="boss_phone" value="{{ old('boss_phone') }}" class="form-control @error('boss_phone') is-invalid @enderror" placeholder="+56 9 1234 5678" maxlength="30" required>
                        @error('boss_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-check-lg"></i> Crear centro
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
