@extends('layouts.app')
@section('title', 'Evaluación de práctica')
@section('content')
<h1 class="h3">Evaluación de práctica profesional</h1>
<p>Alumno: <strong>{{ $practice->student->user->fullName() }}</strong> · {{ $practice->company?->description }} · {{ $practice->start_date?->format('d-m-Y') }} al {{ $practice->end_date?->format('d-m-Y') }}</p>
@if ($practice->companyEvaluation)
    <div class="alert alert-info">La evaluación de este alumno ya fue enviada.</div>
@else
    <form method="POST" action="{{ route('company-evaluation.store', $practice->evaluation_token) }}" class="card card-body">
        @csrf
        <div class="row">
            @foreach ($items as $key => $label)
                <div class="col-md-6 mb-2">
                    <label class="form-label">{{ $label }}</label>
                    <select name="ratings[{{ $key }}]" class="form-select" required>
                        <option value="">Selecciona…</option>
                        @foreach ($ratings as $value => $rating)
                            <option value="{{ $value }}" @selected(old("ratings.$key") === $value)>{{ $rating }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
        </div>
        <label class="form-label">Funciones realizadas</label>
        <textarea name="functions" class="form-control mb-2" required>{{ old('functions') }}</textarea>
        <label class="form-label">Observaciones</label>
        <textarea name="observations" class="form-control mb-3">{{ old('observations') }}</textarea>
        <button class="btn btn-brand">Enviar evaluación</button>
    </form>
@endif
@endsection
