# 🏥 Sistema de Gestión de Citas Clínicas

**Prototipo V3 | Proyecto de investigación**

Sistema web desarrollado con Laravel para la gestión y administración de citas en un establecimiento de salud. El proyecto se encuentra en una etapa de desarrollo incremental y constituye la base tecnológica para una futura solución que incorporará un asistente conversacional inteligente.

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![License](https://img.shields.io/badge/Estado-En%20desarrollo-orange)](#estado-del-proyecto)

---

## 📌 Descripción del proyecto

El **Sistema de Gestión de Citas Clínicas** es una aplicación web orientada a facilitar la administración de cupos y citas mediante una plataforma centralizada.

Actualmente incorpora gestión de cupos y citas, autenticación y roles, un **asistente conversacional**, medición de tiempos y exportación de registros.

El desarrollo forma parte de un proyecto de investigación en Ingeniería de Sistemas e Informática, cuyo propósito es evolucionar el prototipo hacia un sistema web con asistente conversacional inteligente, capaz de facilitar las operaciones administrativas relacionadas con la gestión de citas.

La solución futura estará orientada a permitir que los usuarios interactúen mediante lenguaje natural para solicitar, consultar, confirmar, cancelar y reprogramar citas, manteniendo la administración centralizada de la información.

> **Importante:** Esta versión es un prototipo en evolución. Lo listado en «Funcionalidades implementadas» está en el código; lo de «Pendiente» aún no.

## 🎯 Propósito del proyecto

Desarrollar progresivamente una solución web que contribuya a mejorar la gestión de citas en establecimientos de salud, facilitando las operaciones administrativas, optimizando los tiempos de atención y mejorando la calidad del registro de citas.

## 🚀 Funcionalidades implementadas

### 1. Autenticación y roles
- Inicio y cierre de sesión (web) y API con tokens (Laravel Sanctum).
- Control de acceso por rol:

| Rol | Descripción |
|---|---|
| Admisión | Gestión de cupos, citas y derivaciones del asistente. |
| Jefatura | Todo lo de admisión, más reportes y exportación a CSV. |
| Paciente | Usa la API / aplicación y el asistente con su cuenta. |

### 2. Gestión de cupos y citas
- Registro y eliminación de cupos por profesional, fecha e intervalo.
- Registro de citas en ventanilla (canales `presencial` y `telefonico`), confirmación, cancelación y reprogramación.
- Validación de duplicados (mismo paciente, servicio y día) y de cupos ya ocupados.
- Canales válidos de una cita: `presencial`, `telefonico` y `web` (el asistente y la API registran `web`).

### 3. Asistente conversacional (`/asistente`)
- Lenguaje natural para solicitar, consultar, cancelar y reprogramar citas.
- No ofrece orientación clínica (RF-14): responde que solo gestiona citas.
- **Consentimiento (RF-22):** antes de guardar datos personales de un paciente nuevo pide su aceptación (Ley N.° 29733) y deja constancia en `consentimientos`. Si no acepta, no se guarda nada. La API de registro (`POST /api/registro`) exige `consentimiento: true` y el formulario de ventanilla tiene la casilla correspondiente.
- **Registro de conversaciones (RM-02):** cada mensaje se guarda en `mensajes` con intención, paso, tiempo de respuesta y periodo. DNI, códigos de cita, correos, teléfonos y nombres se reemplazan antes de guardar.
- **Derivaciones al personal (RF-15):** cuando el usuario pide hablar con una persona o el asistente no entiende dos veces seguidas, se crea una derivación. El personal la atiende en `/derivaciones` y queda registrado el tiempo de atención.

- **Inteligencia artificial (Google Gemini, opcional):** cuando las reglas no entienden un mensaje o es una pregunta administrativa, el mensaje se envía a Gemini (`app/Services/GeminiService.php`), **ya sin DNI, códigos, correos, teléfonos ni nombres**. Gemini solo clasifica la intención o redacta una respuesta informativa breve basada en `CONTEXTO_CENTRO`; reservar, cancelar y reprogramar siguen en `CitaService`. Si la respuesta contiene algo clínico se descarta, y si no hay clave, falla o tarda más de 8 s, se usa el asistente por reglas. Los mensajes interpretados con IA se marcan en `mensajes.asistido_ia`.

### 4. Reportes y exportación (solo jefatura)
- `/reportes`: citas por estado y canal, reprogramaciones, tiempo de registro, indicadores de la API (meta de respuesta ≤ 200 ms), conversaciones y derivaciones. Se calculan con consultas agregadas en la base de datos.
- Exportación a CSV del período filtrado: `/reportes/exportar/{citas|tramites|mensajes|derivaciones}`. Los CSV no incluyen DNI ni nombres.

### 5. Medición de la investigación
- Etiqueta de periodo con la variable `PERIODO_MEDICION` (`O1` = medición previa, `O2` = posterior).
- Tablas `tramites`, `mensajes`, `derivaciones`, `consentimientos` y `bitacora`.
- La bitácora de la API se guarda después de enviar la respuesta, para no sumar tiempo a lo que mide.

---

## 🔮 Pendiente / en evolución

- Evaluar con usuarios reales el vocabulario del asistente (`config/asistente.php`).
- Pantalla de gestión de pacientes y revocación del consentimiento.
- Mejoras de rendimiento adicionales según las mediciones en producción.

**Delimitación del asistente:** sus funciones están restringidas a procesos administrativos de gestión de citas. No proporciona diagnósticos médicos ni indicaciones clínicas.

> Investigación asociada: *Influencia de un sistema web con asistente conversacional inteligente en la gestión de citas de usuarios de un centro de salud en Huánuco, 2027.*

---

## 🛠️ Tecnologías utilizadas

| Tecnología | Descripción |
|---|---|
| PHP | Lenguaje de programación del backend. |
| Laravel 13 | Framework principal de desarrollo. |
| Blade | Motor de plantillas para las vistas. |
| HTML5 | Estructura de las interfaces. |
| CSS3 | Presentación visual. |
| JavaScript | Interactividad del frontend. |
| Tailwind CSS 4 | Framework de estilos. |
| Vite | Herramienta de compilación frontend. |
| PostgreSQL (Supabase) | Base de datos en producción. |
| SQLite | Base de datos en memoria para las pruebas y para desarrollo local simple. |
| Laravel Sanctum | Autenticación por tokens de la API. |
| Docker + FrankenPHP | Contenedor usado para el despliegue en Vercel. |
| PHPUnit | Framework de pruebas. |
| Composer | Gestión de dependencias PHP. |
| npm | Gestión de dependencias frontend. |

---

## 🏗️ Arquitectura del proyecto

La aplicación utiliza el patrón **Modelo-Vista-Controlador (MVC)** proporcionado por Laravel.

La estructura principal del proyecto es la siguiente:

```text
gestion-citas-clinica/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/      (Web, Api y AsistenteController)
│   │   └── Middleware/       (VerificarRol, RegistrarBitacora)
│   ├── Models/
│   └── Services/             (CitaService, AsistenteService, IntentService)
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── public/
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
│
├── routes/
│   ├── web.php
│   └── api.php
│
├── storage/
├── tests/
│
├── Dockerfile / Caddyfile / vercel.json
├── .env.example
├── artisan
├── composer.json
├── package.json
└── vite.config.js
```

### Organización general

- **Models:** representación y acceso a los datos.
- **Controllers:** procesamiento de las solicitudes y lógica de aplicación.
- **Views:** interfaces desarrolladas con Blade.
- **Routes:** definición de las rutas y accesos del sistema.
- **Migrations:** estructura y evolución de la base de datos.
- **Tests:** pruebas automatizadas.

---

## 💻 Requisitos previos

Para instalar y ejecutar el proyecto se requiere:

- PHP 8.3 o superior.
- Composer.
- Node.js y npm.
- Git.
- Extensiones PHP requeridas por Laravel.
- Un motor de base de datos compatible con la configuración seleccionada.

## ⚙️ Instalación y configuración

### 1. Clonar el repositorio

```bash
git clone https://github.com/val-com-24/gestion-citas-clinica.git
```

### 2. Ingresar al proyecto

```bash
cd gestion-citas-clinica
```

### 3. Instalar dependencias

```bash
composer install
npm install
```

### 4. Configurar las variables de entorno

Crear el archivo `.env` a partir del archivo de ejemplo.

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux / macOS:

```bash
cp .env.example .env
```

### 5. Generar la clave de aplicación

```bash
php artisan key:generate
```

### 6. Configurar la base de datos

**Local con SQLite (simple):**

```env
DB_CONNECTION=sqlite
```

Crear el archivo `database/database.sqlite` si no existe.

**PostgreSQL / Supabase (producción):**

```env
DB_CONNECTION=pgsql
DB_URL="postgresql://USUARIO:CONTRASEÑA@HOST:5432/postgres"
DB_SSLMODE=require
```

> Con Supabase use el *pooler* (`...pooler.supabase.com`); el host directo solo responde por IPv6.

### 7. Ejecutar migraciones y datos iniciales

```bash
php artisan migrate
php artisan db:seed --class=DatosInicialesSeeder
```

El seeder crea usuarios de prueba (`admision@citas.test`, `jefatura@citas.test`, `paciente@citas.test`, contraseña `12345678`), servicios, profesionales y cupos. **Cambie esas contraseñas o elimine esos usuarios antes de usar el sistema con datos reales.**

### 8. Compilar los recursos frontend

```bash
npm run build
```

## ▶️ Ejecución del sistema

Iniciar el servidor de desarrollo:

```bash
php artisan serve
```

En otra terminal, para trabajar con los recursos frontend:

```bash
npm run dev
```

Acceder desde el navegador:

```text
http://127.0.0.1:8000
```

## ☁️ Despliegue en Vercel

El repositorio incluye `Dockerfile`, `Caddyfile` y `vercel.json` (runtime `container`). Variables de entorno necesarias en Vercel:

| Variable | Valor |
|---|---|
| `APP_KEY` | resultado de `php artisan key:generate --show` (con el prefijo `base64:`) |
| `APP_ENV` / `APP_DEBUG` | `production` / `false` |
| `LOG_CHANNEL` | `stderr` |
| `SESSION_DRIVER` / `CACHE_STORE` / `QUEUE_CONNECTION` | `cookie` / `array` / `sync` |
| `DB_CONNECTION`, `DB_URL`, `DB_SSLMODE` | `pgsql`, URL del pooler de Supabase, `require` |
| `PERIODO_MEDICION` | `O1` u `O2` |
| `GEMINI_API_KEY` | (opcional) clave de Google AI Studio; sin ella el asistente usa solo reglas |
| `GEMINI_MODEL` | (opcional) modelo, por defecto `gemini-2.5-flash` |
| `CONTEXTO_CENTRO` | (opcional) horarios, requisitos y dirección reales que Gemini puede citar |
| `ASISTENTE_IA` | (opcional) `false` apaga el uso de Gemini |

Las migraciones y el seeder se ejecutan una vez desde la computadora local apuntando a la base de Supabase. Para reducir la latencia, configure la región de las funciones de Vercel cerca de la región de la base de datos.

## 🧪 Pruebas

Para ejecutar las pruebas automatizadas:

```bash
php artisan test
```

También se puede utilizar:

```bash
composer test
```

Las pruebas usan SQLite en memoria (definido en `phpunit.xml`, con una `APP_KEY` solo para pruebas), por lo que no tocan la base de datos real. Cubren el flujo del asistente, los trámites y periodos, el consentimiento, el registro de conversaciones, las derivaciones, los reportes y la exportación a CSV.

---

## 📂 Repositorio

Código fuente del proyecto:

[GitHub - gestion-citas-clinica](https://github.com/val-com-24/gestion-citas-clinica)

## 📈 Estado del proyecto

**Versión actual: V3 – Prototipo con asistente conversacional, medición y despliegue en la nube.**

El sistema continuará evolucionando mediante nuevas versiones, incorporando progresivamente las funcionalidades establecidas en los requerimientos de la investigación.

Las futuras actualizaciones contemplarán mejoras en la gestión de citas, automatización de operaciones administrativas, integración del asistente conversacional inteligente y mecanismos para evaluar el desempeño de la solución.

## 👨‍💻 Autores

Proyecto desarrollado en el marco de la formación académica de Ingeniería de Sistemas e Informática.

**Investigación asociada:**

*Influencia de un sistema web con asistente conversacional inteligente en la gestión de citas de usuarios de un centro de salud en Huánuco, 2027.*

---

**Nota:** Este README describe el estado actual del código. Los manuales PDF de la carpeta `docs/` pueden ser anteriores a estos cambios y deben revisarse por separado.