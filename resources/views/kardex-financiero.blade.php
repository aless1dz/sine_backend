<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kardex Financiero - {{ $alumno->matricula }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 24px;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header p {
            color: #7f8c8d;
            font-size: 12px;
        }

        .info-alumno {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #3498db;
        }

        .info-alumno h2 {
            color: #2c3e50;
            font-size: 16px;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }

        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 8px;
        }

        .info-label {
            display: table-cell;
            font-weight: bold;
            color: #555;
            width: 150px;
        }

        .info-value {
            display: table-cell;
            color: #333;
        }

        .becas-descuentos {
            background-color: #fff3cd;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
        }

        .becas-descuentos h3 {
            font-size: 13px;
            color: #856404;
            margin-bottom: 8px;
        }

        .becas-descuentos p {
            margin: 3px 0;
            font-size: 11px;
            color: #856404;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        thead {
            background-color: #2c3e50;
            color: white;
        }

        thead th {
            padding: 10px 8px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        tbody tr {
            border-bottom: 1px solid #e0e0e0;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody tr:hover {
            background-color: #e9ecef;
        }

        tbody td {
            padding: 8px;
            font-size: 10px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
        }

        .totales {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .totales h3 {
            font-size: 14px;
            margin-bottom: 12px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .totales-grid {
            display: table;
            width: 100%;
        }

        .total-item {
            display: table-row;
        }

        .total-label {
            display: table-cell;
            padding: 5px 10px;
            font-weight: 500;
            font-size: 11px;
        }

        .total-value {
            display: table-cell;
            padding: 5px 10px;
            text-align: right;
            font-weight: bold;
            font-size: 12px;
        }

        .total-item.destacado {
            background-color: #34495e;
            border-top: 2px solid #95a5a6;
            border-bottom: 2px solid #95a5a6;
        }

        .total-item.destacado .total-value {
            font-size: 14px;
            color: #f39c12;
        }

        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 2px solid #e0e0e0;
            text-align: center;
            font-size: 9px;
            color: #7f8c8d;
        }

        .firma-section {
            margin-top: 60px;
            display: table;
            width: 100%;
        }

        .firma {
            display: table-cell;
            text-align: center;
            width: 50%;
            padding: 0 20px;
        }

        .firma-linea {
            border-top: 1px solid #333;
            margin-top: 60px;
            padding-top: 5px;
            font-size: 10px;
            font-weight: bold;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
            font-style: italic;
        }

        .money {
            font-family: 'Courier New', monospace;
            font-weight: bold;
        }

        .positive {
            color: #27ae60;
        }

        .negative {
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <!-- Encabezado -->
    <div class="header">
        <h1>Kardex Financiero</h1>
        <p>Estado de Cuenta del Alumno</p>
        <p style="margin-top: 5px; font-size: 10px;">Generado el: {{ $fecha_generacion }}</p>
    </div>

    <!-- Información del Alumno -->
    <div class="info-alumno">
        <h2>Datos del Alumno</h2>
        <div class="info-row">
            <span class="info-label">Matrícula:</span>
            <span class="info-value">{{ $alumno->matricula }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Nombre Completo:</span>
            <span class="info-value">{{ $alumno->name }} {{ $alumno->lastname }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Correo Electrónico:</span>
            <span class="info-value">{{ $alumno->email }}</span>
        </div>
    </div>

    <!-- Becas y Descuentos Activos -->
    @if($alumno->becas->isNotEmpty() || $alumno->descuentos->isNotEmpty())
    <div class="becas-descuentos">
        <h3>📋 Beneficios Aplicados</h3>

        @foreach($alumno->becas as $beca)
        <p><strong>Beca:</strong> {{ $beca->conceptoBeca->nombre ?? 'N/A' }} - {{ $beca->porcentaje }}% de descuento</p>
        @endforeach

        @foreach($alumno->descuentos as $descuento)
        <p><strong>Descuento:</strong> {{ $descuento->motivo->nombre ?? 'N/A' }} -
            @if($descuento->tipo === 'porcentaje')
                {{ $descuento->valor }}%
            @else
                ${{ number_format($descuento->valor, 2) }}
            @endif
        </p>
        @endforeach
    </div>
    @endif

    <!-- Tabla de Movimientos -->
    <h2 style="color: #2c3e50; margin-bottom: 15px; font-size: 16px;">Historial de Cobros y Pagos</h2>

    @if($cobros->isEmpty())
        <div class="no-data">
            <p>No se encontraron movimientos financieros para este alumno.</p>
        </div>
    @else
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Concepto</th>
                <th class="text-right">Monto Original</th>
                <th class="text-right">Beca</th>
                <th class="text-right">Descuento</th>
                <th class="text-right">Total</th>
                <th class="text-right">Pagado</th>
                <th class="text-right">Restante</th>
                <th class="text-center">Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cobros as $cobro)
            <tr>
                <td>{{ \Carbon\Carbon::parse($cobro['fecha'])->format('d/m/Y') }}</td>
                <td>{{ $cobro['concepto'] }}</td>
                <td class="text-right money">${{ number_format($cobro['monto_original'], 2) }}</td>
                <td class="text-right money negative">-${{ number_format($cobro['beca'], 2) }}</td>
                <td class="text-right money negative">-${{ number_format($cobro['descuento'], 2) }}</td>
                <td class="text-right money"><strong>${{ number_format($cobro['monto_final'], 2) }}</strong></td>
                <td class="text-right money positive">${{ number_format($cobro['pagado'], 2) }}</td>
                <td class="text-right money {{ $cobro['restante'] > 0 ? 'negative' : 'positive' }}">
                    ${{ number_format($cobro['restante'], 2) }}
                </td>
                <td class="text-center">
                    <span class="badge {{ $cobro['estado'] === 'Pagado' ? 'badge-success' : 'badge-warning' }}">
                        {{ $cobro['estado'] }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <!-- Resumen de Totales -->
    <div class="totales">
        <h3>💰 Resumen Financiero</h3>
        <div class="totales-grid">
            <div class="total-item">
                <span class="total-label">Total de Cargos Originales:</span>
                <span class="total-value money">${{ number_format($totales['original'], 2) }}</span>
            </div>
            <div class="total-item">
                <span class="total-label">Total en Becas:</span>
                <span class="total-value money negative">-${{ number_format($totales['becas'], 2) }}</span>
            </div>
            <div class="total-item">
                <span class="total-label">Total en Descuentos:</span>
                <span class="total-value money negative">-${{ number_format($totales['descuentos'], 2) }}</span>
            </div>
            <div class="total-item destacado">
                <span class="total-label">Total a Pagar:</span>
                <span class="total-value money">${{ number_format($totales['final'], 2) }}</span>
            </div>
            <div class="total-item">
                <span class="total-label">Total Pagado:</span>
                <span class="total-value money positive">${{ number_format($totales['pagado'], 2) }}</span>
            </div>
            <div class="total-item destacado">
                <span class="total-label">Saldo Pendiente:</span>
                <span class="total-value money {{ $totales['restante'] > 0 ? 'negative' : 'positive' }}">
                    ${{ number_format($totales['restante'], 2) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Sección de Firmas -->
    <div class="firma-section">
        <div class="firma">
            <div class="firma-linea">
                Elaboró
            </div>
            <p style="margin-top: 5px; font-size: 9px; color: #7f8c8d;">Departamento de Finanzas</p>
        </div>
        <div class="firma">
            <div class="firma-linea">
                Vo.Bo.
            </div>
            <p style="margin-top: 5px; font-size: 9px; color: #7f8c8d;">Contaduría</p>
        </div>
    </div>

    <!-- Pie de página -->
    <div class="footer">
        <p>Este documento es un comprobante oficial del estado de cuenta del alumno.</p>
        <p>Para cualquier aclaración, favor de contactar al departamento de finanzas.</p>
        <p style="margin-top: 10px; font-weight: bold;">{{ config('app.name', 'Sistema Escolar') }}</p>
    </div>
</body>
</html>
