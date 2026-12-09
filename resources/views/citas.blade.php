{{--
    resources/views/citas/index.blade.php
    Registro de citas en ventanilla (RF-16 · RF-05 · RF-06 · RF-07 · RF-08 · HU-07)
    Conserva rutas, nombres de campo y variables originales:
    $inicio, $cupos, $citas, old(), session('ok'), $errors, auth()->user()->rol
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Citas · Panel de admisión</title>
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
            <a href="/citas" class="{{ request()->is('citas*') ? 'on' : '' }}" @if(request()->is('citas*')) aria-current="page" @endif>Citas</a>
            <a href="/derivaciones" class="{{ request()->is('derivaciones*') ? 'on' : '' }}">Derivaciones</a>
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
        <h1>Registro de citas en ventanilla</h1>
        <p class="lead">Registre a los usuarios que acuden al establecimiento y gestione el estado de cada cita.</p>
    </div>

    @if(session('ok'))
        <div class="alert alert-ok" role="status">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
            <span>{{ session('ok') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-err" role="alert">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="card" aria-labelledby="t-nueva">
        <div class="card-h">
            <h2 id="t-nueva">Nueva cita</h2>
            <span class="pill">{{ $cupos->count() }} {{ $cupos->count() === 1 ? 'cupo disponible' : 'cupos disponibles' }}</span>
        </div>
        <form method="POST" action="/citas" class="card-b" id="form-cita">
            @csrf
            <input type="hidden" name="inicio_registro" value="{{ $inicio }}">
            <div class="grid">
                <div class="field">
                    <label for="dni">DNI</label>
                    <input id="dni" name="dni" value="{{ old('dni') }}" maxlength="8" inputmode="numeric" pattern="[0-9]{8}"
                           autocomplete="off" placeholder="8 dígitos" required @error('dni') aria-invalid="true" @enderror>
                    @error('dni') <div class="msg">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="nombres">Nombres y apellidos</label>
                    <input id="nombres" name="nombres" value="{{ old('nombres') }}" autocomplete="off" placeholder="Nombre completo del usuario"
                           required @error('nombres') aria-invalid="true" @enderror>
                    @error('nombres') <div class="msg">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="telefono">Teléfono <span class="opt">(opcional)</span></label>
                    <input id="telefono" name="telefono" value="{{ old('telefono') }}" maxlength="15" inputmode="tel" autocomplete="off"
                           placeholder="9XXXXXXXX" @error('telefono') aria-invalid="true" @enderror>
                    @error('telefono') <div class="msg">{{ $message }}</div> @enderror
                </div>
                <div class="field span-2">
                    <label for="cupo_id">Cupo disponible</label>
                    <select id="cupo_id" name="cupo_id" required @error('cupo_id') aria-invalid="true" @enderror>
                        @foreach($cupos->groupBy('fecha') as $fecha => $grupo)
                            <optgroup label="{{ \Carbon\Carbon::parse($fecha)->translatedFormat('l d \d\e F') }}">
                                @foreach($grupo as $c)
                                    <option value="{{ $c->id }}" @selected((string) old('cupo_id') === (string) $c->id)>
                                        {{ substr($c->hora, 0, 5) }} · {{ $c->profesional->nombres }} ({{ $c->profesional->especialidad->nombre }})
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('cupo_id') <div class="msg">{{ $message }}</div> @enderror
                    @if($cupos->isEmpty()) <div class="msg">No hay cupos disponibles. Registre nuevos cupos en la sección Cupos.</div> @endif
                </div>
                <div class="field">
                    <label for="canal">Canal de la solicitud</label>
                    <select id="canal" name="canal" required>
                        <option value="presencial" @selected(old('canal', 'presencial') === 'presencial')>Presencial</option>
                        <option value="telefonico" @selected(old('canal') === 'telefonico')>Telefónico</option>
                    </select>
                </div>
                <div class="field span-2">
                    <label for="consentimiento" style="display:flex;gap:8px;align-items:flex-start;font-weight:400">
                        <input type="checkbox" id="consentimiento" name="consentimiento" value="1" @checked(old('consentimiento')) style="width:auto;height:auto;margin-top:3px">
                        <span>El usuario acepta el tratamiento de sus datos personales para gestionar su cita (Ley N.° 29733). Obligatorio si es su primera cita.</span>
                    </label>
                </div>
            </div>
            <div class="actions">
                <button type="submit" class="btn" id="btn-reg" @if($cupos->isEmpty()) disabled @endif>Registrar cita</button>
                <span class="help">El sistema valida duplicados y cruces de agenda al registrar.</span>
            </div>
        </form>
    </section>

    <section class="card" aria-labelledby="t-ult">
        <div class="card-h">
            <h2 id="t-ult">Últimas citas</h2>
            <span class="pill">{{ count($citas) }}</span>
        </div>
        <div class="tw">
            <table>
                <thead>
                    <tr><th>Código</th><th>Paciente</th><th>Fecha y hora</th><th>Profesional</th><th>Canal</th><th>Estado</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                @forelse($citas as $c)
                    <tr>
                        <td class="code">{{ $c->codigo }}</td>
                        <td class="pac"><b>{{ $c->paciente->nombres }}</b><small>DNI {{ $c->paciente->dni }}</small></td>
                        <td>{{ \Carbon\Carbon::parse($c->cupo->fecha)->translatedFormat('D d M') }}<div class="sub">{{ substr($c->cupo->hora, 0, 5) }}</div></td>
                        <td>{{ $c->cupo->profesional->nombres }}</td>
                        <td>{{ $c->canal }}</td>
                        <td>
                            <span class="st st-{{ $c->estado }}">{{ $c->estado }}</span>
                        </td>
                        <td>
                            @if(in_array($c->estado, ['programada','confirmada']))
                                <div class="acts">
                                @foreach(['confirmada' => 'Confirmar', 'cancelada' => 'Cancelar'] as $valor => $texto)
                                    @continue($valor === $c->estado)
                                    <form method="POST" action="/citas/{{ $c->id }}/estado"
                                        @if($valor === 'cancelada') data-confirm="¿Cancelar la cita {{ $c->codigo }}?" @endif>
                                        @csrf
                                        <input type="hidden" name="estado" value="{{ $valor }}">
                                        <button type="submit" class="btn-sm {{ $valor === 'cancelada' ? 'danger' : '' }}">{{ $texto }}</button>
                                    </form>
                                @endforeach
                                </div>
                            @else
                                <span class="sub">Sin acciones</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Aún no hay citas registradas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>

<script>
    (function () {
        // DNI y teléfono: solo dígitos
        document.querySelectorAll('#dni, #telefono').forEach(function (el) {
            el.addEventListener('input', function () { el.value = el.value.replace(/\D+/g, ''); });
        });
        // Evita envíos dobles al registrar
        var form = document.getElementById('form-cita'), btn = document.getElementById('btn-reg');
        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) { return; }
            if (btn.disabled) { e.preventDefault(); return; }
            btn.disabled = true; btn.textContent = 'Registrando…';
        });
        // Confirmación antes de cancelar o marcar ausente
        document.querySelectorAll('form[data-confirm]').forEach(function (f) {
            f.addEventListener('submit', function (e) { if (!confirm(f.dataset.confirm)) { e.preventDefault(); } });
        });
    })();
</script>
</body>
</html>


