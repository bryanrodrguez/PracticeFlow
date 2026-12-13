@extends('layouts.app')

@section('title', 'Panel del alumno')

@section('nav')
    @include('student.partials.nav')
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1">Bienvenido/a, {{ auth()->user()->fullName() }}</h1>
            <p class="text-muted mb-0">
                @if ($student->career)
                    {{ $student->career->name }} ({{ $student->career->code }})
                @endif
                @if ($student->supervisor?->user)
                    · Tutor: <strong>{{ $student->supervisor->user->fullName() }}</strong>
                @endif
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('student.docs.download', 'reglamento') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-file-earmark-text"></i> Reglamento de práctica
            </a>
            <a href="{{ route('student.docs.download', 'formato') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-file-earmark-pdf"></i> Formato de informe
            </a>
        </div>
    </div>

    @if ($student->supervisor_id === null)
        <div class="alert alert-warning d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div>
                Aún no tienes un tutor asignado. Por favor, ponte en contacto con tu tutor para que te agregue a su lista.
            </div>
        </div>
    @endif

    @if ($student->latestPractice)
        <div class="alert alert-light border">Práctica: @include('practices._badge', ['practice' => $student->latestPractice]) <a href="{{ route('practices.show', $student->latestPractice) }}">Ver detalle</a></div>
    @endif
    @if ($student->latestPractice?->status !== \App\Enums\PracticeStatus::Approved)
        <div class="alert alert-info">Podrás registrar bitácoras cuando tengas una práctica en curso.</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h2 class="h5 mb-0"><i class="bi bi-pencil-square text-danger me-1"></i> Registrar bitácora diaria</h2>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        Si ya enviaste una bitácora para la misma fecha, el envío reemplazará el registro anterior y reiniciará la respuesta del tutor.
                    </p>

                    <form method="POST" action="{{ route('student.logbooks.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="logbook_date" class="form-label fw-semibold">Fecha de la bitácora</label>
                            <input
                                type="date"
                                id="logbook_date"
                                name="logbook_date"
                                value="{{ old('logbook_date', $today) }}"
                                max="{{ $today }}"
                                class="form-control @error('logbook_date') is-invalid @enderror"
                                required
                            >
                            @error('logbook_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Actividades realizadas</label>
                            <textarea
                                id="description"
                                name="description"
                                rows="6"
                                maxlength="5000"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Describe las actividades realizadas en tu práctica..."
                                required
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="attachment" class="form-label fw-semibold">Archivo adjunto <span class="text-muted fw-normal">(opcional, máx. 10 MB)</span></label>
                            <input
                                type="file"
                                id="attachment"
                                name="attachment"
                                class="form-control @error('attachment') is-invalid @enderror"
                                accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.zip"
                            >
                            <div class="form-text">Formatos permitidos: PDF, DOC, DOCX, TXT, JPG, PNG, ZIP.</div>
                            @error('attachment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-brand">
                                <i class="bi bi-send"></i> Guardar bitácora
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 mb-0">Resumen de práctica</h2>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Bitácoras registradas</span>
                            <span class="badge text-bg-dark rounded-pill">{{ $student->logbooks_count }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Consultas enviadas</span>
                            <span class="badge text-bg-secondary rounded-pill">{{ $student->inquiries_count }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Empresa</span>
                            <span class="fw-semibold text-end">{{ $student->company?->description ?? 'No asignada' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('student.logbooks.index') }}" class="btn btn-outline-dark">
                        <i class="bi bi-journal-text"></i> Ver mis bitácoras y respuestas
                    </a>
                    <a href="{{ route('student.inquiries.index') }}" class="btn btn-outline-dark">
                        <i class="bi bi-chat-left-text"></i> Consultas al tutor
                    </a>
                    <a href="{{ route('student.practice.index') }}" class="btn btn-success">
                        <i class="bi bi-file-earmark-check"></i> Mi práctica y solicitud
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
