<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kardex - {{ $alumno->nombre_completo }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #1e40af;
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 10px;
        }

        .info-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .info-title {
            font-size: 14px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 10px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 5px;
        }

        .info-grid {
            display: table;
            width: 100%;
        }

        .info-row {
            display: table-row;
        }

        .info-label {
            display: table-cell;
            font-weight: bold;
            color: #475569;
            padding: 5px 10px 5px 0;
            width: 30%;
        }

        .info-value {
            display: table-cell;
            color: #1e293b;
            padding: 5px 0;
        }

        .stats-container {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            border-collapse: separate;
            border-spacing: 10px 0;
        }

        .stat-box {
            display: table-cell;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            width: 25%;
        }

        .stat-box.success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .stat-box.danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        .stat-box.info {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        }

        .stat-value {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 10px;
            opacity: 0.9;
        }

        .ciclo-info {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .ciclo-info h3 {
            color: #1e40af;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .ciclo-info p {
            color: #64748b;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background: white;
        }

        thead {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
        }

        th {
            padding: 10px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
        }

        th.center {
            text-align: center;
        }

        tbody tr {
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        tbody tr:hover {
            background-color: #f1f5f9;
        }

        td {
            padding: 10px;
            font-size: 10px;
        }

        td.center {
            text-align: center;
        }

        .clave-badge {
            background: #dbeafe;
            color: #1e40af;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 9px;
        }

        .calificacion-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 11px;
            min-width: 45px;
            text-align: center;
        }

        .excelente {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .buena {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
        }

        .aprobada {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde047;
        }

        .reprobada {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .sin-calificacion {
            background: #f1f5f9;
            color: #64748b;
            border: 1px solid #cbd5e1;
        }

        .estado-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .estado-badge.aprobado {
            background: #dcfce7;
            color: #166534;
        }

        .estado-badge.reprobado {
            background: #fee2e2;
            color: #991b1b;
        }

        .estado-badge.sin-calif {
            background: #f1f5f9;
            color: #64748b;
        }

        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #e2e8f0;
            text-align: center;
            font-size: 9px;
            color: #64748b;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>KARDEX ACADÉMICO</h1>
        <p>Sistema de Gestión Escolar</p>
    </div>

    <!-- Información del Alumno -->
    <div class="info-section">
        <div class="info-title">DATOS DEL ALUMNO</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Nombre:</div>
                <div class="info-value">{{ $alumno->nombre_completo }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Matrícula:</div>
                <div class="info-value">{{ $alumno->matricula }}</div>
            </div>
            @if($alumno->curp)
            <div class="info-row">
                <div class="info-label">CURP:</div>
                <div class="info-value">{{ $alumno->curp }}</div>
            </div>
            @endif
            <div class="info-row">
                <div class="info-label">Carrera:</div>
                <div class="info-value">{{ $alumno->carrera ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Campus:</div>
                <div class="info-value">{{ $alumno->campus ?? 'N/A' }}</div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-value">{{ $promedio ?? 'N/A' }}</div>
            <div class="stat-label">Promedio del Ciclo</div>
        </div>
        <div class="stat-box success">
            <div class="stat-value">{{ $aprobadas }}</div>
            <div class="stat-label">Materias Aprobadas</div>
        </div>
        <div class="stat-box danger">
            <div class="stat-value">{{ $reprobadas }}</div>
            <div class="stat-label">Materias Reprobadas</div>
        </div>
        <div class="stat-box info">
            <div class="stat-value">{{ $total }}</div>
            <div class="stat-label">Total de Materias</div>
        </div>
    </div>

    <!-- Información del Ciclo -->
    <div class="ciclo-info">
        <h3>{{ $alumno->ciclo_escolar }}</h3>
        <p>
            Del {{ \Carbon\Carbon::parse($alumno->fecha_inicio)->format('d/m/Y') }} 
            al {{ \Carbon\Carbon::parse($alumno->fecha_fin)->format('d/m/Y') }}
        </p>
    </div>

    <!-- Tabla de Materias -->
    <table>
        <thead>
            <tr>
                <th>Clave</th>
                <th>Materia</th>
                <th class="center">Evaluaciones</th>
                <th class="center">Calificación Final</th>
                <th class="center">Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($materias as $materia)
            <tr>
                <td>
                    <span class="clave-badge">{{ $materia->clave_materia }}</span>
                </td>
                <td>{{ $materia->materia }}</td>
                <td class="center">{{ $materia->total_evaluaciones }}</td>
                <td class="center">
                    <span class="calificacion-badge 
                        @if($materia->calificacion_final === null) sin-calificacion
                        @elseif($materia->calificacion_final >= 90) excelente
                        @elseif($materia->calificacion_final >= 80) buena
                        @elseif($materia->calificacion_final >= 70) aprobada
                        @else reprobada
                        @endif">
                        {{ $materia->calificacion_final ?? 'S/C' }}
                    </span>
                </td>
                <td class="center">
                    <span class="estado-badge 
                        @if($materia->calificacion_final === null) sin-calif
                        @elseif($materia->calificacion_final >= 70) aprobado
                        @else reprobado
                        @endif">
                        @if($materia->calificacion_final === null)
                            Sin Calificación
                        @elseif($materia->calificacion_final >= 70)
                            Aprobado
                        @else
                            Reprobado
                        @endif
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>Documento generado el {{ $fecha_generacion }}</p>
        <p>Este documento es válido únicamente como constancia informativa</p>
    </div>
</body>
</html>