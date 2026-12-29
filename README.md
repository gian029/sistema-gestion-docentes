# Sistema OERAAE

Portal docente de la Universidad Nacional de Educación «Enrique Guzmán y Valle», Facultad de Ciencias. Permite al docente revisar su horario, controlar la asistencia de sus clases, atender solicitudes de justificación, mantener su información personal y exportar documentos. Incluye mensajería interna y un panel de administración de cuentas.

## Funcionalidades

- **Inicio de sesión:** con código de acceso (`codAcceso`) y contraseña. No hay registro público; las cuentas las crea el administrador.
- **Roles:** administrador (`A`), docente (`D`) y usuario o alumno (`U`, sin módulos propios).
- **Horario Docente:** parrilla semanal por semestre, carga horaria y lista de alumnos por grupo.
- **Asistencia Docente:** cursos de hoy, calendario semanal de sesiones, registro de asistencia por alumno, acta, bitácora de cambios y solicitudes de justificación (con importación desde Excel).
- **Información Docente:** datos personales, foto, domicilios, familiares y formación académica.
- **Exportaciones:** PDF y Excel de horario, asistencia, acta e información docente.
- **Mensajería interna:** bandeja de recibidos y enviados, varios destinatarios, asunto opcional y adjuntos de imagen.
- **Panel de administración:** alta de docentes, activación/desactivación y reseteo de contraseña.
- **Mi Cuenta:** edición del perfil y cambio de contraseña.

## Tecnologías

- **Backend:** Laravel 12 y PHP 8.2 o superior (probado con PHP 8.3.36).
- **Base de datos:** MariaDB con el driver `mysql`.
- **Autenticación:** Laravel Breeze (Blade y Alpine.js).
- **Frontend:** Bootstrap 5.3.8 como framework principal, JavaScript nativo con `fetch` y librerías locales en `public/vendor`: AlertifyJS, FullCalendar y Font Awesome. Tailwind CSS se usa solo en las vistas de autenticación.
- **Compilación:** Vite 7 con Node.js 20.19+ o 22.12+.
- **Documentos:** DOMPDF para PDF y Laravel Excel (`maatwebsite/excel`) para hojas de cálculo.
- **Pruebas y estilo:** Pest PHP y Laravel Pint.

No se usan jQuery, Select2, SweetAlert2, PaginationJS ni recursos por CDN.

## Requisitos

- PHP 8.2 o superior con las extensiones habituales de Laravel y la extensión de MariaDB (`pdo_mysql`).
- Composer 2.
- MariaDB o MySQL.
- Node.js y npm.

## Instalación

1. Clona el repositorio e instala las dependencias de PHP:

   ```bash
   composer install
   ```

2. Crea el archivo de entorno a partir de `.env.example` y configura la base de datos:

   ```bash
   cp .env.example .env
   ```

   En `.env`, cambia la conexión a MariaDB:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_entrenamiento
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Genera la clave de la aplicación y crea la base de datos:

   ```bash
   php artisan key:generate
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS db_entrenamiento CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

4. Ejecuta las migraciones y carga los datos de ejemplo:

   ```bash
   php artisan migrate --seed
   ```

5. Instala y compila el frontend:

   ```bash
   npm install
   npm run build
   ```

6. Levanta el proyecto:

   ```bash
   composer dev
   ```

   Esto inicia a la vez el servidor, la cola, los logs y Vite. También puedes usar `php artisan serve` si no necesitas Vite en modo desarrollo.

Si ya tienes `.env` configurado, el comando `composer setup` ejecuta los pasos 1, 3, 4 (sin los datos de ejemplo) y 5 en una sola vez. Después corre `php artisan db:seed` si quieres cargar los datos de ejemplo.

## Datos de ejemplo

El seeder principal (`database/seeders/OeraaeDataSeeder.php`) lee los archivos JSON de `database/seeders/data/` y crea semestres, cursos, aulas, horarios, docentes, alumnos, matrículas, asistencias y cuentas de prueba.

Cuentas de desarrollo:

| Rol | Código | Contraseña |
|---|---|---|
| Administrador | `A00000001` | `password123` |
| Docente | `D00000001` | `password123` |

Las cuentas de ejemplo son solo para desarrollo local. Cambia las contraseñas en cualquier entorno compartido.

## Pruebas

Las pruebas usan Pest y el trait `RefreshDatabase`, por lo que **borran y reconstruyen** la base de datos de pruebas en cada ejecución.

1. Crea una base dedicada para las pruebas:

   ```bash
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS db_entrenamiento_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

2. El archivo `phpunit.xml` ya apunta a `db_entrenamiento_test` con el driver `mysql`. No uses la base `db_entrenamiento` para pruebas.

3. Ejecuta la suite y el linter:

   ```bash
   composer test
   ./vendor/bin/pint --test
   ```

Para correr una sola prueba:

```bash
php artisan test --filter=NombreDeLaPrueba
```

Para aplicar el estilo de código:

```bash
./vendor/bin/pint
```

## Estructura del proyecto

- `app/Http/Controllers/`: controladores de la aplicación y de autenticación (Breeze).
- `app/Http/Middleware/`: control de acceso por rol y cuentas activas.
- `app/Models/`: modelos Eloquent. La autenticación usa el modelo `Acceso` (tabla `acceso`, clave `codAcceso`).
- `app/Services/`: lógica de asistencia semanal.
- `app/Imports/`, `app/Exports/`: importación de solicitudes y exportaciones.
- `routes/web.php` y `routes/auth.php`: rutas web.
- `resources/views/`: plantillas Blade.
- `resources/css/` y `resources/js/`: entradas de Vite (`app.css`, `login.css`, `custom.css`, `app.js`).
- `public/vendor/`: Bootstrap, AlertifyJS, FullCalendar y Font Awesome servidos localmente.
- `database/migrations/`: migraciones.
- `database/seeders/`: seeders y archivos JSON de datos de ejemplo en `database/seeders/data/`.
- `tests/`: pruebas de Pest.

## Documentación del proyecto

- `AGENTS.md`: comandos, convenciones y reglas de trabajo.
- `CHANGELOG.md`: historial de cambios y hallazgos cerrados.

Proyecto de práctica académica desarrollado por Gianfranco Ore Jiménez.
