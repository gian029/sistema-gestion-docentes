# Sistema de Gestión de Docentes — OERAAE (UNI · FIM)

Sistema web de gestión académico-docente de la **Universidad Nacional de Ingeniería (UNI)**, **Facultad de Ingeniería Mecánica (FIM)**, orientado a la **EARPFIM** (área de la FIM encargada de la gestión docente). El sistema **OERAAE** (Oficina de Estadística, Registros Académicos y Apoyo a la Enseñanza) centraliza el horario, la asistencia de clases, las solicitudes de justificación, la información docente, las exportaciones en PDF/Excel, la mensajería interna y la administración de cuentas.

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-MySQL-003545?logo=mariadb&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3.8-7952B3?logo=bootstrap&logoColor=white)
![Pest](https://img.shields.io/badge/Pest-4.7-4E9A06)
![Vite](https://img.shields.io/badge/Vite-7.0-646CFF?logo=vite&logoColor=white)

## Vista previa

| Docente | Administración / acceso |
| --- | --- |
| ![Panel docente](docs/screenshots/panel-docente.png) | ![Panel de administración](docs/screenshots/panel-admin.png) |
| ![Horario docente](docs/screenshots/horario-docente.png) | ![Mensajería (administrador)](docs/screenshots/mensajes-admin.png) |
| ![Asistencia docente](docs/screenshots/asistencia-docente.png) | ![Inicio de sesión](docs/screenshots/login.png) |
| ![Información docente](docs/screenshots/informacion-docente.png) | ![Mensajería (docente)](docs/screenshots/mensajes-docente.png) |
| ![Exportación de reporte](docs/screenshots/exportacion-reporte.png) | ![Perfil docente](docs/screenshots/perfil-docente.png) |

> **Nota:** por el momento el proyecto no cuenta con un despliegue ni una demo online. Para probar el sistema en vivo es necesario clonar el repositorio e instalar sus dependencias en un entorno local (compatible con Laragon, XAMPP o un entorno PHP/Node nativo).

## Funcionalidades principales

| Módulo | Qué incluye |
|---|---|
| Autenticación y cuentas | Inicio de sesión con código de acceso (`codAcceso`) y contraseña; roles administrador (`A`), docente (`D`) y usuario/alumno (`U`, sin módulos propios). Sin registro público. |
| Horario docente | Parrilla semanal por semestre, carga horaria, navegación entre semanas y listado de alumnos por grupo; vista en lista en pantallas angostas. |
| Asistencia docente | Cursos de hoy, calendario semanal de sesiones, creación y reutilización de sesiones propias, registro de asistencia por alumno, acta, bitácora de cambios y solicitudes de justificación (manuales y por importación Excel con plantilla; la importación nunca aprueba ni rechaza). |
| Información docente | Datos personales, foto, domicilios, familiares y formación académica, con validación y operaciones de alta/baja. |
| Exportaciones | PDF de horario, asistencia, acta e información docente; Excel de horario, asistencia e información docente. |
| Mensajería interna | Bandeja de recibidos y enviados, varios destinatarios, asunto opcional, adjuntos de imagen (JPG/JPEG/PNG), lectura y borrado por destinatario. |
| Panel de administración | Alta de docentes con validación de formato, búsqueda y filtros en vivo, activación/desactivación y restablecimiento de contraseña. |
| Mi Cuenta | Edición del perfil, cambio de contraseña y eliminación de la cuenta con confirmación. |

## Stack tecnológico

Versiones declaradas en `composer.json` y `package.json`; entre paréntesis, la versión instalada en los archivos de bloqueo (`composer.lock` / `package-lock.json`).

| Categoría | Tecnología |
|---|---|
| Backend | PHP `^8.2` (probado con 8.3.36); Laravel `^12.0` (12.70.1); Laravel Breeze `^2.4` (2.4.2) para autenticación con Blade y Alpine.js; barryvdh/laravel-dompdf `^3.1` (3.1.2) para PDF; maatwebsite/excel `^4.0` (4.0.3) con PhpSpreadsheet 5.9.0 para Excel. |
| Frontend y compilación | Vite `^7.0.7` (7.3.6) y laravel-vite-plugin `^2.0.0` (2.1.0); Bootstrap `^5.3.8` (5.3.8); Tailwind CSS `^3.1.0` (3.4.19, solo vistas de autenticación); Alpine.js `^3.4.2` (3.16.2); AlertifyJS `^1.14.0` (1.14.0); Axios `^1.11.0` (1.19.0). |
| Frontend local | JavaScript nativo con `fetch`; Bootstrap, AlertifyJS, FullCalendar y Font Awesome se sirven desde `public/vendor/`, sin CDN externos. |
| Base de datos | MariaDB con el driver `mysql` de Laravel (compatible con MySQL); base local `db_entrenamiento` y base de pruebas `db_entrenamiento_test`. |
| Pruebas y calidad | Pest `^4.7` (4.7.8) y pest-plugin-laravel `^4.1` (4.1.0); PHPUnit 12.5.33; Mockery `^1.6` (1.6.14); FakerPHP `^1.23` (1.24.1); Laravel Pint `^1.24` (1.30.5); Collision `^8.6` (8.9.5). |

## Arquitectura y estructura clave

```mermaid
flowchart LR
    N["Navegador: Blade + Bootstrap + JS nativo"] --> R["Rutas web y auth"]
    R --> M["Middlewares: auth, verified, docente, admin, cuenta activa"]
    M --> C["Controladores"]
    C --> S["Servicios, Imports y Exports"]
    C --> E["Modelos Eloquent"]
    S --> E
    E --> D[("MariaDB / MySQL")]
    C --> V["Vistas Blade"]
    S --> F["PDF (DomPDF) y Excel (Maatwebsite)"]
```

```text
.
├── app/
│   ├── Enums/, Exceptions/, Services/
│   ├── Http/
│   │   ├── Controllers/          # Auth/, Admin, Asistencia, Export, Horario, Informacion, Mensaje, Profile, Solicitud
│   │   ├── Middleware/           # Control de rol y de cuenta activa
│   │   └── Requests/             # Validación de formularios
│   ├── Imports/ y Exports/       # Solicitudes Excel, plantillas y exportaciones PDF/Excel
│   ├── Models/                   # Modelos Eloquent; autenticación con Acceso (tabla acceso, clave codAcceso)
│   └── View/Components/
├── database/
│   ├── migrations/               # Esquema de la base de datos
│   ├── seeders/                  # OeraaeDataSeeder y datos de ejemplo en data/*.json
│   └── factories/
├── public/
│   ├── vendor/                   # Bootstrap, AlertifyJS, FullCalendar y Font Awesome locales
│   └── images/                   # Escudos de la UNI
├── resources/
│   ├── views/                    # Plantillas Blade (auth, layouts, módulos, perfil, admin)
│   ├── css/ y js/                # Entradas de Vite
│   └── images/
├── routes/                       # web.php, auth.php, console.php
├── tests/                        # Pruebas Pest: Unit/ y Feature/
├── AGENTS.md
├── CHANGELOG.md
└── README.md
```

## Requisitos previos

- PHP 8.2 o superior con las extensiones habituales de Laravel y las requeridas por PhpSpreadsheet (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zip`, `xml`, `dom`, `ctype`, `iconv`, `tokenizer`, `session`). Puedes comprobarlas con `php -m`.
- Composer 2.
- MariaDB o MySQL en ejecución.
- Node.js `^20.19.0` o `>=22.12.0` (requisito de Vite 7; `package.json` no declara `engines`) y npm.
- Git.
- Permisos de escritura en `storage/` y `bootstrap/cache/` (en Linux/macOS, `chmod -R ug+rwX storage bootstrap/cache` si hace falta).

## Instalación local

```bash
git clone https://github.com/gian029/sistema-gestion-docentes.git
cd sistema-gestion-docentes
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

En Windows con PowerShell, usa `copy .env.example .env` en lugar de `cp`.

Edita `.env` y configura la conexión a MariaDB/MySQL (en `.env.example` la conexión por defecto es `sqlite` y las variables de MySQL están comentadas):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_entrenamiento
DB_USERNAME=root
DB_PASSWORD=
```

Crea la base de datos, aplica las migraciones y carga los datos de ejemplo:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS db_entrenamiento CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --seed
```

`php artisan migrate --seed` crea todas las tablas necesarias (incluidas `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches` y `failed_jobs`) y carga los datos de ejemplo desde una base vacía; no hace falta ejecutar migraciones ni seeders adicionales.

Levanta el servidor:

```bash
php artisan serve
```

La aplicación queda en `http://127.0.0.1:8000`. También puedes usar `composer dev` para iniciar a la vez servidor, cola, logs y Vite en modo desarrollo. El comando `composer setup` ejecuta `composer install`, copia `.env.example` si no existe `.env`, genera la clave, corre `migrate --force`, instala dependencias de npm y compila el frontend (no carga los datos de ejemplo; luego ejecuta `php artisan db:seed`).

Notas de instalación:

- `.env.example` viene con `DB_CONNECTION=sqlite` y las variables de MySQL comentadas; si usas MariaDB/MySQL, deja los valores del bloque anterior. `config/database.php` ya usa `utf8mb4` con `utf8mb4_unicode_ci` y modo estricto por defecto, sin ajustes extra.
- No se necesita `php artisan storage:link`: la foto de perfil se guarda en la base de datos y los adjuntos de mensajes van a `storage/app/private/mensajes` y se descargan mediante un controlador.
- Ajusta `APP_URL` a la URL local si lo necesitas (por ejemplo `http://localhost:8000` con `php artisan serve`). El correo usa `MAIL_MAILER=log`, así que los mensajes se registran en `storage/logs/laravel.log` y no se envían a un servidor SMTP.
- En Linux/macOS, si el servidor no puede escribir en `storage/` o `bootstrap/cache/`, aplica `chmod -R ug+rwX storage bootstrap/cache` o ajusta el propietario de esas carpetas.

El proyecto funciona en Linux, macOS o Windows. En Windows es compatible con Laragon o XAMPP: usa la carpeta `www` o `htdocs` correspondiente, inicia MariaDB/MySQL y ejecuta los comandos anteriores en la terminal del entorno; también funciona con PHP y Node instalados de forma nativa.

## Cuentas de demostración

Cuentas creadas por `OeraaeDataSeeder` para desarrollo local:

| Rol | Código / Correo | Contraseña |
|---|---|---|
| Administrador | `A00000001` · `gian999@gian.com` | `password123` |
| Administrador | `A00000002` · `rosa@test.com` | `password123` |
| Administrador | `A00000003` · `luis@test.com` | `password123` |
| Docente | `D00000001` · `docente@test.com` | `password123` |
| Docente | `D00000002` · `juan@test.com` | `password123` |
| Docente | `D00000003` · `maria@test.com` | `password123` |
| Docente | `D00000004` · `ana@test.com` | `password123` |
| Docente | `D00000005` · `carlos@test.com` | `password123` |

El seeder también crea cuentas de alumno (`U`) a partir de `database/seeders/data/alumnos.json` con contraseña `password`, sin módulos propios. Estas credenciales son solo para desarrollo local; cámbialas en cualquier entorno compartido.

## Pruebas y calidad de código

Las pruebas usan Pest con el trait `RefreshDatabase`, por lo que **recrean** el esquema de la base de datos de pruebas en cada ejecución. `phpunit.xml` apunta a `db_entrenamiento_test` con el driver `mysql`; no uses `db_entrenamiento` para pruebas.

1. Crea la base de pruebas:

   ```bash
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS db_entrenamiento_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

2. Ejecuta la suite (unitarias y de integración):

   ```bash
   composer test
   # equivalente a: php artisan test
   ```

3. Revisa o aplica el estilo con Laravel Pint:

   ```bash
   ./vendor/bin/pint --test
   ./vendor/bin/pint
   ```

Para correr una sola prueba: `php artisan test --filter=NombreDeLaPrueba`.

## Seguridad y consideraciones técnicas

- **Autenticación:** contraseñas con hash (`hashed` en el modelo `Acceso`, bcrypt con 12 rondas en `.env.example`), sesión regenerada al iniciar y tokens invalidados al cerrar sesión. No hay registro público ni recuperación automática de contraseña: el administrador crea cuentas y restablece contraseñas.
- **Límite de intentos:** máximo 5 intentos por minuto por código de acceso e IP; una cuenta desactivada recibe el mismo mensaje genérico que una contraseña incorrecta y consume intentos.
- **Control de acceso:** middlewares `auth`, `verified`, `docente` y `admin`, más `EnsureAccountIsActive` en las rutas de mensajería para cerrar sesiones de cuentas desactivadas. Cada operación sobre sesiones, solicitudes, exportaciones y mensajes verifica la propiedad del recurso.
- **Validación:** validación del lado del servidor en FormRequests y controladores; protección CSRF estándar de Laravel. La foto de perfil se valida como imagen PNG/JPG/WEBP en data URL (máximo 1 000 000 caracteres); los adjuntos de mensajes admiten JPG/JPEG/PNG, máximo 5 archivos, 5 MB por archivo y 25 MB en total.
- **Configuración y archivos:** `.env` está en `.gitignore`; solo se versiona `.env.example` con `APP_DEBUG=false`. Los JSON de ejemplo viven en `database/seeders/data/`, fuera de `public/`. Todos los recursos del frontend se sirven localmente, sin CDN.

## Documentación adicional

- [docs/screenshots/](docs/screenshots/): capturas de las pantallas principales del sistema.
- [AGENTS.md](AGENTS.md): comandos, convenciones y reglas de trabajo.
- [CHANGELOG.md](CHANGELOG.md): historial de cambios y hallazgos cerrados.

## Autor

Gianfranco Oré Jiménez — [github.com/gian029](https://github.com/gian029).
