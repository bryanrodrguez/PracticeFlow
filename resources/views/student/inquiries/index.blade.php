@extends('layouts.app')

@section('title', 'Consultas al tutor')

@section('nav')
    @include('student.partials.nav')
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-1">Consultas al tutor</h1>
            @if ($student->supervisor?->user)
                <p class="text-muted mb-0">Docente tutor: <strong>{{ $student->supervisor->user->fullName() }}</strong></p>
            @endif
        </div>
        <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Volver al inicio
        </a>
    </div>

    @if ($student->supervisor_id === null)
        <div class="alert alert-warning mb-4" role="alert">
            <h2 class="h5 alert-heading"><i class="bi bi-exclamation-triangle-fill me-1"></i> No tienes un tutor asignado</h2>
            <p class="mb-0">
                Por favor, ponte en contacto con tu tutor solicitando que te agregue a su lista para poder enviarle consultas.
            </p>
        </div>
    @else
        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h2 class="h5 mb-0"><i class="bi bi-chat-dots text-danger me-1"></i> Nueva consulta</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('student.inquiries.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Escribe tu consulta</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            maxlength="1000"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Escribe aquí tu consulta para tu tutor..."
                            required
                        >{{ old('description') }}</textarea>
                        <div class="form-text d-flex justify-content-between">
                            <span>Tu tutor podrá responderla desde su panel.</span>
                            <span id="inquiry-counter">{{ mb_strlen((string) old('description', '')) }}/1000</span>
                        </div>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-brand">
                            <i class="bi bi-send"></i> Enviar consulta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header bg-white py-3">
            <h2 class="h5 mb-0">Mis consultas enviadas</h2>
        </div>
        <div class="card-body p-0">
            @if ($inquiries->isEmpty())
                <div class="p-5 text-center text-muted">
                    <i class="bi bi-chat-square-text fs-1 d-block mb-2"></i>
                    Aún no has enviado consultas.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Consulta</th>
                                <th>Respuesta del tutor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($inquiries as $inquiry)
                                <tr>
                                    <td class="text-nowrap small text-muted">{{ $inquiry->created_at?->format('d/m/Y') }}</td>
                                    <td>{{ $inquiry->description }}</td>
                                    <td>
                                        @if ($inquiry->reply !== null)
                                            <span class="badge text-bg-success mb-1"><i class="bi bi-check-circle"></i> Respondida</span>
                                            <div class="small">{{ $inquiry->reply->description }}</div>
                                            @if ($inquiry->reply->created_at)
                                                <div class="text-muted" style="font-size: .75rem;">{{ $inquiry->reply->created_at->format('d/m/Y') }}</div>
                                            @endif
                                        @else
                                            <span class="badge text-bg-secondary"><i class="bi bi-clock"></i> Sin respuesta</span>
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

@push('scripts')
<script>
    const inquiryField = document.getElementById('description');
    const inquiryCounter = document.getElementById('inquiry-counter');
    if (inquiryField && inquiryCounter) {
        inquiryField.addEventListener('input', () => {
            inquiryCounter.textContent = `${inquiryField.value.length}/1000`;
        });
    }
</script>
@endpush
