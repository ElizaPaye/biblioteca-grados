<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 16px;
            color: #1a1a1a;
        }
        .header p {
            color: #666;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #F59E0B;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        td {
            padding: 6px 8px;
            border-bottom: 1px solid #ddd;
            font-size: 10px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>UNIVERSIDAD PÚBLICA DE EL ALTO</h1>
        <h2>Biblioteca - Ingeniería de Sistemas</h2>
        <p>Reporte de Trabajos de Grado</p>
        <p>Fecha: {{ date('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Tutor</th>
                <th>Modalidad</th>
                <th>Año</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($trabajos as $index => $trabajo)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $trabajo->titulo }}</td>
                <td>{{ $trabajo->autor }}</td>
                <td>{{ $trabajo->tutor }}</td>
                <td>{{ $trabajo->modalidad }}</td>
                <td>{{ $trabajo->anio }}</td>
                <td>{{ $trabajo->estado }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Total de trabajos: {{ count($trabajos) }}</p>
        <p>Sistema de Biblioteca UPEA - {{ date('Y') }}</p>
    </div>
</body>
</html>