# CHANGELOG

Registro de cambios. Cada entrada anota **fecha**, **qué cambió** y **qué hallazgo de AUDITORIA_PROYECTO.md cierra** (por título del hallazgo, no por número ni ruta).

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
