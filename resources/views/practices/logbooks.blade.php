<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bitácora de actividades</title>
    <style>body{font-family:Arial,sans-serif;max-width:700px;margin:40px auto}article{border-bottom:1px solid #ccc;padding:8px 0}p{white-space:pre-line}@media print{button{display:none}}</style>
</head>
<body>
    <button onclick="window.print()">Imprimir o guardar como PDF</button>
    <h2>Bitácora de actividades</h2>
    <div>{{ $practice->student->user->fullName() }} · {{ $practice->company?->description }}</div>
    @forelse ($practice->logbooks as $logbook)
        <article>
            <h4>{{ $logbook->logbook_date->format('d-m-Y') }}</h4>
            <p>{{ $logbook->description }}</p>
            @if ($logbook->response) <p><em>Tutor: {{ $logbook->response }}</em></p> @endif
        </article>
    @empty
        <p>No hay bitácoras registradas.</p>
    @endforelse
</body>
</html>
