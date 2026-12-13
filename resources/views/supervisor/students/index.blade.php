@extends('layouts.app')

@section('title', 'Mis Alumnos')

@section('nav')
    @include('supervisor._nav')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Mis Alumnos</h1>
            <p class="text-muted mb-0">Alumnos en práctica vinculados a tu supervisión</p>
        </div>
        <a href="{{ route('supervisor.students.available') }}" class="btn btn-brand">
            <i class="bi bi-person-plus"></i> Agregar alumno
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($students->isEmpty())
                <div class="p-4 text-center text-muted">
                    Aún no tienes alumnos vinculados.
                    <a href="{{ route('supervisor.students.available') }}">Agregar un alumno</a>.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>RUT</th>
                                <th>Alumno</th>
                                <th>Carrera</th>
                                <th>Bitácoras</th>
                                <th>Práctica</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                <tr>
                                    <td class="text-nowrap">{{ $student->user->rut ?? '—' }}</td>
                                    <td>
                                        <div class="fw-medium">{{ $student->user->fullName() }}</div>
                                        <div class="small text-muted">{{ $student->user->email }}</div>
                                    </td>
                                    <td>{{ $student->career?->name ?? '—' }}</td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('supervisor.students.logbooks.index', $student) }}" class="btn btn-sm btn-outline-primary text-nowrap">
                                            <i class="bi bi-journal-text"></i> Bitácoras ({{ $student->logbooks_count }})
                                        </a>
                                    </td>
                                    <td class="text-nowrap">
                                        @if ($student->latestPractice)
                                            <a href="{{ route('practices.show', $student->latestPractice) }}" class="btn btn-sm btn-outline-{{ $student->latestPractice->status->color() }} text-nowrap">{{ $student->latestPractice->status->label() }}</a>
                                        @else
                                            <span class="badge text-bg-secondary">Sin práctica</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <form method="POST" action="{{ route('supervisor.students.detach', $student) }}" class="d-inline" onsubmit="return confirm('¿Seguro que deseas desvincular a este alumno?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger text-nowrap">
                                                <i class="bi bi-person-dash"></i> Desvincular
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
