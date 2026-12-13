@extends('layouts.app')
@section('title', 'Configuración')
@section('nav') @include('admin.partials.nav') @endsection
@section('content')
<h1 class="h3 mb-3">Configuración académica</h1>
<div class="row g-4">
    <div class="col-lg-8">
        @foreach ($careers as $career)
            <div class="card mb-3"><div class="card-body">
                <h2 class="h5">{{ $career->name }} <small class="text-muted">{{ $career->code }} · Jefe: {{ $career->careerHead?->user->fullName() ?? 'sin asignar' }}</small></h2>
                @foreach ($career->practiceTypes as $type)
                    <form method="POST" action="{{ route('admin.types.update', $type) }}" class="row g-2 mb-2">
                        @csrf @method('PUT')
                        <div class="col-6"><input name="name" class="form-control" value="{{ $type->name }}" required></div>
                        <div class="col-2"><input type="number" name="required_hours" class="form-control" value="{{ $type->required_hours }}" required></div>
                        <div class="col-2"><select name="active" class="form-select"><option value="1" @selected($type->active)>Activo</option><option value="0" @selected(! $type->active)>Inactivo</option></select></div>
                        <div class="col-2"><button class="btn btn-outline-dark w-100">Guardar</button></div>
                    </form>
                @endforeach
                <form method="POST" action="{{ route('admin.types.store', $career) }}" class="row g-2">
                    @csrf
                    <div class="col-6"><input name="name" class="form-control" placeholder="Nuevo tipo de práctica" required></div>
                    <div class="col-2"><input type="number" name="required_hours" class="form-control" placeholder="Horas" required></div>
                    <div class="col-4"><button class="btn btn-brand">Agregar</button></div>
                </form>
            </div></div>
        @endforeach
    </div>
    <div class="col-lg-4">
        <div class="card mb-3"><div class="card-body">
            <h2 class="h5">Plazos</h2>
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf @method('PUT')
                @foreach ($definitions as $key => $definition)
                    <label class="form-label">{{ $definition['label'] }}</label>
                    <input type="number" name="{{ $key }}" class="form-control mb-2" value="{{ \App\Models\Setting::number($key) }}" required>
                @endforeach
                <button class="btn btn-brand">Guardar plazos</button>
            </form>
        </div></div>
        <div class="card"><div class="card-body">
            <h2 class="h5">Nueva carrera</h2>
            <form method="POST" action="{{ route('admin.careers.store') }}">
                @csrf
                <input name="code" class="form-control mb-2" placeholder="Código" required>
                <input name="name" class="form-control mb-2" placeholder="Nombre" required>
                <button class="btn btn-brand">Crear</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
