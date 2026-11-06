# 🏥 Sistema de Gestión de Citas para Clínica

Sistema web desarrollado para gestionar y organizar el proceso de atención mediante la administración de cupos y citas, proporcionando herramientas para el personal de admisión y jefatura.

El proyecto busca centralizar las operaciones relacionadas con la programación de citas, facilitar el control de disponibilidad y proporcionar información para el seguimiento administrativo.

---

## 📌 Tabla de contenidos

- [Descripción del proyecto](#-descripción-del-proyecto)
- [Objetivos](#-objetivos)
- [Funcionalidades](#-funcionalidades-principales)
- [Roles del sistema](#-roles-y-permisos)
- [Tecnologías utilizadas](#-tecnologías-utilizadas)
- [Arquitectura del proyecto](#-arquitectura-del-proyecto)
- [Requisitos previos](#-requisitos-previos)
- [Instalación](#-instalación-y-configuración)
- [Configuración de la base de datos](#-configuración-de-la-base-de-datos)
- [Ejecución del sistema](#-ejecución-del-sistema)
- [Pruebas](#-ejecución-de-pruebas)
- [Rutas principales](#-rutas-principales)
- [Seguridad](#-seguridad)
- [Capturas de pantalla](#-capturas-de-pantalla)
- [Mejoras futuras](#-mejoras-futuras)
- [Autor](#-autor)
- [Licencia](#-licencia)

---

## 📖 Descripción del proyecto

El **Sistema de Gestión de Citas para Clínica** es una aplicación web orientada a facilitar la administración de citas y cupos de atención dentro de un establecimiento de salud.

La plataforma permite al personal autorizado gestionar los cupos disponibles, registrar citas, actualizar sus estados y consultar información administrativa mediante módulos diferenciados según los permisos de cada usuario.

Asimismo, incorpora un módulo de asistente y un apartado de reportes destinado al personal de jefatura.

El sistema está desarrollado utilizando Laravel como framework principal, siguiendo una arquitectura web basada en el patrón MVC.

## 🎯 Objetivos

### Objetivo general

Desarrollar un sistema web que facilite la gestión y organización de citas médicas mediante herramientas de administración de cupos, registro de citas y seguimiento de la información.

### Objetivos específicos

- Centralizar la administración de cupos y citas en una plataforma web.
- Facilitar el registro y seguimiento de las citas.
- Permitir la actualización de los estados de las citas.
- Diferenciar las funcionalidades disponibles según el rol del usuario.
- Proporcionar herramientas de consulta y reportes para la gestión administrativa.

---

## 🚀 Funcionalidades principales

### 1. Autenticación de usuarios

- Inicio de sesión mediante credenciales.
- Cierre de sesión.
- Restricción del acceso a los módulos según la autenticación.
- Control de acceso mediante roles.

### 2. Gestión de cupos

- Consulta de los cupos registrados.
- Registro de nuevos cupos.
- Eliminación de cupos existentes.
- Administración de la disponibilidad de atención.

### 3. Gestión de citas

- Consulta de citas registradas.
- Registro de nuevas citas.
- Actualización del estado de las citas.
- Administración de las operaciones relacionadas con la atención.

### 4. Módulo de reportes

- Acceso restringido al personal con rol de jefatura.
- Consulta de información administrativa.
- Visualización de reportes del sistema.

### 5. Módulo de asistente

- Interfaz de acceso al asistente.
- Envío de consultas mediante el módulo correspondiente.
- Procesamiento de solicitudes a través del controlador del asistente.

> Nota: El alcance específico de las respuestas y capacidades del asistente depende de su implementación interna.

---

## 👥 Roles y permisos

El sistema contempla dos roles principales:

| Rol | Permisos |
|---|---|
| **Admisión** | Acceso a la gestión de cupos y citas, además del módulo de asistente. |
| **Jefatura** | Acceso a la gestión de cupos y citas, reportes y módulo de asistente. |

Los permisos se controlan mediante middleware de autenticación y autorización.

---

## 🛠️ Tecnologías utilizadas

Las siguientes tecnologías forman parte de la implementación del proyecto:

| Tecnología | Utilización |
|---|---|
| PHP 8.3+ | Lenguaje de programación del backend |
| Laravel 13 | Framework de desarrollo web |
| Blade | Motor de plantillas |
| HTML5 | Estructura de las interfaces |
| CSS3 | Estilos de la interfaz |
| JavaScript | Interactividad del frontend |
| Tailwind CSS 4 | Diseño y estilos |
| Vite 8 | Compilación de recursos frontend |
| SQLite | Base de datos configurada por defecto |
| PHPUnit 12 | Pruebas automatizadas |
| Composer | Gestión de dependencias PHP |
| npm | Gestión de dependencias frontend |

---

## 🏗️ Arquitectura del proyecto

El sistema utiliza el patrón arquitectónico **Modelo-Vista-Controlador (MVC)** proporcionado por Laravel.

Esta organización permite separar las responsabilidades de acceso a datos, procesamiento de solicitudes y presentación de información.

### Estructura general

```text
gestion-citas-clinica/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── docs/
│
├── public/
│
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── tests/
│
├── .env.example
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
└── vite.config.js
```

### Descripción de los directorios

| Directorio | Responsabilidad |
|---|---|
| `app/` | Contiene la lógica principal de la aplicación, controladores y modelos. |
| `bootstrap/` | Archivos de inicialización del framework. |
| `config/` | Configuraciones generales del sistema. |
| `database/` | Migraciones, seeders y factories de la base de datos. |
| `docs/` | Documentación complementaria del proyecto. |
| `public/` | Punto de entrada y recursos públicos. |
| `resources/` | Vistas Blade, estilos y archivos JavaScript. |
| `routes/` | Definición de las rutas de la aplicación. |
| `storage/` | Archivos generados, registros y almacenamiento interno. |
| `tests/` | Pruebas automatizadas. |

---

## 💻 Requisitos previos

Antes de instalar el proyecto, asegúrate de contar con las siguientes herramientas:

- PHP 8.3 o superior.
- Composer.
- Node.js y npm.
- Git.
- Extensiones PHP requeridas por Laravel y el controlador de base de datos seleccionado.

Se recomienda utilizar Visual Studio Code u otro editor compatible con PHP.

---

## ⚙️ Instalación y configuración

### 1. Clonar el repositorio

```bash
git clone https://github.com/val-com-24/gestion-citas-clinica.git
```

### 2. Ingresar al directorio

```bash
cd gestion-citas-clinica
```

### 3. Instalar dependencias de PHP

```bash
composer install
```

### 4. Instalar dependencias de JavaScript

```bash
npm install
```

### 5. Crear el archivo de configuración

En Linux o macOS:

```bash
cp .env.example .env
```

En Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 6. Generar la clave de aplicación

```bash
php artisan key:generate
```

### 7. Configurar la base de datos

Revisa la sección [Configuración de la base de datos](#-configuración-de-la-base-de-datos).

### 8. Ejecutar las migraciones

```bash
php artisan migrate
```

### 9. Ejecutar los seeders

```bash
php artisan db:seed
```

Este comando ejecuta el seeder principal configurado por el proyecto, que invoca `DatosInicialesSeeder`.

### 10. Compilar los recursos frontend

```bash
npm run build
```

---

## 🗄️ Configuración de la base de datos

El proyecto utiliza SQLite como configuración predeterminada en el archivo `.env.example`.

### Configuración con SQLite

En el archivo `.env`, configura:

```env
DB_CONNECTION=sqlite
```

Asegúrate de que exista el archivo de base de datos:

```text
database/database.sqlite
```

Si no existe, puedes crearlo desde PowerShell:

```powershell
New-Item database/database.sqlite -ItemType File
```

Posteriormente, ejecuta:

```bash
php artisan migrate
```

### Configuración alternativa con MySQL

Si deseas utilizar MySQL, configura las siguientes variables en el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_citas_clinica
DB_USERNAME=root
DB_PASSWORD=
```

Crea previamente la base de datos en tu servidor MySQL y ejecuta las migraciones:

```bash
php artisan migrate
```

> Importante: La configuración de conexión debe coincidir con el motor de base de datos que tengas instalado. No publiques archivos `.env` ni credenciales reales en el repositorio.

---

## ▶️ Ejecución del sistema

Una vez completada la instalación, puedes iniciar el servidor de desarrollo mediante:

```bash
php artisan serve
```

Para trabajar simultáneamente con los recursos frontend durante el desarrollo, abre otra terminal y ejecuta:

```bash
npm run dev
```

Por defecto, Laravel estará disponible en:

```text
http://127.0.0.1:8000
```

La ruta principal redirige al módulo de gestión de cupos. Para acceder al sistema, utiliza una cuenta previamente registrada o creada mediante los datos iniciales del proyecto.

---

## 🧪 Ejecución de pruebas

El proyecto incluye PHPUnit para ejecutar pruebas automatizadas.

Para ejecutar todas las pruebas:

```bash
php artisan test
```

También puedes utilizar:

```bash
composer test
```

Este comando ejecuta las pruebas configuradas en el proyecto.

---

## 🔗 Rutas principales

Las siguientes rutas están definidas en `routes/web.php`:

| Método | Ruta | Descripción | Acceso |
|---|---|---|---|
| GET | `/` | Redirección al módulo de cupos | Público |
| GET | `/login` | Formulario de inicio de sesión | Invitados |
| POST | `/login` | Procesamiento del inicio de sesión | Público |
| POST | `/logout` | Cierre de sesión | Autenticado |
| GET | `/cupos` | Consulta de cupos | Admisión / Jefatura |
| POST | `/cupos` | Registro de cupos | Admisión / Jefatura |
| DELETE | `/cupos/{id}` | Eliminación de cupos | Admisión / Jefatura |
| GET | `/citas` | Consulta de citas | Admisión / Jefatura |
| POST | `/citas` | Registro de citas | Admisión / Jefatura |
| POST | `/citas/{id}/estado` | Actualización del estado | Admisión / Jefatura |
| GET | `/reportes` | Consulta de reportes | Jefatura |
| GET | `/asistente` | Interfaz del asistente | Admisión / Jefatura |
| POST | `/asistente` | Envío de consultas al asistente | Admisión / Jefatura |

---

## 🔐 Seguridad

El sistema incorpora mecanismos de seguridad proporcionados por Laravel y configuraciones propias de la aplicación:

- Autenticación de usuarios.
- Middleware para proteger rutas privadas.
- Autorización mediante roles.
- Separación de permisos entre admisión y jefatura.
- Configuración de variables sensibles mediante `.env`.
- Protección de solicitudes web mediante los mecanismos de seguridad de Laravel.

---

## 📸 Capturas de pantalla

En esta sección se incorporarán imágenes de las principales interfaces del sistema para mostrar visualmente sus funcionalidades.

Se recomienda incluir:

| Captura | Contenido |
|---|---|
| `login.png` | Pantalla de inicio de sesión |
| `cupos.png` | Panel de gestión de cupos |
| `citas.png` | Interfaz de gestión de citas |
| `reportes.png` | Módulo de reportes |
| `asistente.png` | Módulo de asistente |

Para incorporarlas, crea el directorio:

```text
docs/screenshots/
```

Y agrega las imágenes correspondientes. Posteriormente, puedes mostrarlas en este README utilizando:

```markdown
![Inicio de sesión](docs/screenshots/login.png)
```

---

## 🔮 Mejoras futuras

Entre las posibles mejoras y ampliaciones del sistema se consideran:

- Ampliación de las herramientas de generación de reportes.
- Incorporación de notificaciones relacionadas con las citas.
- Mejoras en el seguimiento y control de la disponibilidad.
- Ampliación de los mecanismos de auditoría.
- Optimización de la experiencia de usuario.
- Incorporación de nuevas herramientas para facilitar la gestión administrativa.

Estas propuestas representan posibilidades de evolución y no necesariamente funcionalidades implementadas actualmente.

---

## 👨‍💻 Autor

**Proyecto:** Sistema de Gestión de Citas para Clínica

**Repositorio:** [gestion-citas-clinica](https://github.com/val-com-24/gestion-citas-clinica)

Desarrollado como proyecto de software orientado a la gestión y organización de procesos de atención en establecimientos de salud.

---

## 📄 Licencia

La licencia del proyecto debe establecerse y documentarse según la decisión de sus autores.

Consulta las condiciones de distribución y uso antes de incorporar una licencia definitiva.