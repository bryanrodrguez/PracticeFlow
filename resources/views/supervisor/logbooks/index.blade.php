@extends('layouts.app')

@section('title', 'Bitácoras de ' . $student->user->fullName())

@section('nav')
    @include('supervisor._nav')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Bitácoras de {{ $student->user->fullName() }}</h1>
            <p class="text-muted mb-0">
                RUT: {{ $student->user->rut ?? '—' }} · Total registradas: {{ $totalLogbooks }}
            </p>
        </div>
        <a href="{{ route('supervisor.students.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver a mis alumnos
        </a>
    </div>

    @if ($logbooksByWeek->isEmpty())
        <div class="card">
            <div class="card-body text-center text-muted py-4">
                El alumno {{ $student->user->fullName() }} aún no cuenta con bitácoras registradas.
            </div>
        </div>
    @else
        @foreach ($logbooksByWeek as $weekRange => $weekLogbooks)
            <div class="card mb-3">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-calendar-week"></i> Semana del {{ $weekRange }}
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Descripción</th>
                                    <th>Adjunto</th>
                                    <th>Estado</th>
                                    <th class="text-end">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($weekLogbooks as $logbook)
                                    <tr>
                                        <td class="text-nowrap">{{ $logbook->logbook_date->format('d-m-Y') }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($logbook->description, 100) }}</td>
                                        <td>
                                            @if ($logbook->file_path)
                                                <a href="{{ route('supervisor.logbooks.download', $logbook) }}" class="btn btn-sm btn-outline-secondary">
                                                    <i class="bi bi-download"></i> Descargar
                                                </a>
                                            @else
                                                <span class="text-muted small">Sin archivo</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($logbook->response !== null && $logbook->response !== '')
                                                <span class="badge text-bg-success">Respondida</span>
                                            @else
                                                <span class="badge text-bg-warning">Pendiente</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('supervisor.logbooks.show', $logbook) }}" class="btn btn-sm btn-brand">
                                                <i class="bi bi-pencil-square"></i> Revisar / Responder
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
@endsection
