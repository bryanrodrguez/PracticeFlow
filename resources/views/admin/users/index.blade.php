@extends('layouts.app')

@section('title', 'Gestión de usuarios')

@section('nav')
    @include('admin.partials.nav')
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Gestión de usuarios</h1>
            <p class="text-muted mb-0">Administra las cuentas de administradores, alumnos, tutores y jefes de carrera.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.companies.create') }}" class="btn btn-outline-secondary">
                <i class="bi bi-building-add"></i> Nuevo centro
            </a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-brand">
                <i class="bi bi-person-plus"></i> Nuevo usuario
            </a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="q" class="form-label">Buscar</label>
                    <input
                        type="text"
                        id="q"
                        name="q"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="Nombre, apellidos, RUT o correo..."
                    >
                </div>
                <div class="col-md-4">
                    <label for="role" class="form-label">Rol</label>
                    <select id="role" name="role" class="form-select">
                        <option value="">Todos los roles</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}" @selected($selectedRole === $role->value)>
                                {{ $role->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-search"></i> Filtrar
                    </button>
                    @if ($search !== '' || $selectedRole !== '')
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary" title="Limpiar filtros">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre completo</th>
                        <th>RUT</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Detalle</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="fw-medium">{{ $user->fullName() }}</td>
                            <td>{{ $user->rut ?? '—' }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @php
                                    $badgeClass = match ($user->role) {
                                        \App\Enums\Role::Admin => 'text-bg-danger',
                                        \App\Enums\Role::Student => 'text-bg-primary',
                                        \App\Enums\Role::Supervisor => 'text-bg-success',
                                        \App\Enums\Role::CareerHead => 'text-bg-warning',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $user->role->label() }}</span>
                            </td>
                            <td class="small text-muted">
                                @if ($user->role === \App\Enums\Role::Student && $user->student)
                                    <div>{{ $user->student->career?->name ?? 'Sin carrera' }}</div>
                                    <div>{{ $user->student->company?->description ?? 'Sin centro' }}</div>
                                @elseif ($user->role === \App\Enums\Role::CareerHead && $user->careerHead)
                                    <div>{{ $user->careerHead->campus }} · {{ $user->careerHead->faculty }}</div>
                                    <div>{{ $user->careerHead->careers->pluck('name')->join(', ') ?: 'Sin carrera asignada' }}</div>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                                @if (! auth()->user()->is($user))
                                    <form
                                        method="POST"
                                        action="{{ route('admin.users.destroy', $user) }}"
                                        class="d-inline"
                                        onsubmit="return confirm('¿Seguro que deseas eliminar al usuario {{ e($user->fullName()) }}? Esta acción no se puede deshacer.');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Eliminar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No se encontraron usuarios con los criterios indicados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-footer bg-white">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
