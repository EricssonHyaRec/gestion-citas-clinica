{{--
    resources/views/auth/login.blade.php
    Acceso del personal (RF-20 · RNF-10 · HU-11)
    Mantiene los nombres de campo originales: email, password.
    El campo "remember" es opcional; solo se aplica si el controlador lo usa en Auth::attempt().
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>Ingreso · Panel de admisión</title>
    <style>
        :root {
            --bg: #f4f6f9; --surface: #ffffff; --text: #14233a; --muted: #5d6b82;
            --border: #d5dce7; --accent: #0e6b74; --accent-hover: #0b565d; --accent-soft: #e3f2f3;
            --danger: #b3261e; --danger-bg: #fbe9e7; --ok: #1d7a4d; --ok-bg: #e5f4ec; --warn: #8a5a00; --warn-bg: #fdf1d8;
            --on-accent: #ffffff; --shadow: 0 1px 2px rgba(20,35,58,.06), 0 12px 32px rgba(20,35,58,.08);
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0e1522; --surface: #162033; --text: #e8edf5; --muted: #9aa8bf;
                --border: #2a3a55; --accent: #4cc3cc; --accent-hover: #6fd3da; --accent-soft: #14333a;
                --danger: #ff8b82; --danger-bg: #3a1a18; --ok: #5fcf98; --ok-bg: #12301f; --warn: #f2c15c; --warn-bg: #3a2d10;
                --on-accent: #06242a; --shadow: 0 12px 32px rgba(0,0,0,.4);
            }
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            margin: 0; color: var(--text); background: var(--bg);
            font: 15px/1.5 Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 24px 16px;
            background-image: radial-gradient(900px 420px at 50% -120px, var(--accent-soft), transparent 70%);
        }
        .wrap { width: 100%; max-width: 400px; }
        .brand { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 22px; }
        .mark { width: 34px; height: 34px; border-radius: 9px; background: var(--accent); position: relative; }
        .mark::after { content: ""; position: absolute; inset: 9px; border: 2.5px solid var(--on-accent); border-radius: 50%; }
        .brand-name { font-weight: 600; font-size: 16px; line-height: 1.2; }
        .brand-name small { display: block; font-weight: 400; font-size: 12px; color: var(--muted); }
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 30px 28px 26px; box-shadow: var(--shadow); }
        h1 { margin: 0 0 4px; font-size: 21px; font-weight: 600; letter-spacing: -.01em; }
        .lead { margin: 0 0 22px; color: var(--muted); font-size: 14px; }
        .alert { display: flex; gap: 10px; padding: 10px 12px; border-radius: 9px; font-size: 13.5px; font-weight: 500; margin-bottom: 16px; }
        .alert svg { flex: none; margin-top: 2px; }
        .alert-error { background: var(--danger-bg); color: var(--danger); }
        .alert-ok { background: var(--ok-bg); color: var(--ok); }
        .field { margin-bottom: 16px; }
        label.lbl { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        .control { position: relative; }
        .control > svg.ico { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; }
        input[type="email"], input[type="password"], input[type="text"] {
            width: 100%; height: 44px; padding: 0 42px 0 40px; font: inherit; color: var(--text);
            background: var(--bg); border: 1px solid var(--border); border-radius: 9px; transition: border-color .15s, box-shadow .15s;
        }
        input::placeholder { color: var(--muted); opacity: .7; }
        input:hover { border-color: var(--muted); }
        input:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-soft); }
        input[aria-invalid="true"] { border-color: var(--danger); }
        .toggle { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); width: 34px; height: 34px; display: grid; place-items: center; border: 0; background: none; color: var(--muted); border-radius: 7px; cursor: pointer; }
        .toggle:hover { color: var(--text); background: var(--accent-soft); }
        .toggle:focus-visible, .btn:focus-visible, .check input:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .hint { margin-top: 6px; font-size: 12.5px; }
        .hint.err { color: var(--danger); font-weight: 500; }
        .hint.warn { color: var(--warn); background: var(--warn-bg); padding: 4px 9px; border-radius: 6px; display: none; }
        .row { display: flex; align-items: center; justify-content: space-between; margin: 2px 0 20px; font-size: 13.5px; }
        .check { display: flex; align-items: center; gap: 8px; color: var(--muted); cursor: pointer; }
        .check input { width: 16px; height: 16px; accent-color: var(--accent); margin: 0; }
        .row a { color: var(--accent); text-decoration: none; font-weight: 500; }
        .row a:hover { text-decoration: underline; }
        .btn { width: 100%; height: 46px; border: 0; border-radius: 9px; background: var(--accent); color: var(--on-accent); font: inherit; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: background .15s; }
        .btn:hover { background: var(--accent-hover); }
        .btn[disabled] { opacity: .75; cursor: progress; }
        .spin { width: 16px; height: 16px; border: 2px solid currentColor; border-right-color: transparent; border-radius: 50%; animation: r .7s linear infinite; display: none; }
        .btn[disabled] .spin { display: inline-block; }
        @keyframes r { to { transform: rotate(360deg); } }
        .note { margin: 18px 0 0; padding-top: 16px; border-top: 1px solid var(--border); display: flex; gap: 10px; color: var(--muted); font-size: 12.5px; }
        .note svg { flex: none; margin-top: 2px; color: var(--accent); }
        footer { margin-top: 20px; font-size: 12px; color: var(--muted); text-align: center; }
        @media (max-width: 420px) { .card { padding: 24px 20px 22px; } }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; animation-duration: 1.5s !important; } }
    </style>
</head>
<body>
<div class="wrap">
    <div class="brand">
        <span class="mark" aria-hidden="true"></span>
        <span class="brand-name">Gestión de citas<small>Panel de admisión</small></span>
    </div>

    <main class="card">
        <h1>Iniciar sesión</h1>
        <p class="lead">Acceso exclusivo para el personal del establecimiento.</p>

        @if (session('status'))
            <div class="alert alert-ok" role="status">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if ($errors->has('email') || $errors->has('password'))
            <div class="alert alert-error" role="alert" id="login-error">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                <span>{{ $errors->first('email') ?: $errors->first('password') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" id="login-form">
            @csrf

            <div class="field">
                <label class="lbl" for="email">Correo institucional</label>
                <div class="control">
                    <svg class="ico" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           placeholder="nombre@establecimiento.pe" autocomplete="username" autofocus required
                           @error('email') aria-invalid="true" aria-describedby="login-error" @enderror>
                </div>
            </div>

            <div class="field">
                <label class="lbl" for="password">Contraseña</label>
                <div class="control">
                    <svg class="ico" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
                    <input id="password" type="password" name="password" placeholder="Ingrese su contraseña"
                           autocomplete="current-password" required
                           @error('password') aria-invalid="true" aria-describedby="login-error" @enderror>
                    <button type="button" class="toggle" id="toggle-pass" aria-label="Mostrar contraseña" aria-pressed="false">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                <div class="hint warn" id="caps" role="status">Las mayúsculas están activadas.</div>
            </div>

            <div class="row">
                <label class="check"><input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}> Mantener sesión iniciada</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">¿Olvidó su contraseña?</a>
                @endif
            </div>

            <button type="submit" class="btn" id="submit-btn">
                <span class="spin" aria-hidden="true"></span>
                <span id="submit-label">Ingresar</span>
            </button>
        </form>

        <p class="note">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4 6v6c0 4.5 3.2 8 8 9 4.8-1 8-4.5 8-9V6l-8-3z"/><path d="m9 12 2 2 4-4"/></svg>
            <span>Los accesos se registran y los datos personales se tratan conforme a la Ley N.° 29733.</span>
        </p>
    </main>

    <footer>&copy; {{ date('Y') }} Sistema de gestión de citas</footer>
</div>

<script>
    (function () {
        var pass = document.getElementById('password');
        var toggle = document.getElementById('toggle-pass');
        var caps = document.getElementById('caps');
        var form = document.getElementById('login-form');
        var btn = document.getElementById('submit-btn');

        toggle.addEventListener('click', function () {
            var show = pass.type === 'password';
            pass.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', show);
            toggle.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
        });

        function checkCaps(e) {
            caps.style.display = e.getModifierState && e.getModifierState('CapsLock') ? 'block' : 'none';
        }
        pass.addEventListener('keyup', checkCaps);
        pass.addEventListener('keydown', checkCaps);
        pass.addEventListener('blur', function () { caps.style.display = 'none'; });

        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) { return; }
            if (btn.disabled) { e.preventDefault(); return; }
            btn.disabled = true;
            document.getElementById('submit-label').textContent = 'Verificando…';
        });
    })();
</script>
</body>
</html>

