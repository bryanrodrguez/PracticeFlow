@extends('layouts.app')
@section('title', 'Panel de gestión')
@section('nav') @include('admin.partials.nav') @endsection
@section('content')
<h1 class="h3 mb-3">Panel de gestión</h1>
<div class="row g-3 mb-3">
    @foreach (\App\Enums\PracticeStatus::cases() as $status)
        <div class="col-6 col-md-3"><div class="card card-body h-100"><div class="h3 mb-0 text-{{ $status->color() }}">{{ $counts[$status->value] }}</div>{{ $status->label() }}</div></div>
    @endforeach
    <div class="col-6 col-md-3"><div class="card card-body h-100"><div class="h3 mb-0 text-danger">{{ $overdue }}</div>Con plazo vencido</div></div>
</div>
@if ($careersWithoutHead->isNotEmpty())<div class="alert alert-warning">Carreras sin jefe: {{ $careersWithoutHead->join(', ') }}</div>@endif
@if ($careersWithoutType->isNotEmpty())<div class="alert alert-warning">Carreras sin tipos de práctica: {{ $careersWithoutType->join(', ') }}</div>@endif
<p class="text-muted">Alumnos sin ninguna práctica: {{ $studentsWithoutPractice }}</p>
<div class="card">@include('practices._table')</div>
@endsection
