@extends('layouts.app')

@section('title', 'Crear usuario')

@section('nav')
    @include('admin.partials.nav')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Crear usuario</h1>
            <p class="text-muted mb-0">Completa los datos según el rol seleccionado. Para registrar una empresa, usa <a href="{{ route('admin.companies.create') }}">Nuevo centro de práctica</a>.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="role" class="form-label">Rol <span class="text-danger">*</span></label>
                        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                            @foreach ($roles as $role)
                                <option value="{{ $role->value }}" @selected(old('role', 'student') === $role->value)>
                                    {{ $role->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="rut" class="form-label">RUT <span class="text-danger">*</span></label>
                        <input type="text" id="rut" name="rut" value="{{ old('rut') }}" class="form-control @error('rut') is-invalid @enderror" placeholder="12.345.678-9" maxlength="12" required>
                        @error('rut')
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
                        <label for="name" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="last_name" class="form-label">Apellido paterno <span class="text-danger">*</span></label>
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" class="form-control @error('last_name') is-invalid @enderror" required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="mother_last_name" class="form-label">Apellido materno <span class="text-danger">*</span></label>
                        <input type="text" id="mother_last_name" name="mother_last_name" value="{{ old('mother_last_name') }}" class="form-control @error('mother_last_name') is-invalid @enderror" required>
                        @error('mother_last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label">Contraseña <span class="text-danger">*</span></label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="8" required>
                        <div class="form-text">Mínimo 8 caracteres.</div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4 d-none" id="role-divider">

                <div class="row g-3">
                    <div class="col-md-6 d-none" id="field-career">
                        <label for="career_id" class="form-label">Carrera <span class="text-danger">*</span></label>
                        <select id="career_id" name="career_id" class="form-select @error('career_id') is-invalid @enderror">
                            <option value="">Selecciona una carrera...</option>
                            @foreach ($careers as $career)
                                <option value="{{ $career->id }}" @selected((string) old('career_id') === (string) $career->id)>
                                    {{ $career->name }} ({{ $career->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('career_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 d-none" id="field-company">
                        <label for="company_id" class="form-label">Centro de práctica <span class="text-muted">(opcional)</span></label>
                        <select id="company_id" name="company_id" class="form-select @error('company_id') is-invalid @enderror">
                            <option value="">Selecciona un centro de práctica...</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}" @selected((string) old('company_id') === (string) $company->id)>
                                    {{ $company->description }} ({{ $company->rut }})
                                </option>
                            @endforeach
                        </select>
                        @error('company_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 d-none" id="field-campus">
                        <label for="campus" class="form-label">Sede <span class="text-danger">*</span></label>
                        <input type="text" id="campus" name="campus" value="{{ old('campus') }}" class="form-control @error('campus') is-invalid @enderror" placeholder="Ej: Santiago, Viña del Mar">
                        @error('campus')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 d-none" id="field-faculty">
                        <label for="faculty" class="form-label">Facultad <span class="text-danger">*</span></label>
                        <input type="text" id="faculty" name="faculty" value="{{ old('faculty') }}" class="form-control @error('faculty') is-invalid @enderror" placeholder="Ej: Ingeniería">
                        @error('faculty')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-check-lg"></i> Crear usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const roleSelect = document.getElementById('role');
        const divider = document.getElementById('role-divider');
        const fieldCareer = document.getElementById('field-career');
        const fieldCompany = document.getElementById('field-company');
        const fieldCampus = document.getElementById('field-campus');
        const fieldFaculty = document.getElementById('field-faculty');

        const careerInput = document.getElementById('career_id');
        const companyInput = document.getElementById('company_id');
        const campusInput = document.getElementById('campus');
        const facultyInput = document.getElementById('faculty');

        function toggleField(container, input, visible) {
            container.classList.toggle('d-none', !visible);
            input.required = visible;
            input.disabled = !visible;
        }

        function updateRoleFields() {
            const role = roleSelect.value;
            const isStudent = role === 'student';
            const isCareerHead = role === 'career_head';

            divider.classList.toggle('d-none', !isStudent && !isCareerHead);
            toggleField(fieldCareer, careerInput, isStudent || isCareerHead);
            toggleField(fieldCompany, companyInput, isStudent);
            toggleField(fieldCampus, campusInput, isCareerHead);
            toggleField(fieldFaculty, facultyInput, isCareerHead);
        }

        roleSelect.addEventListener('change', updateRoleFields);
        updateRoleFields();
    })();
</script>
@endpush
