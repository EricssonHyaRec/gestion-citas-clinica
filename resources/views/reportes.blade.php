<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f2f5f9; }
        .caja { background: #fff; padding: 18px; border-radius: 8px; margin-bottom: 18px; box-shadow: 0 2px 8px #0001; }
        .tarjetas { display: flex; gap: 14px; flex-wrap: wrap; }
        .t { background: #fff; padding: 16px 20px; border-radius: 8px; box-shadow: 0 2px 8px #0001; min-width: 170px; }
        .t b { display: block; font-size: 28px; color: #1d6fb8; margin-top: 6px; }
        .t small { color: #666; }
        input, button { padding: 7px; margin: 4px 8px 4px 0; }
        button { background: #1d6fb8; color: #fff; border: 0; border-radius: 4px; cursor: pointer; }
        table { border-collapse: collapse; }
        th, td { padding: 8px 16px; border-bottom: 1px solid #ddd; text-align: left; }
        .barra { display: flex; justify-content: space-between; align-items: center; }
        .barra a { margin-right: 14px; }
    </style>
</head>
<body>
    <div class="barra">
        <div><a href="/cupos">Cupos</a> <a href="/citas">Citas</a> <a href="/reportes"><b>Reportes</b></a></div>
        <form method="POST" action="/logout">@csrf
            <span>{{ auth()->user()->name }} ({{ auth()->user()->rol }})</span>
            <button type="submit">Salir</button>
        </form>
    </div>

    <h2>Reportes de gestión de citas</h2>

    <div class="caja">
        <form method="GET" action="/reportes">
            Desde <input type="date" name="desde" value="{{ $desde }}">
            Hasta <input type="date" name="hasta" value="{{ $hasta }}">
            <button type="submit">Filtrar</button>
        </form>
        <small>El período se aplica a la fecha de la cita (y a la fecha de las llamadas de la API).</small>
    </div>

    <div class="tarjetas">
        <div class="t"><small>Citas en el período</small><b>{{ $total }}</b></div>
        <div class="t"><small>Ausentismo</small><b>{{ $ausentismo !== null ? $ausentismo . ' %' : '—' }}</b></div>
        <div class="t"><small>Cumplimiento de citas</small><b>{{ $cumplimiento !== null ? $cumplimiento . ' %' : '—' }}</b></div>
        <div class="t"><small>Espera promedio (Llegó → Atendida)</small><b>{{ $esperaPromedio !== null ? $esperaPromedio . ' min' : '—' }}</b></div>
    </div>

    <br>
    <div class="caja">
        <h3>Citas por estado</h3>
        <table>
            <tr><th>Estado</th><th>Cantidad</th></tr>
            @forelse($porEstado as $estado => $n)
                <tr><td>{{ $estado }}</td><td>{{ $n }}</td></tr>
            @empty
                <tr><td colspan="2">Sin citas en el período</td></tr>
            @endforelse
        </table>
    </div>

    <div class="caja">
        <h3>Tiempo de programación por canal</h3>
        <table>
            <tr><th>Canal</th><th>Citas</th><th>Promedio (segundos)</th></tr>
            @forelse($programacion as $canal => $d)
                <tr><td>{{ $canal }}</td><td>{{ $d['cantidad'] }}</td><td>{{ $d['segundos'] }}</td></tr>
            @empty
                <tr><td colspan="3">Sin datos</td></tr>
            @endforelse
        </table>
    </div>

    <div class="caja">
        <h3>Plataforma (API)</h3>
        <div class="tarjetas">
            <div class="t"><small>Llamadas registradas</small><b>{{ $apiTotal }}</b></div>
            <div class="t"><small>Acceso exitoso (meta ≥ 95 %)</small><b>{{ $apiExito !== null ? $apiExito . ' %' : '—' }}</b></div>
            <div class="t"><small>Tiempo medio de respuesta (meta ≤ 200 ms)</small><b>{{ $apiMs !== null ? $apiMs . ' ms' : '—' }}</b></div>
            <div class="t"><small>Respuestas ≤ 200 ms</small><b>{{ $apiRapidas !== null ? $apiRapidas . ' %' : '—' }}</b></div>
        </div>
    </div>
</body>
</html>