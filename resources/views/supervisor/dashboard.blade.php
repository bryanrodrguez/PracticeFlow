@extends('layouts.app')

@section('title', 'Panel del Tutor')

@section('nav')
    @include('supervisor._nav')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Bienvenid@, {{ auth()->user()->fullName() }}</h1>
            <p class="text-muted mb-0">Panel de supervisión de prácticas profesionales</p>
        </div>
        <a href="{{ route('supervisor.students.available') }}" class="btn btn-brand">
            <i class="bi bi-person-plus"></i> Agregar alumno
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="text-muted small fw-medium">Mis alumnos</div>
                    <div class="display-6 fw-semibold mt-auto pt-2">{{ $studentsCount }}</div>
                    <a href="{{ route('supervisor.students.index') }}" class="stretched-link small text-decoration-none mt-1">Ver listado</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="text-muted small fw-medium">Consultas pendientes</div>
                    <div class="display-6 fw-semibold mt-auto pt-2">{{ $pendingInquiriesCount }}</div>
                    <a href="{{ route('supervisor.inquiries.index') }}" class="stretched-link small text-decoration-none mt-1">Responder consultas</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="text-muted small fw-medium">Bitácoras por responder</div>
                    <div class="display-6 fw-semibold mt-auto pt-2">{{ $pendingLogbooksCount }}</div>
                    <a href="{{ route('supervisor.students.index') }}" class="stretched-link small text-decoration-none mt-1">Revisar alumnos</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="text-muted small fw-medium">Informes por evaluar</div>
                    <div class="display-6 fw-semibold mt-auto pt-2">{{ $pendingReportsCount }}</div>
                    <a href="{{ route('supervisor.students.index') }}" class="stretched-link small text-decoration-none mt-1">Evaluar informes</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="h5 mb-3">Accesos rápidos</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('supervisor.students.index') }}" class="btn btn-outline-dark">
                    <i class="bi bi-people"></i> Mis Alumnos
                </a>
                <a href="{{ route('supervisor.students.available') }}" class="btn btn-outline-dark">
                    <i class="bi bi-person-plus"></i> Agregar Alumnos
                </a>
                <a href="{{ route('supervisor.inquiries.index') }}" class="btn btn-outline-dark">
                    <i class="bi bi-chat-dots"></i> Mis Consultas
                </a>
            </div>
        </div>
    </div>
@endsection
