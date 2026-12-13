@extends('layouts.app')

@section('title', 'Agregar Alumnos')

@section('nav')
    @include('supervisor._nav')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Agregar Alumnos</h1>
            <p class="text-muted mb-0">Vincula alumnos disponibles sin tutor asignado</p>
        </div>
        <a href="{{ route('supervisor.students.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver a mis alumnos
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h2 class="h5 mb-3">Vincular por RUT o correo</h2>
            <form method="POST" action="{{ route('supervisor.students.attach') }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-8">
                    <label for="identifier" class="form-label">RUT o correo electrónico del alumno</label>
                    <input
                        type="text"
                        name="identifier"
                        id="identifier"
                        value="{{ old('identifier') }}"
                        class="form-control @error('identifier') is-invalid @enderror"
                        placeholder="Ej: 12.345.678-9 o alumno@demo.test"
                        required
                    >
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-brand w-100">
                        <i class="bi bi-link-45deg"></i> Vincular alumno
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h5 mb-0">Alumnos sin tutor asignado</h2>
                <form method="GET" action="{{ route('supervisor.students.available') }}" class="d-flex gap-2">
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        class="form-control form-control-sm"
                        style="min-width: 280px;"
                        placeholder="Buscar por RUT, correo o nombre"
                    >
                    <button type="submit" class="btn btn-sm btn-outline-secondary text-nowrap">Buscar</button>
                    @if ($search !== '')
                        <a href="{{ route('supervisor.students.available') }}" class="btn btn-sm btn-outline-secondary text-nowrap">Limpiar</a>
                    @endif
                </form>
            </div>

            @if ($availableStudents->isEmpty())
                <p class="text-muted mb-0">No hay alumnos disponibles sin tutor asignado.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>RUT</th>
                                <th>Alumno</th>
                                <th>Carrera</th>
                                <th class="text-end">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($availableStudents as $student)
                                <tr>
                                    <td class="text-nowrap">{{ $student->user->rut ?? '—' }}</td>
                                    <td>
                                        <div class="fw-medium">{{ $student->user->fullName() }}</div>
                                        <div class="small text-muted">{{ $student->user->email }}</div>
                                    </td>
                                    <td>{{ $student->career?->name ?? '—' }}</td>
                                    <td class="text-end text-nowrap">
                                        <form method="POST" action="{{ route('supervisor.students.attach') }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="student_id" value="{{ $student->id }}">
                                            <button type="submit" class="btn btn-sm btn-success text-nowrap">
                                                <i class="bi bi-person-plus"></i> Vincular
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
