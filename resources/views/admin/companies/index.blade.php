@extends('layouts.app')

@section('title', 'Centros de práctica')

@section('nav')
    @include('admin.partials.nav')
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Centros de práctica</h1>
            <p class="text-muted mb-0">Administra las empresas e instituciones donde los alumnos realizan su práctica.</p>
        </div>
        <a href="{{ route('admin.companies.create') }}" class="btn btn-brand">
            <i class="bi bi-building-add"></i> Nuevo centro de práctica
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.companies.index') }}" class="row g-3 align-items-end">
                <div class="col-md-10">
                    <label for="q" class="form-label">Buscar</label>
                    <input
                        type="text"
                        id="q"
                        name="q"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="Nombre, RUT, correo o jefe directo..."
                    >
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary" title="Limpiar búsqueda">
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
                        <th>Empresa / Descripción</th>
                        <th>RUT</th>
                        <th>Correo</th>
                        <th>Jefe directo</th>
                        <th>Teléfono</th>
                        <th>Alumnos</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($companies as $company)
                        <tr>
                            <td class="fw-medium">{{ $company->description }}</td>
                            <td>{{ $company->rut }}</td>
                            <td>{{ $company->email }}</td>
                            <td>{{ $company->boss_name }}</td>
                            <td>{{ $company->boss_phone }}</td>
                            <td>
                                <span class="badge text-bg-secondary">{{ $company->students_count }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.companies.edit', $company) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                                <form
                                    method="POST"
                                    action="{{ route('admin.companies.destroy', $company) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('¿Seguro que deseas eliminar el centro {{ e($company->description) }}?');"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No se encontraron centros de práctica.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($companies->hasPages())
            <div class="card-footer bg-white">
                {{ $companies->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
