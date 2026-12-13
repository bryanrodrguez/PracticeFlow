<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PracticeFlow</title>
</head>
<body style="font-family: sans-serif; color: #1f2937; line-height: 1.5;">
@if ($escalatedToCareerHead)
    <p>Hola,</p>
    <p>
        El docente <strong>{{ $supervisor->user->fullName() }}</strong>
        ({{ $supervisor->user->email }}) mantiene
        <strong>{{ $pendingCount }}</strong> {{ $pendingCount === 1 ? 'bitácora pendiente' : 'bitácoras pendientes' }}
        de evaluación hace más de 14 días.
    </p>
    <p>Por favor revise la situación en <strong>PracticeFlow</strong>.</p>
@else
    <p>Hola {{ $supervisor->user->fullName() }},</p>
    <p>
        Tienes <strong>{{ $pendingCount }}</strong> {{ $pendingCount === 1 ? 'bitácora pendiente' : 'bitácoras pendientes' }}
        de evaluación desde hace más de 7 días.
    </p>
    <p>Ingresa a <strong>PracticeFlow</strong> para evaluarlas.</p>
@endif
</body>
</html>
