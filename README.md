# 🏥 Sistema de Gestión de Citas Clínicas

**Prototipo V2 | Proyecto de investigación**

Sistema web desarrollado con Laravel para la gestión y administración de citas en un establecimiento de salud. El proyecto se encuentra en una etapa de desarrollo incremental y constituye la base tecnológica para una futura solución que incorporará un asistente conversacional inteligente.

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![License](https://img.shields.io/badge/Estado-En%20desarrollo-orange)](#estado-del-proyecto)

---

## 📌 Descripción del proyecto

El **Sistema de Gestión de Citas Clínicas** es una aplicación web orientada a facilitar la administración de cupos y citas mediante una plataforma centralizada.

Actualmente, el proyecto se encuentra en su **versión 2 (V2)**, que incorpora funcionalidades para la gestión de cupos, registro y administración de citas, autenticación de usuarios y control de acceso según roles.

El desarrollo forma parte de un proyecto de investigación en Ingeniería de Sistemas e Informática, cuyo propósito es evolucionar el prototipo hacia un sistema web con asistente conversacional inteligente, capaz de facilitar las operaciones administrativas relacionadas con la gestión de citas.

La solución futura estará orientada a permitir que los usuarios interactúen mediante lenguaje natural para solicitar, consultar, confirmar, cancelar y reprogramar citas, manteniendo la administración centralizada de la información.

> **Importante:** Esta versión corresponde a un prototipo en evolución. Las funcionalidades planteadas en la investigación representan objetivos de desarrollo y no deben considerarse implementadas hasta que se incorporen y verifiquen en el sistema.

## 🎯 Propósito del proyecto

Desarrollar progresivamente una solución web que contribuya a mejorar la gestión de citas en establecimientos de salud, facilitando las operaciones administrativas, optimizando los tiempos de atención y mejorando la calidad del registro de citas.

## 🚀 Funcionalidades actuales (V2)

La versión actual contempla los siguientes módulos:

### 1. Autenticación y acceso
- Inicio de sesión de usuarios.
- Cierre de sesión.
- Protección de rutas mediante autenticación.
- Control de acceso según roles.

### 2. Gestión de cupos
- Consulta de cupos registrados.
- Registro de nuevos cupos.
- Eliminación de cupos.
- Administración de la disponibilidad de atención.

### 3. Gestión de citas
- Consulta de citas registradas.
- Registro de nuevas citas.
- Actualización del estado de las citas.
- Administración de las operaciones relacionadas con las citas.

### 4. Gestión por roles
El sistema contempla dos perfiles principales:

| Rol | Descripción |
|---|---|
| Admisión | Acceso a las operaciones de gestión de cupos y citas. |
| Jefatura | Acceso a la gestión de cupos, citas y módulo de reportes. |

### 5. Reportes
- Módulo de consulta de reportes.
- Acceso restringido al rol de jefatura.

### 6. Módulo de asistente
El prototipo cuenta con un módulo de asistente en desarrollo. Su alcance y capacidades se ampliarán progresivamente hasta alcanzar los requerimientos del asistente conversacional inteligente planteado en la investigación.

---

## 🔮 Evolución prevista del sistema

El proyecto evolucionará tomando como referencia la investigación titulada:

**Influencia de un sistema web con asistente conversacional inteligente en la gestión de citas de usuarios de un centro de salud en Huánuco, 2027.**

La evolución contempla incorporar y fortalecer las siguientes funcionalidades:

### 1. Asistente conversacional inteligente
- Interacción con los usuarios mediante lenguaje natural.
- Identificación de intenciones y procesamiento de solicitudes.
- Respuestas a consultas administrativas.
- Atención automatizada durante las 24 horas.
- Derivación al personal cuando la solicitud no pueda resolverse.

### 2. Automatización de la gestión de citas
- Solicitud de citas mediante el asistente.
- Consulta de disponibilidad de cupos.
- Confirmación de citas.
- Cancelación de citas.
- Reprogramación de citas.
- Actualización automática de los registros correspondientes.

### 3. Validación y calidad de los registros
- Validación de los datos ingresados.
- Prevención de citas duplicadas.
- Control de cruces de agenda.
- Asignación únicamente de cupos disponibles.
- Seguimiento de los estados de las citas.

### 4. Reportes y seguimiento
- Reportes de citas registradas.
- Seguimiento de las operaciones realizadas.
- Registro de conversaciones del asistente.
- Información para evaluar el funcionamiento del sistema.

### 5. Seguridad y protección de datos
- Restricción de acceso según los permisos de cada usuario.
- Protección de la información personal.
- Tratamiento de los datos mínimos necesarios.
- Cumplimiento de las disposiciones aplicables de protección de datos personales.

**Delimitación del asistente:** sus funciones estarán restringidas a procesos administrativos de gestión de citas. No proporcionará diagnósticos médicos ni indicaciones clínicas.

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
| SQLite | Motor de base de datos de configuración inicial. |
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
│   │   └── Controllers/
│   └── Models/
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
│   └── web.php
│
├── storage/
├── tests/
│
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

Revisar las variables de conexión del archivo `.env` y verificar que la base de datos esté disponible.

Para la configuración SQLite:

```env
DB_CONNECTION=sqlite
```

Crear el archivo de base de datos si todavía no existe:

```text
database/database.sqlite
```

### 7. Ejecutar migraciones y datos iniciales

```bash
php artisan migrate
php artisan db:seed
```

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

## 🧪 Pruebas

Para ejecutar las pruebas automatizadas:

```bash
php artisan test
```

También se puede utilizar:

```bash
composer test
```

---

## 📂 Repositorio

Código fuente del proyecto:

[GitHub - gestion-citas-clinica](https://github.com/val-com-24/gestion-citas-clinica)

## 📈 Estado del proyecto

**Versión actual: V2 – Prototipo en desarrollo.**

El sistema continuará evolucionando mediante nuevas versiones, incorporando progresivamente las funcionalidades establecidas en los requerimientos de la investigación.

Las futuras actualizaciones contemplarán mejoras en la gestión de citas, automatización de operaciones administrativas, integración del asistente conversacional inteligente y mecanismos para evaluar el desempeño de la solución.

## 👨‍💻 Autores

Proyecto desarrollado en el marco de la formación académica de Ingeniería de Sistemas e Informática.

**Investigación asociada:**

*Influencia de un sistema web con asistente conversacional inteligente en la gestión de citas de usuarios de un centro de salud en Huánuco, 2027.*

---

**Nota:** Este README describe el estado actual del prototipo y su evolución prevista. La documentación se actualizará conforme se implementen y validen nuevas funcionalidades.