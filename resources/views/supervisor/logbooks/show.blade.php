@extends('layouts.app')

@section('title', 'Revisar Bitácora')

@section('nav')
    @include('supervisor._nav')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Evaluación de Bitácora</h1>
            <p class="text-muted mb-0">
                Alumno: {{ $logbook->student->user->fullName() }} · Fecha: {{ $logbook->logbook_date->format('d-m-Y') }}
            </p>
        </div>
        <a href="{{ route('supervisor.students.logbooks.index', $logbook->student) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver a bitácoras
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Contenido de la bitácora</h2>
                    <p class="mb-3">{{ $logbook->description }}</p>

                    @if ($logbook->file_path)
                        <a href="{{ route('supervisor.logbooks.download', $logbook) }}" class="btn btn-outline-primary">
                            <i class="bi bi-download"></i> Descargar archivo adjunto
                        </a>
                    @else
                        <div class="text-muted small">Esta bitácora no incluye archivo adjunto.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Retroalimentación del tutor</h2>

                    @if ($logbook->response !== null && $logbook->response !== '')
                        <div class="alert alert-info">
                            <strong>Bitácora ya evaluada.</strong> Enviar una nueva respuesta reemplazará la retroalimentación anterior.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('supervisor.logbooks.respond', $logbook) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="response" class="form-label">Respuesta</label>
                            <textarea
                                name="response"
                                id="response"
                                rows="6"
                                maxlength="2000"
                                class="form-control @error('response') is-invalid @enderror"
                                placeholder="Escribe aquí tu retroalimentación..."
                                required
                            >{{ old('response', $logbook->response) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-brand">
                            <i class="bi bi-send"></i> Guardar respuesta
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
