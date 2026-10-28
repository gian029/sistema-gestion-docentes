# CHANGELOG

Registro de cambios. Cada entrada anota **fecha**, **qué cambió** y **qué hallazgo de AUDITORIA_PROYECTO.md cierra** (por título del hallazgo, no por número ni ruta).

## [2026-10-28]

### Tipografía: pantallas de autenticación a 18 px
- `resources/views/layouts/guest.blade.php`: la base `html` pasa a **18 px**, igual que el portal y el login; registro, verificación y confirmación escalan sus etiquetas y campos con `rem`.
- **Por qué:** eran las últimas pantallas con base de 16 px y el cambio se notaba al pasar del login al registro. Sin archivos ni dependencias nuevas.
- Test: `tests/Feature/LayoutTest.php` verifica la base de 18 px en el layout guest.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 140 aserciones; Pint PASS.

### Recuperación de contraseña asistida por el administrador
- `resources/views/auth/login.blade.php`: «¿Olvidaste tu contraseña?» ya no enlaza al formulario de correo; despliega los pasos para contactar al administrador, recibir una contraseña temporal e ingresar con ella.
- `resources/css/login.css`: estilos del desplegable y ajuste para pantallas de menos de 700 px de alto, para que el panel no se corte.
- `routes/auth.php`: se retiran las rutas públicas de auto-reseteo (`password.request`, `password.email`, `password.reset`, `password.store`); se eliminan `PasswordResetLinkController`, `NewPasswordController` y las vistas `forgot-password` y `reset-password`, que quedaban sin uso.
- `resources/views/admin/docentes.blade.php`: el modal de restablecimiento recuerda al administrador comunicar la contraseña temporal y al docente cambiarla en «Mi Cuenta → Actualizar Contraseña».
- **Por qué:** el login es por `codAcceso`, no por email, y `MAIL_MAILER=log` no envía correos reales; el enlace de reseteo nunca llegaba. El flujo correcto es administrador → contraseña temporal → docente la cambia al ingresar.
- Test: `tests/Feature/Auth/PasswordRecoveryTest.php` cubre las instrucciones del login, el 404 de las rutas retiradas, el aviso del administrador y el flujo completo de restablecimiento y cambio de contraseña.
- **Hallazgo que cierra:** «`MAIL_MAILER=log`: verificación de email y reseteo de contraseña no envían correo real» (el reseteo por correo deja de ser la vía de recuperación).
- **Resultado:** 30 passed / 139 aserciones; Pint PASS.

### Tipografía: Lora con el cuerpo a 450
- `resources/css/custom.css`: el cuerpo y los controles pasan de 400 a **450**; los títulos se mantienen en 600 y los botones y etiquetas en 500. Lora es una fuente variable (un solo archivo con varios grosores), así que no se añaden archivos ni dependencias.
- `resources/css/login.css`: mismo ajuste en el cuerpo, los campos y el botón del login.
- `resources/views/layouts/guest.blade.php`: las pantallas de registro, recuperación y verificación heredan el 450.
- **Por qué:** en 400 Lora se veía tenue en pantallas grandes. Se compararon las variantes 400/600, 450/600, 500/650 y 450/650 con texto real del portal; se eligió **450/600** por ser el paso más discreto y conservar la jerarquía actual.
- Test: `tests/Feature/LayoutTest.php` verifica el 450 en el cuerpo y los controles, el 600 de los títulos y el mismo peso en el login y en las pantallas de autenticación.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 113 aserciones; Pint PASS.

### Tipografía: Lora con el cuerpo a 500 (variante firme)
- `resources/css/custom.css`: el cuerpo y los controles suben de 450 a **500**; los títulos pasan de 600 a **650**; botones, etiquetas, insignias y pestañas activas a **550**; las cabeceras de tabla y el título de los modales a **650**.
- `resources/css/login.css`: cuerpo y campos a **500**; botón a **550**. El título y las etiquetas del login conservan su énfasis (700) por el fondo oscuro.
- `resources/views/layouts/guest.blade.php`: registro y recuperación de contraseña a **500**.
- `resources/views/layouts/app.blade.php`: el título del logo lateral sube a **650** y el nombre y el avatar de la barra superior a **550**, para que no queden con el peso anterior.
- **Por qué:** tras probar la variante B se pidió seguir con la **C** para valorar un texto más firme antes de la evaluación. Es un cambio reversible de valores; no añade archivos ni dependencias.
- Test: `tests/Feature/LayoutTest.php` verifica el 500 del cuerpo y los controles, el 650 de los títulos y las cabeceras, el 550 de botones, etiquetas e insignias, y el login a 500/550.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 120 aserciones; Pint PASS.

### Tipografía: Lora un paso más (cuerpo 550)
- `resources/css/custom.css`: cuerpo y controles a **550**; títulos, cabeceras de tabla y título de modales a **675**; botones, etiquetas, insignias y pestañas activas a **600**.
- `resources/css/login.css`: cuerpo y campos a **550**; botón a **600**. El título y las etiquetas del login siguen en 700.
- `resources/views/layouts/app.blade.php`: logo lateral a **675**; nombre y avatar de la barra superior a **600**.
- `resources/views/layouts/guest.blade.php`: texto base a **550**; etiquetas de Breeze a **600**, con un selector que gana a la clase `font-medium` de Tailwind.
- **Por qué:** tras la variante C se pidió seguir incrementando el cuerpo y, si hacía falta, los títulos. Se sube un escalón manteniendo tres niveles: cuerpo 550, etiquetas 600 y títulos 675. Sin archivos ni dependencias nuevas.
- Test: `tests/Feature/LayoutTest.php` verifica el 550 del cuerpo y los controles, el 675 de los títulos y las cabeceras, el 600 de botones, etiquetas e insignias, y la etiqueta de registro en 600.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 122 aserciones; Pint PASS.

### Tipografía: pesos reales de Lora (cuerpo 600, títulos 700)
- `resources/css/custom.css`: cuerpo y controles a **600**; títulos, cabeceras de tabla y título de modales a **700**; botones, etiquetas, insignias y pestañas activas se mantienen en **600**.
- `resources/css/login.css`: cuerpo y campos a **600**; botón a **600**; título y etiquetas en 700.
- `resources/views/layouts/guest.blade.php`: texto base a **600**; etiquetas de Breeze a **600**.
- `resources/views/layouts/app.blade.php`: logo lateral a **700**; nombre y avatar de la barra superior a **600**.
- **Por qué:** el archivo de Lora es variable (eje `wght` 400–700) y acepta 550/675, pero a 16 px esos pasos intermedios cambian menos del 2 % de los píxeles y no se perciben. Se pasa a las instancias reales **600 (SemiBold)** y **700 (Bold)** para que el aumento sea visible y verificable. Sin archivos ni dependencias nuevas.
- Test: `tests/Feature/LayoutTest.php` verifica el 600 del cuerpo y los controles, el 700 de los títulos y las cabeceras, el 600 de botones, etiquetas e insignias, y el registro a 600.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 121 aserciones; Pint PASS.

### Tipografía: base de 18 px en todo el portal
- `resources/css/custom.css`: `html` pasa de 16 px a **18 px**; como el cuerpo, las tablas, los formularios y los títulos usan `rem`, todos escalan en la misma proporción. El cuerpo se mantiene en **600** y los títulos en **700**.
- `resources/css/login.css`: el login sube a **18 px** de base; título a **25 px**, subtítulo a **15 px**, errores y recuperación a **14 px**, campos y botón a **18 px**.
- **Por qué:** los pesos 550/675 no se percibían a 16 px y, tras pasar a 600/700, se pidió más tamaño. El aumento de la base es el cambio con mayor efecto visual y mantiene la coherencia entre pantallas. Sin archivos ni dependencias nuevas.
- Test: `tests/Feature/LayoutTest.php` verifica la base de 18 px y los tamaños del login (18/25 px).
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 126 aserciones; Pint PASS.

## [2026-10-27]

### Mejora de usabilidad: botón de cierre del sidebar
- `resources/views/layouts/app.blade.php`: botón "X" (`#sidebarClose`) dentro del sidebar, visible en todas las pantallas (en móvil el panel tapaba al botón hamburguesa y solo se cerraba tocando la franja del overlay). CSS: 44×44 px táctil, `hover` y `focus-visible`. JS: conectado a `cerrarSidebar()` (`stopPropagation` para no disparar el overlay). Test: `tests/Feature/LayoutTest.php`.
- **Hallazgo que cierra:** ninguno de la auditoría (mejora de usabilidad detectada en revisión de la interfaz; propuesta del practicante).
- **Resultado:** 26 passed / 65 aserciones; Pint PASS.

### Animación del menú y flecha de cierre
- `resources/views/layouts/app.blade.php`: la hamburguesa (`#sidebarToggle`) se anima al pulsarla (giro de 90° + rebote, 0,3 s, reiniciable si se pulsa seguido); el cierre del sidebar pasa de "X" a flecha (`fa-chevron-left`) que se desplaza al pasar el ratón; botón de cierre con `focus-visible` y ambos efectos desactivados si el sistema pide `prefers-reduced-motion` (reducir movimiento).
- Test actualizado: `tests/Feature/LayoutTest.php` verifica `aria-label="Ocultar menú"` y el icono `fa-chevron-left`.
- **Hallazgo que cierra:** ninguno de la auditoría (detalle visual solicitado en revisión de la interfaz).
- **Resultado:** 26 passed / 66 aserciones; Pint PASS.

### Menú: nombre único y cierre de sesión animado
- `resources/views/layouts/app.blade.php`: "Usuarios / Docentes" → **"Docentes"** en el menú lateral; el icono de "Cerrar Sesión" (`fa-sign-out-alt`) se desplaza a la derecha al pasar el ratón y se hunde levemente al pulsarlo.
- `resources/views/admin/docentes.blade.php`: el título de la tabla también pasa de "Usuarios / Docentes" a **"Docentes"**.
- Test: `tests/Feature/LayoutTest.php` verifica la etiqueta nueva en el panel de administración y que ya no exista el nombre doble.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste de nomenclatura y detalle visual pedidos en revisión de interfaz).
- **Resultado:** 27 passed / 69 aserciones; Pint PASS.

### Microinteracciones de crecimiento en todo el sistema
- `resources/css/custom.css`: sistema global (transición de 0,22 s) para que los elementos interactivos "cobren vida" al pasar el cursor:
  - Menú lateral: el icono crece 1,22 y el texto 1,05; "Cerrar Sesión" desliza el icono 4 px hacia la salida y lo agranda.
  - Botones y menús desplegables: el icono crece 1,18.
  - Accesos rápidos: icono 1,18, título 1,03 y flecha que se desplaza 4 px.
  - Tarjetas enlazadas: se elevan 3 px con sombra suave y su icono principal crece 1,1.
  - Títulos y cabeceras de tarjeta: icono 1,12; contadores 1,15; avatar 1,08; hamburguesa 1,12.
- `resources/views/layouts/app.blade.php`: se retiraron las reglas puntuales del icono `fa-users-cog` y del cierre de sesión, ahora centralizadas en el tema.
- **Accesibilidad:** con `prefers-reduced-motion` (reducir movimiento) se anulan transiciones y transformaciones; los cambios de color se mantienen.
- Test: `tests/Feature/LayoutTest.php` comprueba los selectores y valores clave del tema global, además de la etiqueta "Docentes".
- **Hallazgo que cierra:** ninguno de la auditoría (detalle visual solicitado en revisión de la interfaz).
- **Resultado:** 28 passed / 77 aserciones; Pint PASS.

### Tipografía: Lora en todo el texto
- `public/fonts/lora/`: se autoaloja un único `woff2` variable (37 KB) que cubre los pesos 400 a 700, con la licencia `OFL.txt`; no se usa CDN ni se añaden dependencias de `npm`.
- `resources/css/custom.css`: **Lora** en el cuerpo, los títulos, el menú, las tablas y los formularios. Se eliminaron Corbel y Candara; los respaldos son Georgia y Times New Roman. Se declara `@font-face` con `font-weight: 400 700` y `font-display: swap`; `body` usa `font-variant-numeric: lining-nums` para que todas las cifras (contadores, fechas y códigos) sean alineadas. Los controles de formulario heredan la fuente.
- `resources/views/layouts/app.blade.php`: `--font-body` y `--font-heading` apuntan a Lora; se mantiene el `preload` del archivo variable.
- `resources/css/login.css` y `auth/login.blade.php`: cuerpo, etiquetas, campos, botón y título en Lora. Los campos y el botón pasan a 16 px para que Lora no se vea diminuta; la tarjeta se mantiene en 380 px y el título en 23 px para que no se parta en dos líneas.
- `resources/views/layouts/guest.blade.php`: se retiró Figtree y el CDN de Bunny Fonts; las pantallas de registro, recuperación y verificación de contraseña también usan Lora autoalojada, con su propio `@font-face` para que el navegador registre el archivo.
- **Por qué:** se pidió explícitamente que todo el texto use **Lora** porque Corbel no convencía. Lora aporta un aire editorial y sus cifras alineadas evitan el problema de Candara; se conservan los respaldos Georgia/Times New Roman por si el `woff2` no carga.
- Test: `tests/Feature/LayoutTest.php` verifica Lora en cuerpo y títulos, la ausencia de Corbel/Candara, `lining-nums` en el cuerpo, la precarga, la existencia de los archivos y que las vistas de autenticación no usen Bunny Fonts ni Figtree.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 106 aserciones; Pint PASS.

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
