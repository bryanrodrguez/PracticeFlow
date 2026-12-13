<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Alumno</th><th>Práctica</th><th>Empresa</th><th>Estado</th><th>Vence</th><th></th></tr></thead>
        <tbody>
            @forelse ($practices as $practice)
                <tr>
                    <td>{{ $practice->student->user->fullName() }}</td>
                    <td>{{ $practice->type?->name ?? '—' }}</td>
                    <td>{{ $practice->company?->description ?? '—' }}</td>
                    <td>@include('practices._badge')</td>
                    <td>{{ $practice->dueDate()?->format('d-m-Y') ?? '—' }}</td>
                    <td class="text-end"><a href="{{ route('practices.show', $practice) }}" class="btn btn-sm btn-brand">Abrir</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No hay prácticas en esta lista.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
