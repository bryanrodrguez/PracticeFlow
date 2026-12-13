@extends('layouts.app')

@section('title', 'Editar usuario')

@section('nav')
    @include('admin.partials.nav')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Editar usuario</h1>
            <p class="text-muted mb-0">
                {{ $user->fullName() }}
                <span class="badge text-bg-secondary ms-1">{{ $user->role->label() }}</span>
            </p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Rol</label>
                        <input type="text" class="form-control" value="{{ $user->role->label() }}" disabled>
                    </div>

                    <div class="col-md-4">
                        <label for="rut" class="form-label">RUT <span class="text-danger">*</span></label>
                        <input type="text" id="rut" name="rut" value="{{ old('rut', $user->rut) }}" class="form-control @error('rut') is-invalid @enderror" maxlength="12" required>
                        @error('rut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="email" class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="name" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="last_name" class="form-label">Apellido paterno <span class="text-danger">*</span></label>
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" class="form-control @error('last_name') is-invalid @enderror" required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="mother_last_name" class="form-label">Apellido materno <span class="text-danger">*</span></label>
                        <input type="text" id="mother_last_name" name="mother_last_name" value="{{ old('mother_last_name', $user->mother_last_name) }}" class="form-control @error('mother_last_name') is-invalid @enderror" required>
                        @error('mother_last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label">Nueva contraseña</label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="8" autocomplete="new-password">
                        <div class="form-text">Déjalo vacío para mantener la contraseña actual.</div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                @if ($user->role === \App\Enums\Role::Student)
                    <hr class="my-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="career_id" class="form-label">Carrera <span class="text-danger">*</span></label>
                            <select id="career_id" name="career_id" class="form-select @error('career_id') is-invalid @enderror" required>
                                <option value="">Selecciona una carrera...</option>
                                @foreach ($careers as $career)
                                    <option value="{{ $career->id }}" @selected((string) old('career_id', $assignedCareerId) === (string) $career->id)>
                                        {{ $career->name }} ({{ $career->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('career_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="company_id" class="form-label">Centro de práctica <span class="text-muted">(opcional)</span></label>
                            <select id="company_id" name="company_id" class="form-select @error('company_id') is-invalid @enderror">
                                <option value="">Selecciona un centro de práctica...</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}" @selected((string) old('company_id', $user->student?->company_id) === (string) $company->id)>
                                        {{ $company->description }} ({{ $company->rut }})
                                    </option>
                                @endforeach
                            </select>
                            @error('company_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                @elseif ($user->role === \App\Enums\Role::CareerHead)
                    <hr class="my-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="career_id" class="form-label">Carrera asignada <span class="text-danger">*</span></label>
                            <select id="career_id" name="career_id" class="form-select @error('career_id') is-invalid @enderror" required>
                                <option value="">Selecciona una carrera...</option>
                                @foreach ($careers as $career)
                                    <option value="{{ $career->id }}" @selected((string) old('career_id', $assignedCareerId) === (string) $career->id)>
                                        {{ $career->name }} ({{ $career->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('career_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="campus" class="form-label">Sede <span class="text-danger">*</span></label>
                            <input type="text" id="campus" name="campus" value="{{ old('campus', $user->careerHead?->campus) }}" class="form-control @error('campus') is-invalid @enderror" required>
                            @error('campus')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="faculty" class="form-label">Facultad <span class="text-danger">*</span></label>
                            <input type="text" id="faculty" name="faculty" value="{{ old('faculty', $user->careerHead?->faculty) }}" class="form-control @error('faculty') is-invalid @enderror" required>
                            @error('faculty')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                @endif

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-check-lg"></i> Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
