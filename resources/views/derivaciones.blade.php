{{-- Panel de derivaciones del asistente al personal (RF-15) --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Derivaciones · Panel de gestión</title>
    <style>
        :root {
            --bg:#f4f6f9; --surface:#fff; --text:#14233a; --muted:#5d6b82; --border:#dde3ec; --row:#f8fafc;
            --accent:#0e6b74; --accent-hover:#0b565d; --accent-soft:#e3f2f3; --on-accent:#fff;
            --danger:#b3261e; --danger-bg:#fbe9e7; --ok:#1d7a4d; --ok-bg:#e5f4ec; --warn:#8a5a00; --warn-bg:#fdf1d8;
            --shadow:0 1px 2px rgba(20,35,58,.05), 0 6px 20px rgba(20,35,58,.05);
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg:#0e1522; --surface:#162033; --text:#e8edf5; --muted:#9aa8bf; --border:#26344d; --row:#1a263b;
                --accent:#4cc3cc; --accent-hover:#6fd3da; --accent-soft:#14333a; --on-accent:#06242a;
                --danger:#ff8b82; --danger-bg:#3a1a18; --ok:#5fcf98; --ok-bg:#12301f; --warn:#f2c15c; --warn-bg:#3a2d10;
                --shadow:0 6px 20px rgba(0,0,0,.35);
            }
        }
        *,*::before,*::after{box-sizing:border-box}
        body{margin:0;background:var(--bg);color:var(--text);font:14px/1.5 Inter,system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif}
        a{color:inherit}
        /* Barra superior */
        .topbar{background:var(--surface);border-bottom:1px solid var(--border);position:sticky;top:0;z-index:10}
        .topbar-in{max-width:1180px;margin:0 auto;padding:0 24px;height:60px;display:flex;align-items:center;gap:28px}
        .brand{display:flex;align-items:center;gap:10px;font-weight:600;text-decoration:none}
        .mark{width:26px;height:26px;border-radius:7px;background:var(--accent);position:relative;display:inline-block}
        .mark::after{content:"";position:absolute;inset:7px;border:2px solid var(--on-accent);border-radius:50%}
        .nav{display:flex;gap:4px;height:100%}
        .nav a{display:flex;align-items:center;padding:0 14px;text-decoration:none;color:var(--muted);font-weight:500;border-bottom:2px solid transparent;margin-bottom:-1px}
        .nav a:hover{color:var(--text)}
        .nav a.on{color:var(--accent);border-bottom-color:var(--accent)}
        .user{margin-left:auto;display:flex;align-items:center;gap:12px}
        .avatar{width:32px;height:32px;border-radius:50%;background:var(--accent-soft);color:var(--accent);display:grid;place-items:center;font-weight:600;font-size:13px}
        .who{line-height:1.2;text-align:right}.who b{display:block;font-weight:600}
        .who small{color:var(--muted);font-size:12px;text-transform:capitalize}
        /* Contenido */
        .page{max-width:1180px;margin:0 auto;padding:28px 24px 48px}
        .head{margin-bottom:20px}
        h1{margin:0;font-size:22px;font-weight:600;letter-spacing:-.01em}
        .lead{margin:4px 0 0;color:var(--muted)}
        .card{background:var(--surface);border:1px solid var(--border);border-radius:14px;box-shadow:var(--shadow);margin-bottom:20px;overflow:hidden}
        .card-h{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border)}
        .card-h h2{margin:0;font-size:15px;font-weight:600}
        .pill{font-size:12px;font-weight:600;color:var(--accent);background:var(--accent-soft);padding:3px 10px;border-radius:20px}
        .card-b{padding:20px}
        /* Alertas */
        .alert{display:flex;gap:10px;padding:11px 14px;border-radius:10px;margin-bottom:16px;font-weight:500}
        .alert svg{flex:none;margin-top:2px}.alert ul{margin:0;padding-left:18px}
        .alert-ok{background:var(--ok-bg);color:var(--ok)}.alert-err{background:var(--danger-bg);color:var(--danger)}
        /* Formulario */
        .grid{display:grid;grid-template-columns:1fr 2fr 1fr;gap:16px}
        .span-2{grid-column:span 2}
        .field label{display:block;font-size:12.5px;font-weight:600;margin-bottom:6px}
        .field .opt{font-weight:400;color:var(--muted)}
        input,select{width:100%;height:42px;padding:0 12px;font:inherit;color:var(--text);background:var(--bg);border:1px solid var(--border);border-radius:9px;transition:border-color .15s,box-shadow .15s}
        input:hover,select:hover{border-color:var(--muted)}
        input:focus,select:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px var(--accent-soft)}
        input[aria-invalid=true],select[aria-invalid=true]{border-color:var(--danger)}
        .msg{margin-top:5px;font-size:12.5px;color:var(--danger);font-weight:500}
        .help{margin-top:5px;font-size:12.5px;color:var(--muted)}
        .actions{display:flex;align-items:center;gap:14px;margin-top:20px}
        .btn{height:42px;padding:0 20px;border:0;border-radius:9px;background:var(--accent);color:var(--on-accent);font:inherit;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:background .15s}
        .btn:hover{background:var(--accent-hover)}.btn[disabled]{opacity:.6;cursor:not-allowed}
        button:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
        .btn-out{height:34px;padding:0 12px;background:none;color:var(--muted);border:1px solid var(--border);font-weight:500}
        .btn-out:hover{background:var(--accent-soft);color:var(--accent);border-color:var(--accent)}
        /* Tabla */
        .tw{overflow-x:auto}
        table{width:100%;border-collapse:collapse;min-width:860px}
        th{padding:11px 16px;text-align:left;font-size:11.5px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);background:var(--row);border-bottom:1px solid var(--border);white-space:nowrap}
        td{padding:13px 16px;border-bottom:1px solid var(--border);vertical-align:middle}
        tbody tr:last-child td{border-bottom:0}tbody tr:hover{background:var(--row)}
        .code{font-weight:600;font-variant-numeric:tabular-nums}
        .pac b{display:block;font-weight:500}.pac small,.sub{color:var(--muted);font-size:12.5px}
        .st{display:inline-block;font-size:11.5px;font-weight:600;padding:2px 9px;border-radius:20px;text-transform:capitalize;background:var(--accent-soft);color:var(--accent)}
        .st-confirmada,.st-atendida{background:var(--ok-bg);color:var(--ok)}
        .st-llegada{background:var(--warn-bg);color:var(--warn)}
        .st-cancelada,.st-ausente{background:var(--danger-bg);color:var(--danger)}
        .arr{display:inline-block;margin-left:6px;font-size:11.5px;font-weight:600;color:var(--warn)}
        .acts{display:flex;gap:6px;flex-wrap:wrap}.acts form{margin:0}
        .btn-sm{height:30px;padding:0 11px;font-size:12.5px;font-weight:500;border-radius:7px;border:1px solid var(--border);background:var(--surface);color:var(--text);cursor:pointer}
        .btn-sm:hover{border-color:var(--accent);color:var(--accent)}
        .btn-sm.danger:hover{border-color:var(--danger);color:var(--danger);background:var(--danger-bg)}
        .empty{padding:36px 20px;text-align:center;color:var(--muted)}
        @media (max-width:860px){.grid{grid-template-columns:1fr}.span-2{grid-column:auto}.topbar-in{padding:0 14px;gap:14px}.who{display:none}.page{padding:20px 14px 40px}}
        @media (prefers-reduced-motion:reduce){*{transition:none!important}}
    </style>
</head>
<body>
@php $user = auth()->user(); @endphp

<header class="topbar">
    <div class="topbar-in">
        <a class="brand" href="/citas"><span class="mark" aria-hidden="true"></span>Gestión de citas</a>
        <nav class="nav" aria-label="Principal">
            <a href="/cupos" class="{{ request()->is('cupos*') ? 'on' : '' }}">Cupos</a>
            <a href="/citas" class="{{ request()->is('citas*') ? 'on' : '' }}">Citas</a>
            <a href="/derivaciones" class="{{ request()->is('derivaciones*') ? 'on' : '' }}" aria-current="page">Derivaciones</a>
            @if($user->rol === 'jefatura')
                <a href="/reportes" class="{{ request()->is('reportes*') ? 'on' : '' }}">Reportes</a>
            @endif
        </nav>
        <div class="user">
            <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            <span class="who"><b>{{ $user->name }}</b><small>{{ $user->rol }}</small></span>
            <form method="POST" action="/logout">@csrf
                <button type="submit" class="btn btn-out">Salir</button>
            </form>
        </div>
    </div>
</header>

<main class="page">
    <div class="head">
        <h1>Derivaciones del asistente</h1>
        <p class="lead">Solicitudes que el asistente derivó al personal. Registre cuándo empieza y termina cada atención.</p>
    </div>

    @if(session('ok'))<div class="alert alert-ok">{{ session('ok') }}</div>@endif

    <section class="card">
        <div class="card-h"><h2>Pendientes</h2><span class="pill">{{ $pendientes->count() }}</span></div>
        <div class="card-b">
            @forelse($pendientes as $d)
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)">
                    <div>
                        <b>{{ $d->motivo === 'humano' ? 'Pidió hablar con el personal' : 'El asistente no entendió' }}</b><br>
                        <small style="color:var(--muted)">Solicitada {{ $d->solicitada_at->diffForHumans() }}
                            @if($d->inicio_atencion_at) · en atención @endif</small>
                    </div>
                    <div style="display:flex;gap:8px">
                        @unless($d->inicio_atencion_at)
                            <form method="POST" action="/derivaciones/{{ $d->id }}/iniciar">@csrf<button class="btn" type="submit">Iniciar atención</button></form>
                        @endunless
                        <form method="POST" action="/derivaciones/{{ $d->id }}/finalizar">@csrf<button class="btn" type="submit">Finalizar</button></form>
                    </div>
                </div>
            @empty
                <p class="lead">No hay derivaciones pendientes.</p>
            @endforelse
        </div>
    </section>

    <section class="card">
        <div class="card-h"><h2>Atendidas recientemente</h2></div>
        <div class="card-b">
            @forelse($recientes as $d)
                <div style="padding:8px 0;border-bottom:1px solid var(--border)">
                    {{ $d->motivo === 'humano' ? 'Pidió hablar con el personal' : 'El asistente no entendió' }}
                    · {{ abs($d->fin_atencion_at->getTimestamp() - $d->inicio_atencion_at->getTimestamp()) }} s
                    · {{ $d->atendidaPor?->name ?? '—' }}
                </div>
            @empty
                <p class="lead">Aún no hay derivaciones atendidas.</p>
            @endforelse
        </div>
    </section>
</main>
</body>
</html>
