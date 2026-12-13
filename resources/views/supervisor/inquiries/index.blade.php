@extends('layouts.app')

@section('title', 'Consultas de Alumnos')

@section('nav')
    @include('supervisor._nav')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Consultas de Mis Alumnos</h1>
            <p class="text-muted mb-0">Dudas enviadas por tus alumnos en práctica</p>
        </div>
        <a href="{{ route('supervisor.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver al inicio
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($inquiries->isEmpty())
                <div class="p-4 text-center text-muted">
                    No tienes consultas registradas de tus alumnos.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>RUT</th>
                                <th>Alumno</th>
                                <th>Consulta</th>
                                <th>Estado</th>
                                <th class="text-end">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($inquiries as $inquiry)
                                <tr>
                                    <td class="text-nowrap">{{ $inquiry->student->user->rut ?? '—' }}</td>
                                    <td class="fw-medium">{{ $inquiry->student->user->fullName() }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($inquiry->description, 100) }}</td>
                                    <td>
                                        @if ($inquiry->reply)
                                            <span class="badge text-bg-success">Respondida</span>
                                        @else
                                            <span class="badge text-bg-warning">Pendiente</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('supervisor.inquiries.show', $inquiry) }}" class="btn btn-sm {{ $inquiry->reply ? 'btn-outline-secondary' : 'btn-brand' }} text-nowrap">
                                            <i class="bi bi-reply"></i> {{ $inquiry->reply ? 'Ver / Editar' : 'Responder' }}
                                        </a>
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
