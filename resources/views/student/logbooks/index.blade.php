@extends('layouts.app')

@section('title', 'Mis bitácoras')

@section('nav')
    @include('student.partials.nav')
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1">Mis bitácoras</h1>
            <p class="text-muted mb-0">
                @if ($student->supervisor?->user)
                    Tutor asignado: <strong>{{ $student->supervisor->user->fullName() }}</strong>
                @else
                    Aún no tienes un tutor asignado.
                @endif
            </p>
        </div>
        <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Volver al inicio
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($logbooks->isEmpty())
                <div class="p-5 text-center text-muted">
                    <i class="bi bi-journal-x fs-1 d-block mb-2"></i>
                    Aún no has registrado bitácoras.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Semana</th>
                                <th>Descripción</th>
                                <th>Respuesta del tutor</th>
                                <th class="text-end">Adjunto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($logbooks as $logbook)
                                @php
                                    $weekStart = $logbook->logbook_date->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
                                    $weekEnd = $logbook->logbook_date->copy()->endOfWeek(\Carbon\Carbon::SUNDAY);
                                @endphp
                                <tr>
                                    <td class="text-nowrap fw-semibold">{{ $logbook->logbook_date->format('d/m/Y') }}</td>
                                    <td class="text-nowrap small text-muted">
                                        {{ $weekStart->format('d/m/Y') }} – {{ $weekEnd->format('d/m/Y') }}
                                    </td>
                                    <td>{{ $logbook->description }}</td>
                                    <td>
                                        @if ($logbook->response !== null && $logbook->response !== '')
                                            <span class="badge text-bg-success mb-1"><i class="bi bi-check-circle"></i> Respondida</span>
                                            <div class="small">{{ $logbook->response }}</div>
                                        @else
                                            <span class="badge text-bg-secondary"><i class="bi bi-clock"></i> Sin respuesta</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        @if ($logbook->file_path !== null)
                                            <a href="{{ route('student.logbooks.download', $logbook) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-download"></i> Descargar
                                            </a>
                                        @else
                                            <span class="text-muted small">Sin archivo</span>
                                        @endif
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
