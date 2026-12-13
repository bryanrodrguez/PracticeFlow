@extends('layouts.app')
@section('title', 'Importar alumnos')
@section('nav') @include('admin.partials.nav') @endsection
@section('content')
<h1 class="h3 mb-3">Carga masiva de alumnos</h1>
<div class="card card-body mb-3">
    <p>CSV (coma o punto y coma) con este encabezado:</p>
    <pre>{{ implode(',', $columns) }}</pre>
    <form method="POST" action="{{ route('admin.import.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" accept=".csv,.txt" class="form-control mb-2" required>
        <button class="btn btn-brand">Importar</button>
    </form>
</div>
@if (session('credentials'))
    <div class="alert alert-warning">Copia estas claves temporales ahora: no se volverán a mostrar.</div>
    <table class="table bg-white"><thead><tr><th>Correo</th><th>Clave temporal</th></tr></thead><tbody>
        @foreach (session('credentials') as $row)<tr><td>{{ $row['email'] }}</td><td><code>{{ $row['password'] }}</code></td></tr>@endforeach
    </tbody></table>
@endif
@endsection
