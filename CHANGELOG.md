# CHANGELOG

Registro de cambios. Cada entrada anota **fecha**, **qué cambió** y **qué hallazgo de AUDITORIA_PROYECTO.md cierra** (por título del hallazgo, no por número ni ruta).

## [2026-10-24]

### Parches de seguridad PHP/Laravel (aviso CISA del 21/10/2026)

- **PHP 8.3.33 → 8.3.36** (parchea CVE-2026-109618 y CVE-2026-109619, "php2shell", ejecución remota de código, CVSS 9.2): nueva carpeta `php-8.3.36-Win32-vs16-x64` en Laragon (el 8.3.33 queda intacto como respaldo). SHA-256 del ZIP oficial: `0606810ff8fc232406aaab677b760e06af93a63a366d33ff738d4ce90501dfa5`.
  - `php.ini` heredado del 8.3.33 con `extension_dir` reanclado a la nueva carpeta y mitigación `session.upload_progress.enabled = 0` (CVE-2026-115560).
  - `laragon.ini` (`Version=`) y `etc/apache2/mod_php.conf` (`LoadModule`/`PHPIniDir`) reanclados a 8.3.36. Respaldos: `laragon.ini.bak-2026-10-24`, `mod_php.conf.bak-2026-10-24`. Reiniciar servicios de Laragon para que Apache cargue la nueva versión.
- **Laravel framework v12.67.0 → v12.70.1** (`composer update laravel/framework --with-dependencies`): cubre el TokenGuard (GHSA-f9x3-7vq9-cph6, no aplicable al proyecto por no usar token guard) y el XSS en páginas de depuración (CVE-2026-102279, aplicable con `APP_DEBUG=true`).
- **symfony/yaml v7.4.15 → v7.4.21** (`composer update symfony/yaml`): cura CVE-2026-109413 (recursión sin límite al parsear YAML, detección de `composer audit`).
- **Verificación:** suite completa 25 passed / 62 aserciones (PHP 8.3.36), Pint 105 archivos PASS, 42 extensiones PHP idénticas entre versiones, `composer audit` sin advisories.
- **Repositorio:** solo se versionó `composer.lock` (el historial remoto en GitLab y la configuración del remoto no cambiaron).
- **Hallazgo que cierra:** ninguno de la auditoría (mejora de entorno citada en la auditoría como "PHP desactualizado / avisos de seguridad 2026-10").

## [2026-10-14]

### Suite de tests ejecutable
- `phpunit.xml`: SQLite en memoria → MariaDB de prueba `db_entrenamiento_test` (`DB_CONNECTION=mysql`, `DB_URL=""`). Crear la base aparte; `RefreshDatabase` hace `migrate:fresh`, nunca apuntar a `db_entrenamiento`.
- Tests alineados al modelo `Acceso` (PK `codAcceso`, contraseña en `clave`):
  - `tests/Feature/Auth/PasswordUpdateTest.php`: `$user->refresh()->password` → `$user->refresh()->clave`.
  - `tests/Feature/Auth/EmailVerificationTest.php`: `'id' => $user->id` → `$user->codAcceso`.
- **Hallazgo que cierra:** "La suite de tests no puede ejecutarse" (PHP sin `pdo_sqlite` con SQLite en memoria).
- **Resultado:** 25 passed / 0 failed (~12 s).

### Corrección de bug: 500 al editar el perfil
- `app/Http/Requests/ProfileUpdateRequest.php`: `Rule::unique(Acceso::class)->ignore($this->user()->codAcceso, 'codAcceso')`; antes usaba la columna por defecto `id`, que no existe en la tabla `acceso`.
- **Hallazgo que cierra:** "Bug 500 al editar perfil" (nuevo: se detectó al ejecutar la suite de tests; se registró después como hallazgo nuevo).

### Housekeeping
- `.gitignore`: se añaden `/opencode.json` y `/_contexto/` (documentos privados, no se publican).
- **Hallazgo que cierra:** "`opencode.json` sin versionar ni en `.gitignore`".

### Documentación
- `AGENTS.md`: stack realineado al código (Bootstrap por CDN, `fetch` nativo, AlertifyJS, Font Awesome, FullCalendar; Tailwind + Alpine solo en auth), nota explícita de que jQuery/Select2/SweetAlert2/PaginationJS no se usan, entrada de Vite `resources/css/custom.css`, gotcha de tests sobre MariaDB y nueva sección **"Definición de terminado"**.
- **Hallazgo que cierra:** "`AGENTS.md` desactualizado" (documentaba jQuery/Select2/SweetAlert2/PaginationJS que no se usan).

### Pendiente de este lote
- Sin cambios estructurales → no corresponde actualizar CONTEXTO_PROYECTO.md.
