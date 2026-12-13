@extends('layouts.app')
@section('title', 'Práctica')
@section('nav') @include('practices._nav') @endsection

@section('content')
@php($status = $practice->status)
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">{{ $practice->type?->name ?? 'Práctica' }} · {{ $practice->student->user->fullName() }}</h1>
        <div>@include('practices._badge') @if ($practice->dueDate()) <span class="text-muted small ms-2">Vence: {{ $practice->dueDate()->format('d-m-Y') }}</span> @endif</div>
    </div>
    <div class="d-flex gap-2">
        @unless (in_array($status, [\App\Enums\PracticeStatus::Requested, \App\Enums\PracticeStatus::Rejected], true))
            <a class="btn btn-outline-secondary btn-sm" href="{{ route('practices.letter', $practice) }}" target="_blank">Carta de presentación</a>
        @endunless
        <a class="btn btn-outline-secondary btn-sm" href="{{ route('practices.logbooks', $practice) }}" target="_blank">Bitácoras ({{ $practice->logbooks_count }})</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card mb-3"><div class="card-body">
            <h2 class="h5">Datos</h2>
            <dl class="row mb-0">
                <dt class="col-sm-4">Carrera</dt><dd class="col-sm-8">{{ $practice->student->career?->name ?? '—' }}</dd>
                <dt class="col-sm-4">Empresa</dt><dd class="col-sm-8">{{ $practice->company?->description ?? '—' }}</dd>
                <dt class="col-sm-4">Supervisor en empresa</dt><dd class="col-sm-8">{{ $practice->supervisor_name ?? '—' }} {{ $practice->supervisor_email }}</dd>
                <dt class="col-sm-4">Tutor</dt><dd class="col-sm-8">{{ $practice->student->supervisor?->user->fullName() ?? '—' }}</dd>
                <dt class="col-sm-4">Periodo</dt><dd class="col-sm-8">{{ $practice->start_date?->format('d-m-Y') ?? '—' }} al {{ $practice->end_date?->format('d-m-Y') ?? '—' }}</dd>
                <dt class="col-sm-4">Horas exigidas</dt><dd class="col-sm-8">{{ $practice->required_hours ?? '—' }}</dd>
                <dt class="col-sm-4">Funciones</dt><dd class="col-sm-8">{{ $practice->functions ?? '—' }}</dd>
                @if ($practice->decision_notes)<dt class="col-sm-4">Resolución</dt><dd class="col-sm-8">{{ $practice->decision_notes }}</dd>@endif
            </dl>
        </div></div>

        <div class="card mb-3"><div class="card-body">
            <h2 class="h5">Evaluación de la empresa</h2>
            @if ($practice->companyEvaluation)
                @if ($practice->companyEvaluation->isDeficient())
                    <div class="alert alert-danger">Más del 50% de los ítems son deficientes: es causal de reprobación.</div>
                @endif
                @if (auth()->user()->role !== \App\Enums\Role::Student)
                    <ul class="row small">
                        @foreach ($items as $key => $label)
                            <li class="col-md-6">{{ $label }}: <strong>{{ \App\Models\CompanyEvaluation::RATINGS[$practice->companyEvaluation->ratings[$key] ?? ''] ?? '—' }}</strong></li>
                        @endforeach
                    </ul>
                    <p class="mb-0">{{ $practice->companyEvaluation->observations }}</p>
                @else
                    <p class="mb-0 text-success">Recibida.</p>
                @endif
            @elseif ($practice->evaluation_token)
                <p class="mb-1 text-muted">Pendiente. Enlace para la empresa (enviado a su correo):</p>
                @if ($canManage || auth()->user()->role === \App\Enums\Role::Admin)
                    <a href="{{ route('company-evaluation.show', $practice->evaluation_token) }}" target="_blank">{{ route('company-evaluation.show', $practice->evaluation_token) }}</a>
                @endif
            @else
                <p class="mb-0 text-muted">Se habilita al aprobar la solicitud.</p>
            @endif
        </div></div>

        <div class="card"><div class="card-body">
            <h2 class="h5">Informes</h2>
            @forelse ($practice->reports as $report)
                <div class="border-bottom py-2">
                    <strong>Versión {{ $report->version }}</strong> · entregada {{ $report->delivered_on->format('d-m-Y') }}
                    @if ($report->isLate()) <span class="badge text-bg-danger">Fuera de plazo</span> @endif
                    · {{ $report->resultLabel() }}
                    @if ($report->file_path) · <a href="{{ route('reports.download', $report) }}">Descargar</a> @endif
                    @if ($report->notes) <div class="text-muted">{{ $report->notes }}</div> @endif
                </div>
            @empty
                <p class="mb-0 text-muted">Sin entregas.</p>
            @endforelse
        </div></div>
    </div>

    <div class="col-lg-5">
        @if ($canManage && $status === \App\Enums\PracticeStatus::Requested)
            <div class="card mb-3 border border-primary"><div class="card-body">
                <h2 class="h5">Resolver solicitud</h2>
                <form method="POST" action="{{ route('career-head.practices.decide', $practice) }}">
                    @csrf
                    <label class="form-label">Tutor (obligatorio para aprobar)</label>
                    <select name="supervisor_id" class="form-select mb-2">
                        <option value="">Selecciona…</option>
                        @foreach ($supervisors as $supervisor)
                            <option value="{{ $supervisor->id }}" @selected(old('supervisor_id', $practice->student->supervisor_id) == $supervisor->id)>{{ $supervisor->user->fullName() }}</option>
                        @endforeach
                    </select>
                    <label class="form-label">Comentario (obligatorio para rechazar)</label>
                    <textarea name="decision_notes" class="form-control mb-2" rows="3">{{ old('decision_notes') }}</textarea>
                    <button name="decision" value="approve" class="btn btn-success">Aprobar</button>
                    <button name="decision" value="reject" class="btn btn-outline-danger">Rechazar</button>
                </form>
            </div></div>
        @endif

        @if ($canManage && $status === \App\Enums\PracticeStatus::UnderReview)
            <div class="card mb-3 border border-primary"><div class="card-body">
                <h2 class="h5">Evaluar informe</h2>
                <form method="POST" action="{{ route('career-head.practices.evaluate', $practice) }}">
                    @csrf
                    <select name="result" class="form-select mb-2" required>
                        @foreach (['A' => 'Aprobado', 'P' => 'Pendiente de correcciones', 'R' => 'Reprobado'] as $value => $label)
                            @if (in_array($value, $allowedResults, true)) <option value="{{ $value }}">{{ $label }}</option> @endif
                        @endforeach
                    </select>
                    <textarea name="notes" class="form-control mb-2" rows="4" placeholder="Observaciones (obligatorias si no apruebas)">{{ old('notes') }}</textarea>
                    <button class="btn btn-brand">Guardar evaluación</button>
                </form>
            </div></div>
        @endif

        @if (auth()->user()->role === \App\Enums\Role::Student && in_array($status, [\App\Enums\PracticeStatus::Approved, \App\Enums\PracticeStatus::Correction], true))
            <div class="card mb-3 border border-primary"><div class="card-body">
                <h2 class="h5">{{ $status === \App\Enums\PracticeStatus::Correction ? 'Entregar informe corregido' : 'Entregar informe final' }}</h2>
                <form method="POST" action="{{ route('student.practice.report', $practice) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="report" accept=".pdf" class="form-control mb-2" required>
                    <button class="btn btn-brand">Entregar</button>
                </form>
            </div></div>
        @endif

        @if ($canRecommend || $canManage)
            <div class="card mb-3"><div class="card-body">
                <h2 class="h5">Recomendación del tutor</h2>
                @if ($canRecommend)
                    <form method="POST" action="{{ route('practices.recommend', $practice) }}">
                        @csrf
                        <textarea name="tutor_recommendation" class="form-control mb-2" rows="3" required>{{ old('tutor_recommendation', $practice->tutor_recommendation) }}</textarea>
                        <button class="btn btn-sm btn-brand">Guardar</button>
                    </form>
                @else
                    <p class="mb-0">{{ $practice->tutor_recommendation ?? 'Sin recomendación todavía.' }}</p>
                @endif
            </div></div>
        @endif

        <div class="card"><div class="card-body">
            <h2 class="h5">Historial</h2>
            <ul class="list-unstyled small mb-0">
                @foreach ($practice->events as $event)
                    <li class="mb-1"><span class="text-muted">{{ $event->created_at->format('d-m-Y H:i') }}</span> · {{ $event->description }} @if ($event->user) ({{ $event->user->fullName() }}) @endif</li>
                @endforeach
            </ul>
        </div></div>
    </div>
</div>
@endsection
