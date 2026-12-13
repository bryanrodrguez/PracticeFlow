@extends('layouts.app')
@section('title', 'Mi práctica')
@section('nav') @include('student.partials.nav') @endsection
@section('content')
<h1 class="h3 mb-3">Mi práctica</h1>

@foreach ($practices as $practice)
    <div class="card mb-2"><div class="card-body d-flex justify-content-between align-items-center">
        <div>{{ $practice->type?->name ?? 'Práctica' }} · {{ $practice->company?->description }} @include('practices._badge')</div>
        <a class="btn btn-sm btn-brand" href="{{ route('practices.show', $practice) }}">Abrir</a>
    </div></div>
@endforeach

@if ($canRequest)
    <div class="card mt-3"><div class="card-body">
        <h2 class="h5">Nueva solicitud de práctica</h2>
        @if ($types->isEmpty())
            <p class="text-muted mb-0">Tu carrera aún no tiene tipos de práctica configurados.</p>
        @else
            <form method="POST" action="{{ route('student.practice.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6"><label class="form-label">Tipo de práctica</label>
                    <select name="practice_type_id" class="form-select" required>
                        @foreach ($types as $type)<option value="{{ $type->id }}" @selected(old('practice_type_id') == $type->id)>{{ $type->name }} ({{ $type->required_hours }} h)</option>@endforeach
                    </select></div>
                <div class="col-md-6"><label class="form-label">Empresa registrada</label>
                    <select name="company_id" class="form-select">
                        <option value="">No está en la lista (completa abajo)</option>
                        @foreach ($companies as $company)<option value="{{ $company->id }}" @selected(old('company_id') == $company->id)>{{ $company->description }}</option>@endforeach
                    </select></div>
                <details class="col-12" @if (old('new_company.rut')) open @endif>
                    <summary>Registrar una empresa nueva</summary>
                    <div class="row g-2 mt-1">
                        @foreach (['rut' => 'RUT', 'description' => 'Nombre', 'email' => 'Correo', 'boss_name' => 'Nombre del jefe', 'boss_phone' => 'Teléfono'] as $field => $label)
                            <div class="col-md-4"><input name="new_company[{{ $field }}]" class="form-control" placeholder="{{ $label }}" value="{{ old("new_company.$field") }}"></div>
                        @endforeach
                    </div>
                </details>
                <div class="col-md-3"><label class="form-label">Inicio</label><input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required></div>
                <div class="col-md-3"><label class="form-label">Término</label><input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required></div>
                <div class="col-md-3"><label class="form-label">Supervisor en la empresa</label><input name="supervisor_name" class="form-control" value="{{ old('supervisor_name') }}" required></div>
                <div class="col-md-3"><label class="form-label">Correo del supervisor</label><input type="email" name="supervisor_email" class="form-control" value="{{ old('supervisor_email') }}" required></div>
                <div class="col-12"><label class="form-label">Funciones que realizarás</label><textarea name="functions" class="form-control" required>{{ old('functions') }}</textarea></div>
                <div class="col-12"><button class="btn btn-brand">Enviar solicitud</button></div>
            </form>
        @endif
    </div></div>
@endif
@endsection
