<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        h1 { font-size: 16px; }
        h2 { font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #F59E0B; color: white; padding: 8px; text-align: left; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; font-size: 10px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>UNIVERSIDAD PÚBLICA DE EL ALTO</h1>
        <h2>Biblioteca - Ingeniería de Sistemas</h2>
        <p>Reporte de Revisiones del Estudiante</p>
        <p>Estudiante: {{ $estudiante->name }}</p>
        <p>Trabajo: {{ $trabajo ? $trabajo->titulo : 'Sin trabajo registrado' }}</p>
        <p>Fecha: {{ date('d/m/Y') }}</p>
    </div>

    @if($trabajo)
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Fecha</th>
                <th>Tutor</th>
                <th>Resultado</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($revisiones as $index => $revision)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $revision->fecha_revision }}</td>
                <td>{{ $revision->tutor->name ?? 'N/A' }}</td>
                <td>{{ $revision->resultado }}</td>
                <td>{{ $revision->observacion ?? 'Sin observaciones' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center">Sin revisiones</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @endif

    <div class="footer">
        <p>Total revisiones: {{ $revisiones->count() }}</p>
        <p>Sistema Biblioteca UPEA - {{ date('Y') }}</p>
    </div>
</body>
</html>