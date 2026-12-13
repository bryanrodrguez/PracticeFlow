@extends('layouts.app')

@section('title', 'Responder Consulta')

@section('nav')
    @include('supervisor._nav')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Responder Consulta</h1>
            <p class="text-muted mb-0">
                Alumno: {{ $inquiry->student->user->fullName() }} ({{ $inquiry->student->user->rut ?? 'Sin RUT' }})
            </p>
        </div>
        <a href="{{ route('supervisor.inquiries.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver a consultas
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Duda del alumno</h2>
                    <p class="mb-2">{{ $inquiry->description }}</p>
                    <div class="text-muted small">
                        Estado:
                        @if ($inquiry->reply)
                            <span class="badge text-bg-success">Respondida</span>
                        @else
                            <span class="badge text-bg-warning">Pendiente</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Tu respuesta</h2>
                    <form method="POST" action="{{ route('supervisor.inquiries.reply', $inquiry) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="description" class="form-label">Respuesta</label>
                            <textarea
                                name="description"
                                id="description"
                                rows="6"
                                maxlength="2000"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Escribe aquí tu respuesta..."
                                required
                            >{{ old('description', $inquiry->reply?->description) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-brand">
                            <i class="bi bi-send"></i> Enviar respuesta
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
