<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Kardex Completo - {{ $alumno->nombre_completo }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            line-height: 1.3;
            color: #333;
            padding: 15px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 12px;
        }

        .header h1 {
            color: #1e40af;
            font-size: 22px;
            margin-bottom: 3px;
        }

        .header .subtitle {
            color: #666;
            font-size: 9px;
            font-style: italic;
        }

        .info-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 15px;
        }

        .info-title {
            font-size: 12px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 8px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 3px;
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
            padding: 4px 8px 4px 0;
            width: 25%;
        }

        .info-value {
            display: table-cell;
            color: #1e293b;
            padding: 4px 0;
        }

        .stats-container {
            display: table;
            width: 100%;
            margin-bottom: 15px;
            border-collapse: separate;
            border-spacing: 8px 0;
        }

        .stat-box {
            display: table-cell;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            padding: 10px;
            border-radius: 6px;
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
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .stat-label {
            font-size: 8px;
            opacity: 0.95;
            text-transform: uppercase;
        }

        .ciclo-container {
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            page-break-inside: avoid;
        }

        .ciclo-header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 10px 12px;
            display: table;
            width: 100%;
        }

        .ciclo-title {
            display: table-cell;
            vertical-align: middle;
        }

        .ciclo-title h3 {
            font-size: 13px;
            margin-bottom: 2px;
        }

        .ciclo-fechas {
            font-size: 8px;
            opacity: 0.9;
        }

        .ciclo-promedio {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
            width: 150px;
        }

        .promedio-label {
            font-size: 8px;
            opacity: 0.9;
            display: block;
        }

        .promedio-value {
            font-size: 18px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: #f1f5f9;
            border-bottom: 2px solid #cbd5e1;
        }

        th {
            padding: 6px 8px;
            text-align: left;
            font-size: 9px;
            font-weight: 600;
            color: #475569;
        }

        th.center {
            text-align: center;
        }

        tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }

        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        td {
            padding: 6px 8px;
            font-size: 9px;
        }

        td.center {
            text-align: center;
        }

        .clave-badge {
            background: #dbeafe;
            color: #1e40af;
            padding: 3px 6px;
            border-radius: 3px;
            font-weight: 600;
            font-size: 8px;
        }

        .calificacion-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 9px;
            min-width: 40px;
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
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 8px;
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
            margin-top: 20px;
            padding-top: 10px;
            border-top: 2px solid #e2e8f0;
            text-align: center;
            font-size: 8px;
            color: #64748b;
        }

        .page-break {
            page-break-after: always;
        }

        .empty-state {
            text-align: center;
            padding: 30px;
            color: #64748b;
            font-style: italic;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>KARDEX ACADÉMICO COMPLETO</h1>
        <p class="subtitle">Historial Académico Integral</p>
    </div>

    <!-- Información del Alumno -->
    <div class="info-section">
        <div class="info-title">DATOS DEL ALUMNO</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Nombre Completo:</div>
                <div class="info-value">{{ $alumno->nombre_completo }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Matrícula:</div>
                <div class="info-value">{{ $alumno->matricula }}</div>
            </div>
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

    <!-- Estadísticas Generales -->
    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-value">{{ $promedio_general ?? 'N/A' }}</div>
            <div class="stat-label">Promedio General</div>
        </div>
        <div class="stat-box info">
            <div class="stat-value">{{ $total_materias }}</div>
            <div class="stat-label">Total Materias</div>
        </div>
        <div class="stat-box success">
            <div class="stat-value">{{ $aprobadas }}</div>
            <div class="stat-label">Aprobadas</div>
        </div>
        <div class="stat-box danger">
            <div class="stat-value">{{ $reprobadas }}</div>
            <div class="stat-label">Reprobadas</div>
        </div>
    </div>

    <!-- Ciclos Escolares -->
    @forelse($ciclos_escolares as $index => $ciclo)
        @if($index > 0 && $index % 2 == 0)
            <div class="page-break"></div>
        @endif

        <div class="ciclo-container">
            <!-- Header del Ciclo -->
            <div class="ciclo-header">
                <div class="ciclo-title">
                    <h3>{{ $ciclo['ciclo_escolar'] }}</h3>
                    <p class="ciclo-fechas">
                        {{ \Carbon\Carbon::parse($ciclo['fecha_inicio'])->format('M Y') }} - 
                        {{ \Carbon\Carbon::parse($ciclo['fecha_fin'])->format('M Y') }}
                    </p>
                </div>
                <div class="ciclo-promedio">
                    <span class="promedio-label">Promedio del Ciclo</span>
                    <span class="promedio-value">{{ $ciclo['promedio'] ?? 'N/A' }}</span>
                </div>
            </div>

            <!-- Tabla de Materias -->
            <table>
                <thead>
                    <tr>
                        <th style="width: 12%;">Clave</th>
                        <th style="width: 45%;">Materia</th>
                        <th class="center" style="width: 13%;">Evaluaciones</th>
                        <th class="center" style="width: 15%;">Calificación</th>
                        <th class="center" style="width: 15%;">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ciclo['materias'] as $materia)
                    <tr>
                        <td>
                            <span class="clave-badge">{{ $materia['clave_materia'] }}</span>
                        </td>
                        <td>{{ $materia['materia'] }}</td>
                        <td class="center">{{ $materia['total_evaluaciones'] }}</td>
                        <td class="center">
                            <span class="calificacion-badge 
                                @if($materia['calificacion_final'] === null) sin-calificacion
                                @elseif($materia['calificacion_final'] >= 90) excelente
                                @elseif($materia['calificacion_final'] >= 80) buena
                                @elseif($materia['calificacion_final'] >= 70) aprobada
                                @else reprobada
                                @endif">
                                {{ $materia['calificacion_final'] ?? 'S/C' }}
                            </span>
                        </td>
                        <td class="center">
                            <span class="estado-badge 
                                @if($materia['calificacion_final'] === null) sin-calif
                                @elseif($materia['calificacion_final'] >= 70) aprobado
                                @else reprobado
                                @endif">
                                @if($materia['calificacion_final'] === null)
                                    Sin Calif.
                                @elseif($materia['calificacion_final'] >= 70)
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
        </div>
    @empty
        <div class="empty-state">
            <p>No se encontraron ciclos escolares cursados</p>
        </div>
    @endforelse

    <!-- Footer -->
    <div class="footer">
        <p><strong>Documento generado el:</strong> {{ $fecha_generacion }}</p>
        <p>Este documento es válido únicamente como constancia informativa del historial académico</p>
    </div>
</body>
</html>