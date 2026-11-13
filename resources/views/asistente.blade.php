
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Asistente virtual | Atención al paciente</title>

    <style>
        :root {
            --primary: #0e6b74;
            --primary-dark: #09545c;
            --primary-light: #e8f3f3;
            --background: #f4f8f8;
            --surface: #ffffff;
            --text: #203238;
            --muted: #748589;
            --border: #e2ebec;
            --bot: #f0f5f5;
            --success: #29966e;
            --shadow: 0 15px 45px rgba(26, 61, 67, .08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--text);
            background: var(--background);
        }

        button, input {
            font: inherit;
        }

        /* ENCABEZADO PÚBLICO */

        .public-header {
            min-height: 76px;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: var(--primary);
            color: white;
            font-size: 25px;
            font-weight: 700;
        }

        .brand-title {
            font-size: 15px;
            font-weight: 750;
            letter-spacing: -.3px;
        }

        .brand-subtitle {
            display: block;
            margin-top: 3px;
            font-size: 11px;
            color: var(--muted);
        }

        .header-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 12px;
        }

        .header-dot {
            width: 8px;
            height: 8px;
            background: var(--success);
            border-radius: 50%;
        }

        /* CONTENIDO PRINCIPAL */

        .main {
            width: min(1180px, 92%);
            min-height: calc(100vh - 76px);
            margin: auto;
            padding: 45px 0;
            display: grid;
            grid-template-columns: .85fr 1.15fr;
            align-items: center;
            gap: 45px;
        }

        /* PRESENTACIÓN */

        .intro {
            padding: 20px 0;
        }

        .intro-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border-radius: 30px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .intro h1 {
            margin: 22px 0 15px;
            max-width: 450px;
            font-size: clamp(30px, 4vw, 43px);
            line-height: 1.17;
            letter-spacing: -1.4px;
            color: #1b383e;
        }

        .intro-description {
            max-width: 430px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .intro-divider {
            width: 55px;
            height: 4px;
            margin: 25px 0;
            background: var(--primary);
            border-radius: 10px;
        }

        .help-title {
            margin-bottom: 17px;
            font-size: 13px;
            font-weight: 750;
        }

        .help-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .help-item {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .help-icon {
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--primary);
            font-size: 17px;
        }

        .help-text strong {
            display: block;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .help-text span {
            font-size: 11px;
            color: var(--muted);
        }

        .intro-note {
            max-width: 400px;
            margin-top: 32px;
            padding: 13px 15px;
            background: #edf5f4;
            border-left: 3px solid var(--primary);
            border-radius: 5px 10px 10px 5px;
            color: #527075;
            font-size: 11px;
            line-height: 1.7;
        }

        /* PANEL DEL CHAT */

        .chat-panel {
            height: min(700px, calc(100vh - 130px));
            min-height: 540px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 19px;
            box-shadow: var(--shadow);
        }

        .chat-header {
            min-height: 85px;
            padding: 17px 21px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid var(--border);
        }

        .chat-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chat-avatar {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            background: var(--primary-light);
            border-radius: 14px;
            color: var(--primary);
            font-size: 23px;
        }

        .chat-name {
            margin: 0;
            font-size: 14px;
            font-weight: 750;
        }

        .chat-status {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
        }

        .chat-status span {
            width: 7px;
            height: 7px;
            background: var(--success);
            border-radius: 50%;
        }

        .new-chat {
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            color: var(--primary);
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .new-chat:hover {
            background: var(--primary-light);
            border-color: #b9d8d9;
        }

        /* MENSAJES */

        .chat-messages {
            flex: 1;
            min-height: 0;
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            overflow-y: auto;
            background: #fbfdfd;
            scroll-behavior: smooth;
        }

        .message {
            max-width: 85%;
            padding: 12px 15px;
            font-size: 12.5px;
            line-height: 1.7;
            white-space: pre-line;
            overflow-wrap: anywhere;
            animation: appear .2s ease;
        }

        .bot {
            align-self: flex-start;
            color: #34494e;
            background: var(--bot);
            border: 1px solid #e6eeee;
            border-radius: 5px 14px 14px 14px;
        }

        .yo {
            align-self: flex-end;
            color: white;
            background: var(--primary);
            border-radius: 14px 5px 14px 14px;
        }

        /* OPCIONES DINÁMICAS */

        .options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            max-width: 90%;
            align-self: flex-start;
            animation: appear .2s ease;
        }

        .options button {
            padding: 9px 13px;
            border: 1px solid #b9d8d9;
            border-radius: 20px;
            background: white;
            color: var(--primary);
            font-size: 11px;
            font-weight: 650;
            cursor: pointer;
            transition: .2s;
        }

        .options button:hover {
            color: white;
            background: var(--primary);
            border-color: var(--primary);
        }

        .options button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        /* INDICADOR DE ESCRITURA */

        .typing {
            display: flex;
            align-self: flex-start;
            gap: 5px;
            padding: 13px 15px;
            background: var(--bot);
            border-radius: 12px;
        }

        .typing span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #7d9b9e;
            animation: bounce 1s infinite;
        }

        .typing span:nth-child(2) {
            animation-delay: .15s;
        }

        .typing span:nth-child(3) {
            animation-delay: .3s;
        }

        /* CAMPO DE MENSAJE */

        .composer {
            padding: 15px 19px 12px;
            background: white;
            border-top: 1px solid var(--border);
        }

        .input-box {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 6px 5px 12px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: #f8fbfb;
            transition: .2s;
        }

        .input-box:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(14, 107, 116, .08);
        }

        .input-box input {
            flex: 1;
            min-width: 0;
            padding: 11px 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--text);
            font-size: 12px;
        }

        .input-box input::placeholder {
            color: #9ba9ac;
        }

        .send-button {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border: 0;
            border-radius: 9px;
            background: var(--primary);
            color: white;
            font-size: 18px;
            cursor: pointer;
            transition: .2s;
        }

        .send-button:hover {
            background: var(--primary-dark);
        }

        .send-button:disabled,
        .new-chat:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .composer-footer {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            padding: 9px 2px 0;
            color: var(--muted);
            font-size: 10px;
        }

        .error-message {
            color: #a33b32;
            background: #fff1f0;
            border-color: #ffd5d1;
        }

        /* PIE DE PÁGINA */

        .public-footer {
            padding: 17px;
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            border-top: 1px solid var(--border);
            background: white;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounce {
            0%, 60%, 100% {
                transform: translateY(0);
            }
            30% {
                transform: translateY(-5px);
            }
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .main {
                grid-template-columns: 1fr;
                gap: 20px;
                width: min(680px, 92%);
                padding: 30px 0;
            }

            .intro {
                padding: 5px 0;
            }

            .intro h1 {
                max-width: 600px;
                font-size: 32px;
            }

            .intro-description {
                max-width: 600px;
            }

            .help-list {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .intro-note {
                margin-top: 20px;
            }

            .chat-panel {
                height: 650px;
                min-height: 500px;
            }
        }

        @media (max-width: 550px) {
            .public-header {
                min-height: 65px;
                padding: 0 16px;
            }

            .brand-icon {
                width: 38px;
                height: 38px;
            }

            .header-label {
                font-size: 0;
            }

            .main {
                width: 100%;
                padding: 22px 13px;
                gap: 20px;
            }

            .intro {
                padding: 5px 5px;
            }

            .intro h1 {
                font-size: 28px;
            }

            .intro-description {
                font-size: 12px;
            }

            .help-list {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .help-item:nth-child(n+3) {
                display: none;
            }

            .intro-note {
                font-size: 10px;
            }

            .chat-panel {
                height: 590px;
                min-height: 480px;
                border-radius: 14px;
            }

            .chat-header {
                padding: 13px;
            }

            .chat-avatar {
                width: 40px;
                height: 40px;
            }

            .new-chat {
                padding: 8px 9px;
                font-size: 10px;
            }

            .chat-messages {
                padding: 15px 12px;
            }

            .message {
                max-width: 91%;
                font-size: 12px;
            }

            .composer {
                padding: 12px;
            }

            .composer-footer {
                font-size: 9px;
            }

            .public-footer {
                font-size: 9px;
            }
        }
    </style>
</head>

<body>

    <!-- ENCABEZADO PÚBLICO -->
    <header class="public-header">
        <div class="brand">
            <div class="brand-icon">+</div>

            <div>
                <div class="brand-title">Atención al paciente</div>
                <span class="brand-subtitle">Servicio de citas en línea</span>
            </div>
        </div>

        <div class="header-label">
            <span class="header-dot"></span>
            Asistencia virtual
        </div>
    </header>

    <main class="main">

        <!-- PRESENTACIÓN DEL SERVICIO -->
        <section class="intro">

            <div class="intro-label">
                <span>✦</span>
                ATENCIÓN DIGITAL
            </div>

            <h1>Estamos aquí para ayudarte.</h1>

            <p class="intro-description">
                Bienvenido a nuestro servicio de atención virtual.
                A través de este asistente podrás recibir orientación
                y realizar consultas relacionadas con la gestión de tus citas.
            </p>

            <div class="intro-divider"></div>

            <div class="help-title">
                ¿En qué puede ayudarte el asistente?
            </div>

            <div class="help-list">

                <div class="help-item">
                    <div class="help-icon">▣</div>
                    <div class="help-text">
                        <strong>Solicitar una cita</strong>
                        <span>Recibe orientación para gestionar tu cita.</span>
                    </div>
                </div>

                <div class="help-item">
                    <div class="help-icon">⌕</div>
                    <div class="help-text">
                        <strong>Consultar información</strong>
                        <span>Resuelve tus dudas sobre el servicio.</span>
                    </div>
                </div>

                <div class="help-item">
                    <div class="help-icon">◷</div>
                    <div class="help-text">
                        <strong>Consultar tus citas</strong>
                        <span>Obtén orientación sobre tus citas registradas.</span>
                    </div>
                </div>

                <div class="help-item">
                    <div class="help-icon">♡</div>
                    <div class="help-text">
                        <strong>Recibir asistencia</strong>
                        <span>Interactúa con el asistente paso a paso.</span>
                    </div>
                </div>

            </div>

            <div class="intro-note">
                <strong>Importante:</strong> Escribe tus consultas de forma
                clara para que el asistente pueda orientarte correctamente.
            </div>

        </section>

        <!-- CHAT -->
        <section class="chat-panel">

            <div class="chat-header">

                <div class="chat-profile">
                    <div class="chat-avatar">✦</div>

                    <div>
                        <h2 class="chat-name">Asistente virtual</h2>

                        <div class="chat-status">
                            <span></span>
                            Atención automatizada
                        </div>
                    </div>
                </div>

                <button type="button" class="new-chat" id="nuevo">
                    ↻ Nueva conversación
                </button>

            </div>

            <div
                class="chat-messages"
                id="chat"
                aria-live="polite"
                aria-label="Conversación con el asistente"
            ></div>

            <div class="composer">

                <form id="f" autocomplete="off">

                    <div class="input-box">

                        <input
                            type="text"
                            id="txt"
                            maxlength="500"
                            placeholder="Escribe tu mensaje..."
                            autocomplete="off"
                            required
                        >

                        <button
                            type="submit"
                            class="send-button"
                            id="send"
                            aria-label="Enviar mensaje"
                        >
                            ➤
                        </button>

                    </div>

                </form>

                <div class="composer-footer">
                    <span>Presiona Enter para enviar</span>
                    <span>Máximo 500 caracteres</span>
                </div>

            </div>

        </section>

    </main>

    <footer class="public-footer">
        Servicio de atención virtual · Gestión de citas
    </footer>

    <script>
        // ELEMENTOS DEL CHAT
        const chat = document.getElementById('chat');
        const token = document.querySelector('meta[name="csrf-token"]').content;
        const txt = document.getElementById('txt');
        const send = document.getElementById('send');
        const nuevo = document.getElementById('nuevo');
        const formulario = document.getElementById('f');

        let enviando = false;

        // AGREGAR MENSAJES
        function agregarMensaje(tipo, texto) {
            const mensaje = document.createElement('div');

            mensaje.className = `message ${tipo}`;
            mensaje.textContent = texto;

            chat.appendChild(mensaje);
            desplazarChat();

            return mensaje;
        }

        // DESPLAZAR CHAT AL ÚLTIMO MENSAJE
        function desplazarChat() {
            chat.scrollTop = chat.scrollHeight;
        }

        // INDICADOR DE ESCRITURA
        function mostrarEscribiendo() {
            const indicador = document.createElement('div');

            indicador.className = 'typing';
            indicador.id = 'typing';

            for (let i = 0; i < 3; i++) {
                const punto = document.createElement('span');
                indicador.appendChild(punto);
            }

            chat.appendChild(indicador);
            desplazarChat();
        }

        function ocultarEscribiendo() {
            document.getElementById('typing')?.remove();
        }

        // BLOQUEAR O HABILITAR CONTROLES
        function cambiarEstado(estado) {
            enviando = estado;
            txt.disabled = estado;
            send.disabled = estado;
            nuevo.disabled = estado;
        }

        // MOSTRAR OPCIONES DEL ASISTENTE
        function mostrarOpciones(opciones) {
            if (!Array.isArray(opciones) || opciones.length === 0) {
                return;
            }

            const contenedor = document.createElement('div');
            contenedor.className = 'options';

            opciones.forEach(opcion => {
                const boton = document.createElement('button');

                boton.type = 'button';
                boton.textContent = opcion;

                boton.addEventListener('click', () => {
                    enviar(opcion, 'boton');
                });

                contenedor.appendChild(boton);
            });

            chat.appendChild(contenedor);
            desplazarChat();
        }

        // ENVIAR MENSAJE AL BACKEND
        async function enviar(mensaje, origen, mostrar = true, reiniciar = false) {

            if (enviando) return;

            cambiarEstado(true);

            if (mostrar) {
                agregarMensaje('yo', mensaje);
            }

            // Eliminar opciones anteriores
            document.querySelectorAll('.options').forEach(op => op.remove());

            mostrarEscribiendo();

            try {

                const respuesta = await fetch('/asistente', {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },

                    body: JSON.stringify({
                        mensaje: mensaje,
                        origen: origen,
                        reiniciar: reiniciar
                    })
                });

                ocultarEscribiendo();

                if (respuesta.status === 429) {
                    agregarMensaje(
                        'bot error-message',
                        'Demasiados mensajes. Espere un momento e intente de nuevo.'
                    );
                    return;
                }

                if (!respuesta.ok) {
                    agregarMensaje(
                        'bot error-message',
                        'Ocurrió un error al procesar tu solicitud. Intenta nuevamente.'
                    );
                    return;
                }

                const datos = await respuesta.json();

                agregarMensaje('bot', datos.respuesta);

                mostrarOpciones(datos.opciones);

            } catch (error) {

                ocultarEscribiendo();

                agregarMensaje(
                    'bot error-message',
                    'No se pudo conectar con el servidor. Verifica tu conexión e intenta nuevamente.'
                );

            } finally {

                cambiarEstado(false);
                txt.focus();

            }
        }

        // ENVÍO MEDIANTE FORMULARIO
        formulario.addEventListener('submit', function(event) {

            event.preventDefault();

            const mensaje = txt.value.trim();

            if (!mensaje || enviando) return;

            txt.value = '';

            enviar(mensaje, 'texto');

        });

        // INICIAR NUEVA CONVERSACIÓN
        nuevo.addEventListener('click', function() {

            if (enviando) return;

            chat.innerHTML = '';

            enviar('hola', 'boton', false, true);

        });

        // INICIAR CONVERSACIÓN AUTOMÁTICAMENTE
        enviar('hola', 'boton', false, true);

    </script>

</body>
</html>
