<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carta de presentación</title>
    <style>body{font-family:Arial,sans-serif;max-width:700px;margin:40px auto;line-height:1.6}@media print{button{display:none}}</style>
</head>
<body>
    <button onclick="window.print()">Imprimir o guardar como PDF</button>
    <p style="text-align:right">Santiago, {{ $practice->decided_at?->format('d-m-Y') }}</p>
    <h2>Dirección de Prácticas Profesionales · Facultad de Ingeniería</h2>
    <p>Señores <strong>{{ $practice->company?->description }}</strong><br>Atención: {{ $practice->supervisor_name }}</p>
    <p>Certifico que {{ $practice->student->user->fullName() }}, RUT {{ $practice->student->user->rut }}, estudiante de {{ $practice->student->career?->name }}, está autorizado(a) para realizar su {{ $practice->type?->name }} de {{ $practice->required_hours }} horas entre el {{ $practice->start_date?->format('d-m-Y') }} y el {{ $practice->end_date?->format('d-m-Y') }}.</p>
    <p>Al finalizar, agradeceremos completar la evaluación de desempeño en el enlace enviado a su correo.</p>
    <p style="margin-top:80px">_______________________________<br>{{ $practice->student->career?->careerHead?->user->fullName() }}<br>Director de Carrera</p>
</body>
</html>
