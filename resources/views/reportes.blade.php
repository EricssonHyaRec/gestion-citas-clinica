<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reportes · Panel de gestión</title>

    <style>
        :root {
            --bg:#f4f6f9;
            --surface:#fff;
            --text:#14233a;
            --muted:#5d6b82;
            --border:#dde3ec;
            --row:#f8fafc;
            --accent:#0e6b74;
            --accent-hover:#0b565d;
            --accent-soft:#e3f2f3;
            --on-accent:#fff;
            --danger:#b3261e;
            --danger-bg:#fbe9e7;
            --ok:#1d7a4d;
            --ok-bg:#e5f4ec;
            --warn:#8a5a00;
            --warn-bg:#fdf1d8;
            --shadow:0 1px 2px rgba(20,35,58,.05),
                     0 6px 20px rgba(20,35,58,.05);
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg:#0e1522;
                --surface:#162033;
                --text:#e8edf5;
                --muted:#9aa8bf;
                --border:#26344d;
                --row:#1a263b;
                --accent:#4cc3cc;
                --accent-hover:#6fd3da;
                --accent-soft:#14333a;
                --on-accent:#06242a;
                --danger:#ff8b82;
                --danger-bg:#3a1a18;
                --ok:#5fcf98;
                --ok-bg:#12301f;
                --warn:#f2c15c;
                --warn-bg:#3a2d10;
                --shadow:0 6px 20px rgba(0,0,0,.35);
            }
        }

        * {
            box-sizing:border-box;
        }

        body {
            margin:0;
            background:var(--bg);
            color:var(--text);
            font:14px/1.5 Inter,system-ui,-apple-system,
                 "Segoe UI",Roboto,Arial,sans-serif;
        }

        a {
            color:inherit;
        }

        /* Barra superior */

        .topbar {
            background:var(--surface);
            border-bottom:1px solid var(--border);
            position:sticky;
            top:0;
            z-index:10;
        }

        .topbar-in {
            max-width:1180px;
            margin:0 auto;
            padding:0 24px;
            height:60px;
            display:flex;
            align-items:center;
            gap:28px;
        }

        .brand {
            display:flex;
            align-items:center;
            gap:10px;
            font-weight:600;
            text-decoration:none;
            white-space:nowrap;
        }

        .mark {
            width:26px;
            height:26px;
            border-radius:7px;
            background:var(--accent);
            position:relative;
            display:inline-block;
        }

        .mark::after {
            content:"";
            position:absolute;
            inset:7px;
            border:2px solid var(--on-accent);
            border-radius:50%;
        }

        .nav {
            display:flex;
            gap:4px;
            height:100%;
        }

        .nav a {
            display:flex;
            align-items:center;
            padding:0 14px;
            text-decoration:none;
            color:var(--muted);
            font-weight:500;
            border-bottom:2px solid transparent;
            margin-bottom:-1px;
        }

        .nav a:hover {
            color:var(--text);
        }

        .nav a.on {
            color:var(--accent);
            border-bottom-color:var(--accent);
        }

        .user {
            margin-left:auto;
            display:flex;
            align-items:center;
            gap:12px;
        }

        .avatar {
            width:32px;
            height:32px;
            border-radius:50%;
            background:var(--accent-soft);
            color:var(--accent);
            display:grid;
            place-items:center;
            font-weight:600;
            font-size:13px;
        }

        .who {
            line-height:1.2;
            text-align:right;
        }

        .who b {
            display:block;
            font-weight:600;
        }

        .who small {
            color:var(--muted);
            font-size:12px;
            text-transform:capitalize;
        }

        /* Contenido */

        .page {
            max-width:1180px;
            margin:0 auto;
            padding:28px 24px 48px;
        }

        .head {
            margin-bottom:20px;
        }

        h1 {
            margin:0;
            font-size:22px;
            font-weight:600;
            letter-spacing:-.01em;
        }

        .lead {
            margin:4px 0 0;
            color:var(--muted);
        }

        /* Tarjetas */

        .card {
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:14px;
            box-shadow:var(--shadow);
            margin-bottom:20px;
            overflow:hidden;
        }

        .card-h {
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:16px 20px;
            border-bottom:1px solid var(--border);
        }

        .card-h h2 {
            margin:0;
            font-size:15px;
            font-weight:600;
        }

        .pill {
            font-size:12px;
            font-weight:600;
            color:var(--accent);
            background:var(--accent-soft);
            padding:3px 10px;
            border-radius:20px;
            white-space:nowrap;
        }

        .card-b {
            padding:20px;
        }

        /* Filtros */

        .filter-grid {
            display:grid;
            grid-template-columns:1fr 1fr auto;
            gap:16px;
            align-items:end;
        }

        .field label {
            display:block;
            font-size:12.5px;
            font-weight:600;
            margin-bottom:6px;
        }

        input {
            width:100%;
            height:42px;
            padding:0 12px;
            font:inherit;
            color:var(--text);
            background:var(--bg);
            border:1px solid var(--border);
            border-radius:9px;
            transition:border-color .15s,box-shadow .15s;
        }

        input:hover {
            border-color:var(--muted);
        }

        input:focus {
            outline:none;
            border-color:var(--accent);
            box-shadow:0 0 0 3px var(--accent-soft);
        }

        .help {
            margin-top:12px;
            font-size:12.5px;
            color:var(--muted);
        }

        .btn {
            height:42px;
            padding:0 20px;
            border:0;
            border-radius:9px;
            background:var(--accent);
            color:var(--on-accent);
            font:inherit;
            font-weight:600;
            cursor:pointer;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            transition:background .15s;
            white-space:nowrap;
        }

        .btn:hover {
            background:var(--accent-hover);
        }

        .btn:focus-visible {
            outline:2px solid var(--accent);
            outline-offset:2px;
        }

        /* Estadísticas */

        .stats {
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:16px;
            margin-bottom:20px;
        }

        .stat {
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:14px;
            padding:18px 20px;
            box-shadow:var(--shadow);
            min-width:0;
        }

        .stat-label {
            display:block;
            color:var(--muted);
            font-size:12.5px;
            font-weight:500;
            line-height:1.5;
            min-height:38px;
        }

        .stat-value {
            display:block;
            font-size:27px;
            line-height:1.3;
            font-weight:650;
            color:var(--accent);
            margin-top:7px;
            font-variant-numeric:tabular-nums;
            overflow-wrap:anywhere;
        }

        .stat-unit {
            font-size:14px;
            font-weight:500;
        }

        /* Tablas */

        .table-wrap {
            overflow-x:auto;
        }

        table {
            width:100%;
            border-collapse:collapse;
            min-width:450px;
        }

        th {
            padding:11px 16px;
            text-align:left;
            font-size:11.5px;
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:.05em;
            color:var(--muted);
            background:var(--row);
            border-bottom:1px solid var(--border);
            white-space:nowrap;
        }

        td {
            padding:13px 16px;
            border-bottom:1px solid var(--border);
            vertical-align:middle;
        }

        tbody tr:last-child td {
            border-bottom:0;
        }

        tbody tr:hover {
            background:var(--row);
        }

        .number {
            font-variant-numeric:tabular-nums;
            font-weight:600;
        }

        .empty {
            padding:30px 20px;
            text-align:center;
            color:var(--muted);
        }

        /* Indicadores */

        .section-label {
            display:inline-flex;
            align-items:center;
            gap:7px;
            font-size:11.5px;
            font-weight:600;
            color:var(--accent);
            background:var(--accent-soft);
            padding:4px 10px;
            border-radius:20px;
            margin-bottom:12px;
        }

        .api-stats {
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:16px;
        }

        /* Responsive */

        @media (max-width:900px) {
            .stats,
            .api-stats {
                grid-template-columns:repeat(2,1fr);
            }
        }

        @media (max-width:860px) {
            .topbar-in {
                padding:0 14px;
                gap:14px;
            }

            .who {
                display:none;
            }

            .page {
                padding:20px 14px 40px;
            }

            .filter-grid {
                grid-template-columns:1fr 1fr;
            }

            .filter-grid .filter-action {
                grid-column:span 2;
            }
        }

        @media (max-width:520px) {
            .topbar-in {
                gap:8px;
            }

            .brand {
                font-size:12px;
                gap:6px;
            }

            .nav {
                gap:0;
            }

            .nav a {
                padding:0 7px;
                font-size:12px;
            }

            .user {
                gap:6px;
            }

            .stats,
            .api-stats {
                grid-template-columns:1fr 1fr;
                gap:10px;
            }

            .stat {
                padding:14px;
            }

            .stat-value {
                font-size:23px;
            }

            .filter-grid {
                grid-template-columns:1fr;
            }

            .filter-grid .filter-action {
                grid-column:auto;
            }

            .filter-grid .btn {
                width:100%;
            }

            .card-b {
                padding:15px;
            }
        }

        @media (prefers-reduced-motion:reduce) {
            * {
                transition:none!important;
            }
        }
    </style>
</head>

<body>

    @php $user = auth()->user(); @endphp

    <!-- Barra superior -->
    <header class="topbar">
        <div class="topbar-in">

            <a class="brand" href="/citas">
                <span class="mark" aria-hidden="true"></span>
                Gestión de citas
            </a>

            <nav class="nav" aria-label="Principal">

                <a href="/cupos"
                   class="{{ request()->is('cupos*') ? 'on' : '' }}">
                    Cupos
                </a>

                <a href="/citas"
                   class="{{ request()->is('citas*') ? 'on' : '' }}">
                    Citas
                </a>

                <a href="/derivaciones" class="{{ request()->is('derivaciones*') ? 'on' : '' }}">Derivaciones</a>

                @if($user->rol === 'jefatura')
                    <a href="/reportes"
                       class="{{ request()->is('reportes*') ? 'on' : '' }}"
                       @if(request()->is('reportes*')) aria-current="page" @endif>
                        Reportes
                    </a>
                @endif

            </nav>

            <div class="user">

                <span class="avatar" aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>

                <span class="who">
                    <b>{{ $user->name }}</b>
                    <small>{{ $user->rol }}</small>
                </span>

                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="btn">
                        Salir
                    </button>
                </form>

            </div>
        </div>
    </header>

    <!-- Contenido principal -->
    <main class="page">

        <div class="head">
            <h1>Reportes de gestión de citas</h1>
            <p class="lead">
                Consulte los indicadores de atención, programación y rendimiento de la plataforma.
            </p>
        </div>

        <!-- Filtros -->
        <section class="card" aria-labelledby="titulo-filtros">

            <div class="card-h">
                <h2 id="titulo-filtros">Período de consulta</h2>
                <span class="pill">Filtros</span>
            </div>

            <div class="card-b">

                <form method="GET" action="/reportes">

                    <div class="filter-grid">

                        <div class="field">
                            <label for="desde">Desde</label>
                            <input
                                type="date"
                                id="desde"
                                name="desde"
                                value="{{ $desde }}"
                            >
                        </div>

                        <div class="field">
                            <label for="hasta">Hasta</label>
                            <input
                                type="date"
                                id="hasta"
                                name="hasta"
                                value="{{ $hasta }}"
                            >
                        </div>

                        <div class="filter-action">
                            <button type="submit" class="btn">
                                Filtrar reportes
                            </button>
                        </div>

                    </div>

                    <p class="help">
                        El período se aplica a la fecha de la cita
                        y a la fecha de las llamadas de la API.
                    </p>

                </form>

                <!-- Exportación a CSV del período seleccionado -->
                <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:14px;align-items:center">
                    <span class="help" style="margin:0">Exportar a CSV:</span>
                    @foreach(['citas' => 'Citas', 'tramites' => 'Trámites', 'mensajes' => 'Conversaciones', 'derivaciones' => 'Derivaciones'] as $t => $etq)
                        <a class="btn" style="text-decoration:none"
                           href="/reportes/exportar/{{ $t }}?desde={{ $desde }}&hasta={{ $hasta }}">{{ $etq }}</a>
                    @endforeach
                </div>

            </div>
        </section>

        <!-- Indicadores generales -->
        <div class="head">
            <h1 style="font-size:17px;">Indicadores generales</h1>
            <p class="lead">Resumen del comportamiento de las citas durante el período seleccionado.</p>
        </div>

        <section class="stats" aria-label="Indicadores generales">

            <article class="stat">
                <span class="stat-label">Citas en el período</span>
                <strong class="stat-value">{{ $total }}</strong>
            </article>

            <article class="stat">
                <span class="stat-label">Reprogramaciones</span>
                <strong class="stat-value">{{ $reprogramaciones }}</strong>
            </article>

            <article class="stat">
                <span class="stat-label">Citas canceladas</span>
                <strong class="stat-value">{{ $porEstado->get('cancelada', 0) }}</strong>
            </article>

            <article class="stat">
                <span class="stat-label">Citas confirmadas</span>
                <strong class="stat-value">{{ $porEstado->get('confirmada', 0) }}</strong>
            </article>

        </section>

        <!-- Citas por estado -->
        <section class="card" aria-labelledby="titulo-estados">

            <div class="card-h">
                <h2 id="titulo-estados">Citas por estado</h2>
                <span class="pill">Distribución</span>
            </div>

            <div class="table-wrap">
                <table>

                    <thead>
                        <tr>
                            <th>Estado</th>
                            <th>Cantidad</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($porEstado as $estado => $n)
                            <tr>
                                <td>{{ $estado }}</td>
                                <td class="number">{{ $n }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="empty">
                                    Sin citas en el período
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </section>

        <!-- Citas por canal -->
        <section class="card" aria-labelledby="titulo-canales">

            <div class="card-h">
                <h2 id="titulo-canales">Citas por canal</h2>
                <span class="pill">Distribución</span>
            </div>

            <div class="table-wrap">
                <table>

                    <thead>
                        <tr>
                            <th>Canal</th>
                            <th>Cantidad</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($porCanal as $canal => $n)
                            <tr>
                                <td>{{ $canal }}</td>
                                <td class="number">{{ $n }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="empty">
                                    Sin citas en el período
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </section>

        <!-- Tiempo de registro en el sistema -->
        <section class="card" aria-labelledby="titulo-programacion">

            <div class="card-h">
                <h2 id="titulo-programacion">Tiempo de registro en el sistema por canal</h2>
                <span class="pill">Rendimiento</span>
            </div>

            <div class="table-wrap">
                <table>

                    <thead>
                        <tr>
                            <th>Canal</th>
                            <th>Citas</th>
                            <th>Promedio (segundos)</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($programacion as $canal => $d)
                            <tr>
                                <td>{{ $canal }}</td>
                                <td class="number">{{ $d['cantidad'] }}</td>
                                <td class="number">{{ $d['segundos'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="empty">
                                    Sin datos
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </section>

        <!-- Indicadores de la API -->
        <section class="card" aria-labelledby="titulo-api">

            <div class="card-h">
                <h2 id="titulo-api">Plataforma (API)</h2>
                <span class="pill">Rendimiento del sistema</span>
            </div>

            <div class="card-b">

                <span class="section-label">
                    Indicadores de disponibilidad y respuesta
                </span>

                <div class="api-stats">

                    <article class="stat">
                        <span class="stat-label">
                            Llamadas registradas
                        </span>
                        <strong class="stat-value">
                            {{ $apiTotal }}
                        </strong>
                    </article>

                    <article class="stat">
                        <span class="stat-label">
                            Acceso exitoso (meta ≥ 95 %)
                        </span>
                        <strong class="stat-value">
                            {{ $apiExito !== null ? $apiExito . ' %' : '—' }}
                        </strong>
                    </article>

                    <article class="stat">
                        <span class="stat-label">
                            Tiempo medio de respuesta (meta ≤ {{ $metaMs }} ms)
                        </span>
                        <strong class="stat-value">
                            {{ $apiMs !== null ? $apiMs : '—' }}
                            @if($apiMs !== null)
                                <span class="stat-unit">ms</span>
                            @endif
                        </strong>
                    </article>

                    <article class="stat">
                        <span class="stat-label">
                            Respuestas ≤ {{ $metaMs }} ms
                        </span>
                        <strong class="stat-value">
                            {{ $apiRapidas !== null ? $apiRapidas . ' %' : '—' }}
                        </strong>
                    </article>

                </div>

            </div>
        </section>

        <!-- Asistente: conversaciones y derivaciones -->
        <section class="card" aria-labelledby="titulo-asistente">

            <div class="card-h">
                <h2 id="titulo-asistente">Asistente conversacional</h2>
                <span class="pill">Conversaciones y derivaciones</span>
            </div>

            <div class="card-b">
                <div class="api-stats">
                    <article class="stat">
                        <span class="stat-label">Conversaciones</span>
                        <strong class="stat-value">{{ $convConversaciones }}</strong>
                    </article>
                    <article class="stat">
                        <span class="stat-label">Mensajes recibidos</span>
                        <strong class="stat-value">{{ $convMensajes }}</strong>
                    </article>
                    <article class="stat">
                        <span class="stat-label">Respuesta media del asistente</span>
                        <strong class="stat-value">
                            {{ $convMs !== null ? $convMs : '—' }}
                            @if($convMs !== null) <span class="stat-unit">ms</span> @endif
                        </strong>
                    </article>
                    <article class="stat">
                        <span class="stat-label">Derivaciones al personal (pendientes)</span>
                        <strong class="stat-value">{{ $derivTotal }} <span class="stat-unit">({{ $derivPendientes }})</span></strong>
                    </article>
                </div>
            </div>
        </section>

    </main>

</body>
</html>