{{--
    resources/views/cupos/index.blade.php
    Gestión de cupos (RF-18 · RF-08 · HU-09)
    Conserva rutas, campos y variables originales:
    $profesionales, $cupos (paginado), old(), session('ok'), $errors, auth()->user()->rol
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cupos · Panel de admisión</title>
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
        .topbar{background:var(--surface);border-bottom:1px solid var(--border);position:sticky;top:0;z-index:10}
        .topbar-in{max-width:1180px;margin:0 auto;padding:0 24px;height:60px;display:flex;align-items:center;gap:28px}
        .brand{display:flex;align-items:center;gap:10px;font-weight:600;text-decoration:none}
        .mark{width:26px;height:26px;border-radius:7px;background:var(--accent);position:relative;display:inline-block}
        .mark::after{content:"";position:absolute;inset:7px;border:2px solid var(--on-accent);border-radius:50%}
        .nav{display:flex;gap:4px;height:100%}
        .nav a{display:flex;align-items:center;padding:0 14px;text-decoration:none;color:var(--muted);font-weight:500;border-bottom:2px solid transparent;margin-bottom:-1px}
        .nav a:hover{color:var(--text)}.nav a.on{color:var(--accent);border-bottom-color:var(--accent)}
        .user{margin-left:auto;display:flex;align-items:center;gap:12px}
        .avatar{width:32px;height:32px;border-radius:50%;background:var(--accent-soft);color:var(--accent);display:grid;place-items:center;font-weight:600;font-size:13px}
        .who{line-height:1.2;text-align:right}.who b{display:block;font-weight:600}.who small{color:var(--muted);font-size:12px;text-transform:capitalize}
        .page{max-width:1180px;margin:0 auto;padding:28px 24px 48px}
        .head{margin-bottom:20px}h1{margin:0;font-size:22px;font-weight:600;letter-spacing:-.01em}.lead{margin:4px 0 0;color:var(--muted)}
        .card{background:var(--surface);border:1px solid var(--border);border-radius:14px;box-shadow:var(--shadow);margin-bottom:20px;overflow:hidden}
        .card-h{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border)}
        .card-h h2{margin:0;font-size:15px;font-weight:600}
        .pill{font-size:12px;font-weight:600;color:var(--accent);background:var(--accent-soft);padding:3px 10px;border-radius:20px}
        .card-b{padding:20px}
        .alert{display:flex;gap:10px;padding:11px 14px;border-radius:10px;margin-bottom:16px;font-weight:500}
        .alert svg{flex:none;margin-top:2px}.alert ul{margin:0;padding-left:18px}
        .alert-ok{background:var(--ok-bg);color:var(--ok)}.alert-err{background:var(--danger-bg);color:var(--danger)}
        .grid{display:grid;grid-template-columns:2fr 1.2fr 1fr 1fr 1fr;gap:16px}
        .field label{display:block;font-size:12.5px;font-weight:600;margin-bottom:6px}
        input,select{width:100%;height:42px;padding:0 12px;font:inherit;color:var(--text);background:var(--bg);border:1px solid var(--border);border-radius:9px;transition:border-color .15s,box-shadow .15s}
        input:hover,select:hover{border-color:var(--muted)}
        input:focus,select:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px var(--accent-soft)}
        input[aria-invalid=true],select[aria-invalid=true]{border-color:var(--danger)}
        .msg{margin-top:5px;font-size:12.5px;color:var(--danger);font-weight:500}
        .actions{display:flex;align-items:center;gap:14px;margin-top:20px;flex-wrap:wrap}
        .preview{font-size:13px;color:var(--muted)}.preview b{color:var(--text)}.preview.bad{color:var(--danger)}
        .btn{height:42px;padding:0 20px;border:0;border-radius:9px;background:var(--accent);color:var(--on-accent);font:inherit;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:background .15s}
        .btn:hover{background:var(--accent-hover)}.btn[disabled]{opacity:.6;cursor:not-allowed}
        .btn-out{height:34px;padding:0 12px;background:none;color:var(--muted);border:1px solid var(--border);font-weight:500}
        .btn-out:hover{background:var(--accent-soft);color:var(--accent);border-color:var(--accent)}
        button:focus-visible,a:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
        .tw{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:760px}
        th{padding:11px 16px;text-align:left;font-size:11.5px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);background:var(--row);border-bottom:1px solid var(--border);white-space:nowrap}
        td{padding:12px 16px;border-bottom:1px solid var(--border);vertical-align:middle}
        tbody tr:last-child td{border-bottom:0}tbody tr:hover{background:var(--row)}
        .num{font-variant-numeric:tabular-nums;font-weight:500}.sub{color:var(--muted);font-size:12.5px}
        .st{display:inline-block;font-size:11.5px;font-weight:600;padding:2px 9px;border-radius:20px;text-transform:capitalize;background:var(--accent-soft);color:var(--accent)}
        .st-libre{background:var(--ok-bg);color:var(--ok)}.st-bloqueado{background:var(--warn-bg);color:var(--warn)}
        .btn-sm{height:30px;padding:0 11px;font-size:12.5px;font-weight:500;border-radius:7px;border:1px solid var(--border);background:var(--surface);color:var(--text);cursor:pointer}
        .btn-sm.danger:hover{border-color:var(--danger);color:var(--danger);background:var(--danger-bg)}
        .empty{padding:36px 20px;text-align:center;color:var(--muted)}
        .pager{display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-top:1px solid var(--border);color:var(--muted);font-size:13px}
        .pager a,.pager span.dis{display:inline-flex;align-items:center;height:32px;padding:0 12px;border:1px solid var(--border);border-radius:8px;text-decoration:none;margin-left:6px;color:var(--text);font-weight:500}
        .pager a:hover{border-color:var(--accent);color:var(--accent)}.pager span.dis{color:var(--muted);opacity:.55}
        @media (max-width:900px){.grid{grid-template-columns:1fr 1fr}.topbar-in{padding:0 14px;gap:14px}.who{display:none}.page{padding:20px 14px 40px}}
        @media (max-width:520px){.grid{grid-template-columns:1fr}}
        @media (prefers-reduced-motion:reduce){*{transition:none!important}}
    </style>
</head>
<body>
@php
    $user = auth()->user();
    $paginado = $cupos instanceof \Illuminate\Pagination\LengthAwarePaginator;
@endphp


<header class="topbar">
    <div class="topbar-in">
        <a class="brand" href="/citas"><span class="mark" aria-hidden="true"></span>Gestión de citas</a>
        <nav class="nav" aria-label="Principal">
            <a href="/cupos" class="{{ request()->is('cupos*') ? 'on' : '' }}" @if(request()->is('cupos*')) aria-current="page" @endif>Cupos</a>
            <a href="/citas" class="{{ request()->is('citas*') ? 'on' : '' }}">Citas</a>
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
        <h1>Gestión de cupos</h1>
        <p class="lead">Defina la oferta de horarios de cada profesional. Los cupos libres son los que se ofrecen a los usuarios.</p>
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


    <section class="card" aria-labelledby="t-crear">
        <div class="card-h"><h2 id="t-crear">Crear cupos por rango</h2></div>
        <form method="POST" action="/cupos" class="card-b" id="form-cupos">
            @csrf
            <div class="grid">
                <div class="field">
                    <label for="profesional_id">Profesional</label>
                    <select id="profesional_id" name="profesional_id" required @error('profesional_id') aria-invalid="true" @enderror>
                        @foreach($profesionales->groupBy(fn($p) => $p->especialidad->nombre) as $esp => $grupo)
                            <optgroup label="{{ $esp }}">
                                @foreach($grupo as $p)
                                    <option value="{{ $p->id }}" @selected((string) old('profesional_id') === (string) $p->id)>{{ $p->nombres }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('profesional_id') <div class="msg">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="fecha">Fecha</label>
                    <input type="date" id="fecha" name="fecha" value="{{ old('fecha') }}" min="{{ now()->toDateString() }}" required @error('fecha') aria-invalid="true" @enderror>
                    @error('fecha') <div class="msg">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="hora_inicio">Desde</label>
                    <input type="time" id="hora_inicio" name="hora_inicio" value="{{ old('hora_inicio', '08:00') }}" required @error('hora_inicio') aria-invalid="true" @enderror>
                    @error('hora_inicio') <div class="msg">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="hora_fin">Hasta</label>
                    <input type="time" id="hora_fin" name="hora_fin" value="{{ old('hora_fin', '12:00') }}" required @error('hora_fin') aria-invalid="true" @enderror>
                    @error('hora_fin') <div class="msg">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="intervalo">Intervalo</label>
                    <select id="intervalo" name="intervalo" @error('intervalo') aria-invalid="true" @enderror>
                        @foreach([15, 20, 30, 60] as $min)
                            <option value="{{ $min }}" @selected((int) old('intervalo', 30) === $min)>{{ $min }} min</option>
                        @endforeach
                    </select>
                    @error('intervalo') <div class="msg">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="actions">
                <button type="submit" class="btn" id="btn-crear">Crear cupos</button>
                <span class="preview" id="preview" aria-live="polite"></span>
            </div>
        </form>
    </section>


    <section class="card" aria-labelledby="t-prox">
        <div class="card-h">
            <h2 id="t-prox">Próximos cupos</h2>
            @if($paginado)<span class="pill">{{ $cupos->total() }} en total</span>@endif
        </div>
        <div class="tw">
            <table>
                <thead>
                    <tr><th>Fecha</th><th>Hora</th><th>Profesional</th><th>Especialidad</th><th>Estado</th><th><span class="sr-only" style="position:absolute;left:-9999px">Acciones</span></th></tr>
                </thead>
                <tbody>
                @forelse($cupos as $c)
                    <tr>
                        <td class="num">{{ \Carbon\Carbon::parse($c->fecha)->translatedFormat('D d M Y') }}</td>
                        <td class="num">{{ substr($c->hora, 0, 5) }}</td>
                        <td>{{ $c->profesional->nombres }}</td>
                        <td class="sub">{{ $c->profesional->especialidad->nombre }}</td>
                        <td><span class="st st-{{ $c->estado }}">{{ $c->estado }}</span></td>
                        <td style="text-align:right">
                            @if($c->estado === 'libre')
                                <form method="POST" action="/cupos/{{ $c->id }}" style="margin:0"
                                      data-confirm="¿Eliminar el cupo del {{ \Carbon\Carbon::parse($c->fecha)->format('d/m/Y') }} a las {{ substr($c->hora, 0, 5) }}?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm danger">Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">No hay cupos registrados. Cree el primero con el formulario superior.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($paginado && $cupos->hasPages())
            <div class="pager">
                <span>Página {{ $cupos->currentPage() }} de {{ $cupos->lastPage() }}</span>
                <span>
                    @if($cupos->onFirstPage()) <span class="dis">Anterior</span> @else <a href="{{ $cupos->previousPageUrl() }}" rel="prev">Anterior</a> @endif
                    @if($cupos->hasMorePages()) <a href="{{ $cupos->nextPageUrl() }}" rel="next">Siguiente</a> @else <span class="dis">Siguiente</span> @endif
                </span>
            </div>
        @elseif(! $paginado && method_exists($cupos, 'links'))
            <div class="pager">{{ $cupos->links() }}</div>
        @endif
    </section>
</main>


<script>
    (function () {
        var ini = document.getElementById('hora_inicio'), fin = document.getElementById('hora_fin'),
            itv = document.getElementById('intervalo'), out = document.getElementById('preview'),
            btn = document.getElementById('btn-crear'), form = document.getElementById('form-cupos');


        function min(v) { var p = (v || '').split(':'); return p.length > 1 ? (+p[0]) * 60 + (+p[1]) : NaN; }


        // Vista previa de cupos antes de enviar
        function preview() {
            var a = min(ini.value), b = min(fin.value), s = +itv.value;
            out.classList.remove('bad');
            if (isNaN(a) || isNaN(b)) { out.textContent = ''; btn.disabled = false; return; }
            if (b <= a) { out.textContent = 'La hora final debe ser posterior a la inicial.'; out.classList.add('bad'); btn.disabled = true; return; }
            var n = Math.floor((b - a) / s);
            btn.disabled = n < 1;
            out.innerHTML = n < 1 ? 'El rango no alcanza para un cupo.' : 'Se crearán <b>' + n + '</b> ' + (n === 1 ? 'cupo' : 'cupos') + ' de ' + s + ' min.';
            if (n < 1) { out.classList.add('bad'); }
        }
        [ini, fin, itv].forEach(function (el) { el.addEventListener('input', preview); el.addEventListener('change', preview); });
        preview();


        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) { return; }
            if (btn.disabled) { e.preventDefault(); return; }
            btn.disabled = true; btn.textContent = 'Creando…';
        });
        document.querySelectorAll('form[data-confirm]').forEach(function (f) {
            f.addEventListener('submit', function (e) { if (!confirm(f.dataset.confirm)) { e.preventDefault(); } });
        });
    })();
</script>
</body>
</html>



