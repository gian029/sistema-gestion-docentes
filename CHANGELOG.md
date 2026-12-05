# CHANGELOG

Registro de cambios. Cada entrada anota la **fecha**, **qué cambió** y **qué hallazgo de AUDITORIA_PROYECTO.md cierra** (por el título del hallazgo, no por número ni ruta).

## [2026-12-05]

### Interfaz: tarjeta duplicada del dashboard y color del botón primario
- `resources/views/dashboard.blade.php`: se elimina la segunda tarjeta «Mi Cuenta» que repetía el acceso al perfil y mostraba el texto de prueba «Nuevo icono».
- `resources/css/custom.css`: el texto de los botones primarios vuelve a `#08344d`; se había cambiado a verde `#52b933`, que no se lee sobre el fondo celeste.
- `AGENTS.md`: las versiones reales del stack (Laravel 12.70.1 y PHP 8.3.36) y los 22 modelos.
- Test: `tests/Feature/LayoutTest.php` comprueba que el panel del docente no muestra «Nuevo icono» y que el tema conserva el color de texto original.
- **Hallazgo que cierra:** ninguno de la auditoría (corrección de interfaz tras revisión visual).
- **Resultado:** 98 passed / 468 aserciones; Pint PASS (123 archivos). Este commit incluye además los lotes de mensajería (17/11) y de seguridad (21/11), ya documentados abajo.

## [2026-11-21]

### Seguridad: cierre de los tres hallazgos graves de la auditoría
- `resources/views/layouts/app.blade.php`: nuevo ayudante `window.escaparHtml`, que convierte `&`, `<`, `>`, `"` y `'` en entidades antes de insertar datos con `innerHTML`. Se usa en todas las vistas que arman HTML desde JavaScript.
- `resources/views/horario/docente.blade.php`, `asistencia/docente.blade.php`, `informacion/docente.blade.php` y `admin/docentes.blade.php`: los datos de la base y de las peticiones ya no se concatenan directamente. Se escapan nombres, correos, motivos, comentarios, códigos, fechas y mensajes de error, tanto en el texto como en los atributos `title` y `href`. Las confirmaciones de Alertify también reciben el nombre escapado.
- `routes/auth.php`: se eliminan `GET /register` y `POST /register`. También se eliminan `app/Http/Controllers/Auth/RegisteredUserController.php`, `resources/views/auth/register.blade.php` y el enlace del registro en `welcome.blade.php`. Las cuentas se siguen creando desde el panel de administración.
- `app/Http/Controllers/HorarioController.php`: `alumnos()` comprueba que el docente autenticado tenga un horario en el semestre, curso y sección solicitados antes de devolver la lista. Si la sección no le pertenece, responde `403` y no consulta matrículas ni alumnos.
- Tests: `tests/Feature/SeguridadFrontendTest.php` vigila que las vistas sigan escapando los datos; `tests/Feature/HorarioTest.php` comprueba el acceso a la sección propia y el rechazo de la ajena; `tests/Feature/Auth/RegistrationTest.php` verifica que el registro público responda `404` y no cree cuentas.
- **Hallazgo que cierra:** «XSS almacenado», «Registro público abierto» e «IDOR en `HorarioController::alumnos`».
- **Resultado:** 90 passed / 444 aserciones; Pint PASS (123 archivos); `artisan view:cache` correcto. Cambio estructural: se elimina un controlador y una vista; `_contexto/CONTEXTO_PROYECTO.md` actualizado.

## [2026-11-17]

### Mensajería interna entre cuentas
- `database/migrations/2026_11_17_000001_create_mensajes_table.php`, `000002_create_mensajes_adjuntos_table.php` y `000003_create_mensajes_destinatarios_table.php`: tablas para mensajes, adjuntos y varios destinatarios por mensaje, con lectura y borrado independientes por destinatario. `000004_add_mensaje_borrado_columns.php` permite ocultar un mensaje solo de la bandeja del remitente y `000005_make_mensaje_asunto_nullable.php` permite dejar el asunto vacío.
- `app/Models/Mensaje.php` y `app/Models/MensajeAdjunto.php`: modelos con las reglas del negocio como constantes (5 adjuntos, 5 MB por archivo, 25 MB en total, asunto de 150 caracteres y cuerpo de 5000) y relaciones con `Acceso`. En `app/Models/Acceso.php` se agregan `mensajesRecibidos()`, `mensajesEnviados()` y `mensajesNoLeidos()`. Al eliminar una cuenta, las rutas de sus adjuntos se recogen en `deleting` y los archivos se eliminan en `deleted`, cuando la base ya confirmó la cascada.
- `app/Http/Requests/StoreMensajeRequest.php`: validación en español del destinatario (existe, está activo y no es uno mismo), asunto, cuerpo y adjuntos (solo JPG, JPEG o PNG). El código del destinatario se normaliza a su forma canónica antes de validar, así una variante en minúsculas no esquiva el autoenvío ni deja un mensaje que el destinatario no pueda abrir. El peso total se valida con una regla propia que también se puede probar por separado con `Validator::make`.
- `app/Http/Controllers/MensajeController.php` + `routes/web.php`: bandeja estilo lista, buscador de destinatarios con `fetch` (petición JavaScript sin recargar la página), selección múltiple, detalle, descarga y eliminación por bandeja. La búsqueda devuelve como máximo 10 cuentas activas y prioriza docentes, estudiantes y administradores.
- `resources/views/mensajes/index|create|show.blade.php`: bandeja única con contador de no leídos, formulario con validación de archivos en el navegador y detalle con adjuntos. `resources/views/layouts/app.blade.php` agrega «Mensajes» al menú lateral con el número de no leídos. `resources/css/custom.css` conserva los saltos de línea del cuerpo.
- Test: `tests/Feature/MensajeriaTest.php` reúne 28 casos, incluidos asunto opcional, varios destinatarios, lectura independiente, descarga para destinatarios secundarios, búsqueda limitada, eliminación por bandeja, acceso bloqueado tras borrar para remitentes y destinatarios, validaciones, adjuntos y seguridad.
- **Hallazgo que cierra:** ninguno de la auditoría (módulo nuevo solicitado en la guía de entrenamiento).
- **Resultado:** 86 passed / 427 aserciones; Pint PASS (122 archivos); `npm run build` correcto. Cambio estructural: cinco migraciones nuevas, tres modelos, un controlador y un middleware; el contexto local del proyecto fue actualizado.

### Herramientas: subagente revisor de calidad y revisión delegada
- `.opencode/agents/revisor-qa.md`: nuevo subagente de OpenCode (`mode: subagent`) que solo puede leer archivos, correr la suite con Pest, verificar el estilo con Pint (`--test`, sin modificar nada) y consultar Git en modo lectura. Revisa autorización, validaciones, seguridad, migraciones y la definición de terminado, y entrega un veredicto: APROBADO o CAMBIOS NECESARIOS, con los hallazgos por archivo y línea.
- `AGENTS.md`: la definición de terminado ahora incluye la revisión delegada: el agente principal le pasa la revisión final de cada cambio de código al subagente `revisor-qa`, muestra su veredicto junto al resultado de la suite y, si hay cambios necesarios, corrige y pide otra revisión.
- **Verificación:** YAML del subagente validado con `symfony/yaml`; `php.exe artisan test --filter=ExampleTest` → 2 passed (3 aserciones); `pint --test` → 110 archivos PASS.
- **Hallazgo que cierra:** ninguno de la auditoría (son herramientas de desarrollo, no tocan la aplicación).
- **Pendiente de este lote:** no hay cambios estructurales, así que no corresponde actualizar CONTEXTO_PROYECTO.md.

### Documentación: repaso de estilo
- Se reescribió la redacción de las entradas anteriores de este CHANGELOG, de `AGENTS.md` y de `_contexto/CONTEXTO_PROYECTO.md` para que suenen más directas. No cambian los datos: fechas, hashes, rutas, nombres de archivos, resultados de pruebas y títulos de hallazgos quedan iguales.
- No se tocó `_contexto/AUDITORIA_PROYECTO.md`, porque la regla del proyecto dice que ese documento no se reescribe: solo se le agregan notas fechadas al final.
- **Hallazgo que cierra:** ninguno de la auditoría (solo redacción).

## [2026-11-07]

### Panel de administración: formato obligatorio y mayúsculas al crear docentes
- `app/Http/Controllers/AdminController.php`: `store()` normaliza el nombre antes de validar: quita espacios repetidos, deja un solo espacio después de la coma y lo pasa a mayúsculas con `mb_strtoupper` (respeta tildes, diéresis y eñes). La regla `regex` exige el formato **APELLIDO1 APELLIDO2, NOMBRES**: dos o más apellidos antes de la coma (admite compuestos como «DE LA CRUZ GOMEZ»), solo letras españolas (Á É Í Ó Ú Ü Ñ, con apóstrofo o guion internos), coma obligatoria y al menos un nombre. El mensaje de la regla está en español: «Usa el formato APELLIDO1 APELLIDO2, NOMBRES. Ejemplo: QUISPE ROJAS, MARÍA ELENA.».
- `partirNombre()` se reemplaza por `fraccionarNombre()`: el apellido paterno son todas las palabras anteriores a la coma menos la última, el materno es la última palabra y los nombres son lo que sigue a la coma. Así, «DE LA CRUZ GOMEZ, JUAN MANUEL» se guarda como `DE LA CRUZ` / `GOMEZ` / `JUAN MANUEL`. La copia de la lógica antigua que usa la migración de reparación no se toca.
- `resources/views/admin/docentes.blade.php`: el campo «Apellidos y nombres» se pasa a mayúsculas mientras se escribe o se pega (también al recuperar `old('name')` después de un error) y muestra la ayuda «Ejemplo: QUISPE ROJAS, MARÍA ELENA».
- Test: `tests/Feature/AdminStoreTest.php` comprueba que un nombre en minúsculas se guarda en mayúsculas en `acceso` y `docentes`, que los apellidos compuestos se separan bien y que se rechazan, con mensaje visible, los nombres sin coma, con un solo apellido, con números o sin nombres. Se elimina la prueba anterior que aceptaba nombres sin coma, porque ese formato ya no es válido.
- **Hallazgo que cierra:** ninguno de la auditoría (validación solicitada en revisión funcional).
- **Resultado:** 55 passed / 286 aserciones; Pint PASS (110 archivos). Sin cambios estructurales.

### Perfil: el docente ve su nombre bloqueado y solo el administrador lo puede cambiar
- `resources/views/profile/partials/update-profile-information-form.blade.php`: con el rol D, el campo «Nombre» se muestra con candado, fondo atenuado, `readonly` y la nota «Solo el administrador puede modificar este nombre.». El foco inicial pasa al correo. El nombre se sigue viendo, pero no se puede editar.
- `app/Http/Requests/ProfileUpdateRequest.php`: a los docentes no se les aplica la regla de `name`, así que `$request->validated()` nunca incluye el nombre y una petición manipulada tampoco lo puede cambiar. Los roles administrador y usuario mantienen la edición de su nombre.
- Test: `tests/Feature/ProfileTest.php` comprueba que el docente ve el nombre bloqueado y el aviso, que un PATCH con otro nombre lo ignora (aunque el correo sí se actualiza) y que un administrador sigue pudiendo cambiar el suyo.
- **Hallazgo que cierra:** ninguno de la auditoría (restricción de edición solicitada en revisión funcional).
- **Resultado:** 57 passed / 299 aserciones; Pint PASS (110 archivos). Sin cambios estructurales.

### Perfil: mensajes de validación de contraseña en español
- `app/Http/Controllers/Auth/PasswordController.php`: el formulario «Actualizar Contraseña» ya tiene mensajes propios en español para la contraseña actual (obligatoria o incorrecta) y para la nueva (obligatoria, mínimo de caracteres y confirmación distinta). Antes salía el texto por defecto de Laravel en inglés: «The password field must be at least 8 characters.».
- Test: `tests/Feature/Auth/PasswordUpdateTest.php` comprueba que los errores se ven en español, incluido el mínimo de 8 caracteres.
- **Hallazgo que cierra:** ninguno de la auditoría (traducción solicitada en revisión de interfaz).
- **Resultado:** 58 passed / 305 aserciones; Pint PASS (110 archivos). Sin cambios estructurales.

## [2026-11-04]

### Panel de administración: crear un docente guarda también su ficha en `docentes`
- `app/Http/Controllers/AdminController.php`: `store()` ahora crea, dentro de una transacción, la cuenta en `acceso` **y** la ficha en `docentes` (`codDocente_fk` = código; apellidos y nombres separados del texto del formulario; `estado='1'`; `fecModificacion`). Antes solo insertaba en `acceso`, así que el docente no existía para horario, asistencia ni información, y al revisar la tabla `docentes` parecía que no se había guardado.
- El nombre se separa con `partirNombre()`: acepta «APELLIDO1 APELLIDO2, NOMBRES» y, si no hay coma, toma las dos primeras palabras como apellidos. La etiqueta del modal indica el formato.
- Los errores de validación ahora quedan en `storage/logs/laravel.log` (antes redirigían sin dejar rastro). En la interfaz se muestra un aviso rojo fuera del modal y el modal «Crear cuenta» se reabre con los campos marcados; antes el error quedaba escondido dentro del modal cerrado.
- `database/migrations/2026_11_04_000001_backfill_docentes_rows_from_access_accounts.php`: repara las cuentas con rol D creadas antes del arreglo que no tenían ficha en `docentes` (en la base local apareció así `D00000010`).
- Test: `tests/Feature/AdminStoreTest.php` cubre la creación en las dos tablas, el nombre con y sin coma, el rechazo de correo y código repetidos y de contraseña corta, y que el error quede visible con el modal reabierto.
- **Hallazgo que cierra:** ninguno de la auditoría (corrección funcional reportada en revisión).
- **Resultado:** 50 passed / 250 aserciones; Pint PASS (110 archivos). Cambio estructural: nueva migración de reparación; `_contexto/CONTEXTO_PROYECTO.md` actualizado.

### Login: tarjeta centrada también en ventanas bajas
- `resources/css/login.css`: se quita la regla `@media (max-height: 700px)` que, en ventanas de menos de 700 px de alto, cambiaba `align-items: center` por `flex-start` y añadía relleno, y dejaba la tarjeta pegada arriba. Ahora `.login-page` centra la tarjeta en cualquier altura; si el panel de recuperación pasa de la pantalla, el contenedor crece con el contenido y la página se desplaza.
- Test: `tests/Feature/LayoutTest.php` comprueba `align-items: center` en `.login-page` y que ya no estén `align-items: flex-start` ni `max-height: 700px`.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste visual solicitado en revisión de interfaz).
- **Resultado:** 46 passed / 221 aserciones; Pint PASS (108 archivos); `npm run build` correcto. Sin cambios estructurales.

## [2026-11-03]

### Información docente: foto por docente en la base de datos y botón «Guardar»
- `database/migrations/2026_11_03_000001_add_foto_to_docente_datos_table.php`: nueva columna `foto` (`longText`, nullable) en `docente_datos`; `app/Models/DocenteDato.php` la añade a `$fillable`.
- `app/Http/Controllers/InformacionController.php` + `routes/web.php`: `GET /api/informacion` devuelve `datosPersonales.foto` y el nuevo `PUT /api/informacion/foto` (`informacion.foto.update`) valida una imagen `data:image/(png|jpeg|webp);base64…` de hasta 1 000 000 caracteres y la guarda solo para el docente autenticado con `updateOrCreate`.
- `resources/views/informacion/docente.blade.php`: se elimina `localStorage`, porque la clave global `fotoDocente` compartía la foto entre todas las cuentas del mismo navegador. Al elegir un archivo se reduce con canvas a 600 px, se muestra la vista previa y se envía al endpoint. El botón «Actualizar» pasa a «Guardar» (`fa-save`) y queda después de «Generar PDF» y «Excel».
- **Por qué:** la foto se guardaba en el navegador con una clave única y, al entrar con otro docente, se veía la foto del anterior; además se perdía al borrar los datos del navegador o al cambiar de equipo.
- Regresión: `tests/Feature/InformacionTest.php` comprueba que la foto del docente A no aparece en la cuenta del docente B, que se rechaza un valor que no sea imagen y el nuevo orden de botones, sin `localStorage`.
- **Hallazgo que cierra:** ninguno de la auditoría (corrección funcional reportada en revisión).
- **Resultado:** 45 passed / 218 aserciones; Pint PASS (108 archivos). Cambio estructural: nueva columna y endpoint; `_contexto/CONTEXTO_PROYECTO.md` actualizado.

### Interfaz: escala 0,8 para que al 100 % de zoom se vea como antes al 80 %
- `resources/css/custom.css`: la base tipográfica pasa de `html { font-size: 18px }` a `font-size: 90 %` (≈14,4 px con la base estándar del navegador). Todo lo que usa `rem` (Bootstrap incluido) se reduce ×0,8 solo.
- `resources/views/layouts/app.blade.php`: se escalan los valores fijos que no dependen de `rem`: menú lateral `250px → 200px` (ancho, `translateX` y `margin-left`), botón de cierre `44px → 36px`, icono del menú `20px → 16px`, avatar `40px → 32px` y nombre `max-width: 280px → 224px`.
- `resources/views/layouts/guest.blade.php`: base de registro y recuperación de contraseña a `90 %`.
- `resources/css/login.css`: cuerpo, entradas y botón `18px → 14.4px`; título `25px → 20px`; subtítulo `15px → 12px`; textos auxiliares `14px → 11.2px`; tarjeta `380px → 304px`, con relleno `30px → 24px`, radios `10px → 8px` y `5px → 4px`, y separaciones proporcionales.
- **Por qué:** el portal estaba diseñado sobre una base de 18 px y se compensaba con el zoom por sitio del navegador al 80 %. Ahora el diseño no depende del zoom guardado: al 100 % conserva el tamaño efectivo de 14,4 px.
- Los bordes, sombras y microanimaciones de 1–3 px no se escalan porque no cambian la percepción de tamaño. Los PDF de `resources/views/exportaciones/pdf/` usan px de impresión y quedan intactos. Los anchos fijos de las columnas de tabla se mantienen como sugerencias de maquetación.
- Test: `tests/Feature/LayoutTest.php` comprueba la base al 90 % en el tema y en el layout de invitados, el menú de 200 px, la tarjeta de 304 px y los tamaños tipográficos del login.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste visual solicitado en revisión de interfaz).
- **Resultado:** 42 passed / 202 aserciones; Pint PASS (106 archivos); `npm run build` correcto. Sin cambios estructurales.

## [2026-10-31]

### Panel de administración: resumen de docentes compacto
- `resources/views/admin/docentes.blade.php`: las tres tarjetas de totales pasan a una fila compacta con `row row-cols-1 row-cols-md-3 g-2 mb-3`. Cada tarjeta baja su relleno a `py-2 px-3`; el icono pasa de `fa-2x` con `p-3` a `fa-lg` con `p-2`; el número y la etiqueta comparten una línea (`d-flex align-items-baseline gap-2`). La altura aproximada baja de 100 px a menos de 60 px y las tres caben en una línea desde el punto de corte `md`.
- **Por qué:** el resumen es informativo y ocupaba demasiado espacio vertical antes de los filtros y de la tabla.
- Test: `tests/Feature/AdminSummaryTest.php` comprueba la fila compacta, los iconos pequeños, el número y la etiqueta en la misma línea y que ya no esté el tamaño anterior.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste visual solicitado en revisión de interfaz).
- **Resultado:** 41 passed / 194 aserciones; Pint PASS (106 archivos). Sin cambios estructurales.

### Panel de administración: filtrado en vivo sin recargar la página
- `routes/web.php` + `app/Http/Controllers/AdminController.php`: nueva ruta `GET /admin/docentes/lista` (`admin.docentes.lista`, protegida con `auth` y `admin`) que devuelve solo la tarjeta de docentes. La consulta se mueve a `filtrarDocentes()` y la usan la página completa y el fragmento, sin duplicar reglas.
- `resources/views/admin/_lista-docentes.blade.php`: fragmento con la tarjeta, la tabla, la paginación y los modales de restablecer contraseña. `resources/views/admin/docentes.blade.php` lo incluye dentro de `#listaDocentes` y deja los filtros fuera del bloque que se reemplaza, así no se pierden el foco ni el texto del buscador.
- `resources/views/admin/docentes.blade.php`: el filtrado usa `fetch` + `AbortController` + `debounce` de **400 ms**, con `history.replaceState` para mantener la URL de la página completa. Se interceptan el envío del formulario, la «X», el select de estado, «Eliminar filtros» y la paginación. Si falla la red, se usa la navegación normal. El resultado se anuncia en una región `aria-live`.
- **Por qué:** antes, cada tecla terminaba en un `form.submit()` que recargaba toda la página, interrumpía la escritura y perdía el foco; el retardo de 500 ms no evitaba la recarga.
- **Interfaz:** los filtros pasan justo encima de la tarjeta «Docentes» y se compactan (`col-lg-4` buscador, `col-lg-3` estado). La insignia de registros deja el gris (`bg-secondary`) y usa la paleta informativa del tema (`bg-info`); muestra «1 registro» en singular. `resources/css/custom.css` añade el estado de carga `#listaDocentes.is-loading`.
- **Barra superior:** el nombre deja de cortarse a una línea con puntos suspensivos y se muestra en dos líneas, con `title` y `aria-label`. El avatar pasa a 40 px, con degradado celeste del tema, borde, sombra e iniciales de las dos primeras palabras (`resources/views/layouts/app.blade.php`).
- Test: `tests/Feature/AdminFilterTest.php` cubre el filtrado en vivo, el fragmento, la restricción a administradores, la insignia y el botón de limpiar; `tests/Feature/LayoutTest.php` cubre el nombre completo y el avatar.
- **Hallazgo que cierra:** ninguno de la auditoría (mejoras de usabilidad solicitadas en revisión de interfaz).
- **Resultado:** 40 passed / 185 aserciones; Pint PASS (105 archivos); `npm run build` correcto. Sin cambios estructurales.

### Panel de administración: búsqueda automática con «X» para vaciar el campo
- `resources/views/admin/docentes.blade.php`: el campo de búsqueda recibe `id="busquedaDocentes"` y una «X» (`id="btnLimpiarBusqueda"`) que aparece solo cuando hay texto. Al pulsarla se vacía el campo y se envía el formulario. El evento `input` programa un envío **500 ms** después de la última tecla, así que también filtra al borrar. Enter y la lupa siguen funcionando. «Eliminar filtros» sigue siendo el único que limpia búsqueda y estado a la vez.
- **Por qué:** se pidió filtrar sin pulsar Enter y dejar la limpieza total de los filtros solo para «Eliminar filtros».
- Test: `tests/Feature/AdminFilterTest.php` comprueba la «X» oculta sin texto, visible con `?search=...` y la presencia del autoenvío.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste de usabilidad solicitado en revisión de interfaz).
- **Resultado:** 35 passed / 161 aserciones; Pint PASS (105 archivos). Sin cambios estructurales.

### Panel de administración: botón «Eliminar filtros» a la derecha
- `resources/views/admin/docentes.blade.php`: la «X» deja de estar dentro del buscador y de aparecer solo con texto; pasa a ser un botón de texto **«Eliminar filtros»** al final de la fila, siempre visible, con `title` y `aria-label` del mismo texto. Enlaza a `route('admin.docentes')` sin parámetros, así que limpia búsqueda y estado a la vez. La fila queda `col-md` (buscador) + `col-md-4` (estado) + `col-md-auto` (botón).
- `resources/css/custom.css`: nueva clase `.btn-clear-filters` sobre la paleta cálida (`--warn-text`, `--warn-bg`, `--warn-line`), distinta del celeste de las acciones principales; al pasar el cursor se rellena con ese tono.
- **Por qué:** se pidió un control visible para volver a la lista completa cuando solo se había cambiado el estado, con texto en lugar de una «X» y un color que lo distinga sin competir con la acción principal.
- Test: `tests/Feature/AdminFilterTest.php` comprueba el botón sin filtros, con `?estado=desactivados` y los estilos cálidos en `custom.css`.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste de usabilidad solicitado en revisión de interfaz).
- **Resultado:** 34 passed / 156 aserciones; Pint PASS (105 archivos); `npm run build` correcto. Sin cambios estructurales.

### Panel de administración: el icono de búsqueda ahora es un botón
- `resources/views/admin/docentes.blade.php`: la lupa del buscador pasa de `<span class="input-group-text">` a `<button type="submit" class="input-group-text" title="Buscar" aria-label="Buscar">`. Al pulsarla se envía el formulario igual que con **Enter**, que sigue funcionando.
- **Por qué:** al quitar el botón «Filtrar», la búsqueda quedó sin un control visible para ejecutarla.
- Test: `tests/Feature/AdminFilterTest.php` verifica que el botón de búsqueda se renderiza.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste de usabilidad solicitado en revisión de interfaz).
- **Resultado:** 33 passed / 151 aserciones; Pint PASS (105 archivos). Sin cambios estructurales.

### Panel de administración: filtro de estado inmediato
- `resources/views/admin/docentes.blade.php`: se elimina el botón **Filtrar** y su columna; el `<select name="estado">` ahora envía el formulario con `onchange="this.form.submit()"`. La búsqueda sigue con **Enter** (envío implícito del formulario, que tiene un solo campo de texto) y el enlace para limpiar la búsqueda no cambia.
- **Por qué:** el filtro pedía un clic extra; ahora, al elegir «Todos los estados», «Solo activos» o «Solo desactivados», la lista se actualiza al instante.
- Test: `tests/Feature/AdminFilterTest.php` verifica que el panel ya no renderiza el botón, que el select dispara el envío y que `?estado=desactivados` sigue filtrando por la columna `activo`.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste de usabilidad solicitado en revisión de interfaz).
- **Resultado:** 33 passed / 150 aserciones; Pint PASS (105 archivos). Sin cambios estructurales.

### Corrección: AlertifyJS no cargaba por una ruta de CDN incorrecta
- `resources/views/layouts/app.blade.php` (línea 414): la etiqueta `<script>` apuntaba a `https://cdn.jsdelivr.net/npm/alertifyjs@1.14.0/alertify.min.js`, que da **404**; se corrige a `https://cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/alertify.min.js` (200, 37 KB). Los dos CSS ya usaban la ruta correcta y no se tocaron.
- **Por qué:** sin la librería, `confirmarAccion()` caía al `confirm()` nativo del navegador (la ventana «entrenamiento.test dice») y las 42 llamadas a `alertify.success/error/warning` lanzaban `ReferenceError`. En el guardado de asistencia, la excepción cortaba la cadena antes de `renderizarAsistenciaAlumnos()` y la tabla no se refrescaba aunque el PUT se guardara. Según `git blame`, la ruta rota viene del commit `f8dd948` (26/08/2026).
- Test de regresión: `tests/Feature/LayoutTest.php` → `layout loads AlertifyJS from the build path of the CDN`, que comprueba la ruta `build/` en el HTML renderizado y que la ruta rota ya no esté.
- **Hallazgo que cierra:** ninguno de la auditoría (defecto de integración detectado en revisión de interfaz; el hallazgo «CDN sin SRI» sigue abierto).
- **Resultado:** 31 passed / 143 aserciones; Pint PASS (104 archivos). Sin cambios estructurales.

## [2026-10-28]

### Tipografía: pantallas de autenticación a 18 px
- `resources/views/layouts/guest.blade.php`: la base `html` pasa a **18 px**, igual que el portal y el login; registro, verificación y confirmación escalan sus etiquetas y campos con `rem`.
- **Por qué:** eran las últimas pantallas con base de 16 px y el cambio se notaba al pasar del login al registro. No hay archivos ni dependencias nuevas.
- Test: `tests/Feature/LayoutTest.php` verifica la base de 18 px en el layout guest.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 140 aserciones; Pint PASS.

### Recuperación de contraseña asistida por el administrador
- `resources/views/auth/login.blade.php`: «¿Olvidaste tu contraseña?» ya no lleva al formulario de correo; muestra los pasos para contactar al administrador, recibir una contraseña temporal e ingresar con ella.
- `resources/css/login.css`: estilos del desplegable y ajuste para pantallas de menos de 700 px de alto, para que el panel no se corte.
- `routes/auth.php`: se quitan las rutas públicas de auto-reseteo (`password.request`, `password.email`, `password.reset` y `password.store`); se eliminan `PasswordResetLinkController`, `NewPasswordController` y las vistas `forgot-password` y `reset-password`, que quedaban sin uso.
- `resources/views/admin/docentes.blade.php`: el modal de restablecimiento le recuerda al administrador comunicar la contraseña temporal y al docente cambiarla en «Mi Cuenta → Actualizar Contraseña».
- **Por qué:** el login es por `codAcceso`, no por email, y `MAIL_MAILER=log` no envía correos reales; el enlace de reseteo nunca llegaba. El flujo correcto es: el administrador genera la contraseña temporal y el docente la cambia al entrar.
- Test: `tests/Feature/Auth/PasswordRecoveryTest.php` cubre las instrucciones del login, el 404 de las rutas retiradas, el aviso del administrador y el flujo completo de restablecimiento y cambio de contraseña.
- **Hallazgo que cierra:** «`MAIL_MAILER=log`: verificación de email y reseteo de contraseña no envían correo real» (el reseteo por correo deja de ser la vía de recuperación).
- **Resultado:** 30 passed / 139 aserciones; Pint PASS.

### Tipografía: Lora con el cuerpo a 450
- `resources/css/custom.css`: el cuerpo y los controles pasan de 400 a **450**; los títulos siguen en 600 y los botones y etiquetas en 500. Lora es una fuente variable (un solo archivo con varios grosores), así que no se añaden archivos ni dependencias.
- `resources/css/login.css`: el mismo ajuste en el cuerpo, los campos y el botón del login.
- `resources/views/layouts/guest.blade.php`: las pantallas de registro, recuperación y verificación heredan el 450.
- **Por qué:** en 400, Lora se veía tenue en pantallas grandes. Se compararon las variantes 400/600, 450/600, 500/650 y 450/650 con texto real del portal y se eligió **450/600** por ser el paso más discreto y mantener la jerarquía.
- Test: `tests/Feature/LayoutTest.php` verifica el 450 en el cuerpo y los controles, el 600 de los títulos y el mismo peso en el login y en las pantallas de autenticación.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 113 aserciones; Pint PASS.

### Tipografía: Lora con el cuerpo a 500 (variante firme)
- `resources/css/custom.css`: el cuerpo y los controles suben de 450 a **500**; los títulos pasan de 600 a **650**; botones, etiquetas, insignias y pestañas activas a **550**; las cabeceras de tabla y el título de los modales a **650**.
- `resources/css/login.css`: cuerpo y campos a **500**; botón a **550**. El título y las etiquetas del login mantienen su énfasis (700) por el fondo oscuro.
- `resources/views/layouts/guest.blade.php`: registro y recuperación de contraseña a **500**.
- `resources/views/layouts/app.blade.php`: el título del logo lateral sube a **650**; el nombre y el avatar de la barra superior a **550**, para que no queden con el peso anterior.
- **Por qué:** después de la variante B se pidió seguir con la **C** para ver un texto más firme antes de la evaluación. Es un cambio de valores reversible; no añade archivos ni dependencias.
- Test: `tests/Feature/LayoutTest.php` verifica el 500 del cuerpo y los controles, el 650 de los títulos y las cabeceras, el 550 de botones, etiquetas e insignias, y el login a 500/550.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 120 aserciones; Pint PASS.

### Tipografía: Lora un paso más (cuerpo 550)
- `resources/css/custom.css`: cuerpo y controles a **550**; títulos, cabeceras de tabla y título de modales a **675**; botones, etiquetas, insignias y pestañas activas a **600**.
- `resources/css/login.css`: cuerpo y campos a **550**; botón a **600**. El título y las etiquetas del login siguen en 700.
- `resources/views/layouts/app.blade.php`: logo lateral a **675**; nombre y avatar de la barra superior a **600**.
- `resources/views/layouts/guest.blade.php`: texto base a **550**; etiquetas de Breeze a **600**, con un selector que gana a la clase `font-medium` de Tailwind.
- **Por qué:** después de la variante C se pidió seguir subiendo el cuerpo y, si hacía falta, los títulos. Se sube un escalón y se mantienen tres niveles: cuerpo 550, etiquetas 600 y títulos 675. Sin archivos ni dependencias nuevas.
- Test: `tests/Feature/LayoutTest.php` verifica el 550 del cuerpo y los controles, el 675 de los títulos y las cabeceras, el 600 de botones, etiquetas e insignias, y la etiqueta de registro en 600.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 122 aserciones; Pint PASS.

### Tipografía: pesos reales de Lora (cuerpo 600, títulos 700)
- `resources/css/custom.css`: cuerpo y controles a **600**; títulos, cabeceras de tabla y título de modales a **700**; botones, etiquetas, insignias y pestañas activas se quedan en **600**.
- `resources/css/login.css`: cuerpo y campos a **600**; botón a **600**; título y etiquetas en 700.
- `resources/views/layouts/guest.blade.php`: texto base a **600**; etiquetas de Breeze a **600**.
- `resources/views/layouts/app.blade.php`: logo lateral a **700**; nombre y avatar de la barra superior a **600**.
- **Por qué:** el archivo de Lora es variable (eje `wght` 400–700) y acepta 550/675, pero a 16 px esos pasos intermedios cambian menos del 2 % de los píxeles y no se notan. Se pasa a las instancias reales **600 (SemiBold)** y **700 (Bold)** para que el aumento se vea y se pueda verificar. Sin archivos ni dependencias nuevas.
- Test: `tests/Feature/LayoutTest.php` verifica el 600 del cuerpo y los controles, el 700 de los títulos y las cabeceras, el 600 de botones, etiquetas e insignias, y el registro a 600.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 121 aserciones; Pint PASS.

### Tipografía: base de 18 px en todo el portal
- `resources/css/custom.css`: `html` pasa de 16 px a **18 px**; como el cuerpo, las tablas, los formularios y los títulos usan `rem`, todo escala en la misma proporción. El cuerpo se queda en **600** y los títulos en **700**.
- `resources/css/login.css`: el login sube a **18 px** de base; título a **25 px**, subtítulo a **15 px**, errores y recuperación a **14 px**, campos y botón a **18 px**.
- **Por qué:** los pesos 550/675 no se notaban a 16 px y, después de pasar a 600/700, se pidió más tamaño. Subir la base es el cambio con más efecto visual y mantiene la coherencia entre pantallas. Sin archivos ni dependencias nuevas.
- Test: `tests/Feature/LayoutTest.php` verifica la base de 18 px y los tamaños del login (18/25 px).
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 126 aserciones; Pint PASS.

## [2026-10-27]

### Mejora de usabilidad: botón de cierre del sidebar
- `resources/views/layouts/app.blade.php`: botón «X» (`#sidebarClose`) dentro del sidebar, visible en todas las pantallas (en móvil, el panel tapaba al botón hamburguesa y solo se cerraba tocando la franja del overlay). CSS: 44×44 px táctil, `hover` y `focus-visible`. JS: conectado a `cerrarSidebar()` (`stopPropagation` para no disparar el overlay). Test: `tests/Feature/LayoutTest.php`.
- **Hallazgo que cierra:** ninguno de la auditoría (mejora de usabilidad detectada en revisión de la interfaz; propuesta del practicante).
- **Resultado:** 26 passed / 65 aserciones; Pint PASS.

### Animación del menú y flecha de cierre
- `resources/views/layouts/app.blade.php`: la hamburguesa (`#sidebarToggle`) se anima al pulsarla (giro de 90° + rebote, 0,3 s, y se puede repetir si se pulsa seguido); el cierre del sidebar pasa de «X» a flecha (`fa-chevron-left`), que se mueve al pasar el ratón; el botón de cierre tiene `focus-visible`. Los dos efectos se desactivan si el sistema pide `prefers-reduced-motion` (reducir movimiento).
- Test actualizado: `tests/Feature/LayoutTest.php` verifica `aria-label="Ocultar menú"` y el icono `fa-chevron-left`.
- **Hallazgo que cierra:** ninguno de la auditoría (detalle visual solicitado en revisión de la interfaz).
- **Resultado:** 26 passed / 66 aserciones; Pint PASS.

### Menú: nombre único y cierre de sesión animado
- `resources/views/layouts/app.blade.php`: «Usuarios / Docentes» pasa a **«Docentes»** en el menú lateral; el icono de «Cerrar Sesión» (`fa-sign-out-alt`) se mueve a la derecha al pasar el ratón y se hunde un poco al pulsarlo.
- `resources/views/admin/docentes.blade.php`: el título de la tabla también pasa de «Usuarios / Docentes» a **«Docentes»**.
- Test: `tests/Feature/LayoutTest.php` verifica la etiqueta nueva en el panel de administración y que ya no exista el nombre doble.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste de nomenclatura y detalle visual pedidos en revisión de interfaz).
- **Resultado:** 27 passed / 69 aserciones; Pint PASS.

### Microinteracciones de crecimiento en todo el sistema
- `resources/css/custom.css`: sistema global (transición de 0,22 s) para que los elementos interactivos crezcan al pasar el cursor:
  - Menú lateral: el icono crece 1,22 y el texto 1,05; «Cerrar Sesión» desliza el icono 4 px hacia la salida y lo agranda.
  - Botones y menús desplegables: el icono crece 1,18.
  - Accesos rápidos: icono 1,18, título 1,03 y flecha que se mueve 4 px.
  - Tarjetas enlazadas: se elevan 3 px con sombra suave y su icono principal crece 1,1.
  - Títulos y cabeceras de tarjeta: icono 1,12; contadores 1,15; avatar 1,08; hamburguesa 1,12.
- `resources/views/layouts/app.blade.php`: se quitaron las reglas puntuales del icono `fa-users-cog` y del cierre de sesión, que ahora están centralizadas en el tema.
- **Accesibilidad:** con `prefers-reduced-motion` (reducir movimiento) se anulan transiciones y transformaciones; los cambios de color se mantienen.
- Test: `tests/Feature/LayoutTest.php` comprueba los selectores y valores clave del tema global, además de la etiqueta «Docentes».
- **Hallazgo que cierra:** ninguno de la auditoría (detalle visual solicitado en revisión de la interfaz).
- **Resultado:** 28 passed / 77 aserciones; Pint PASS.

### Tipografía: Lora en todo el texto
- `public/fonts/lora/`: se autoaloja un único `woff2` variable (37 KB) que cubre los pesos 400 a 700, con la licencia `OFL.txt`; no se usa CDN ni se añaden dependencias de `npm`.
- `resources/css/custom.css`: **Lora** en el cuerpo, los títulos, el menú, las tablas y los formularios. Se quitan Corbel y Candara; los respaldos son Georgia y Times New Roman. Se declara `@font-face` con `font-weight: 400 700` y `font-display: swap`; `body` usa `font-variant-numeric: lining-nums` para que las cifras (contadores, fechas y códigos) queden alineadas. Los controles de formulario heredan la fuente.
- `resources/views/layouts/app.blade.php`: `--font-body` y `--font-heading` apuntan a Lora; se mantiene el `preload` del archivo variable.
- `resources/css/login.css` y `auth/login.blade.php`: cuerpo, etiquetas, campos, botón y título en Lora. Los campos y el botón pasan a 16 px para que Lora no se vea diminuta; la tarjeta se queda en 380 px y el título en 23 px para que no se parta en dos líneas.
- `resources/views/layouts/guest.blade.php`: se quitan Figtree y el CDN de Bunny Fonts; las pantallas de registro, recuperación y verificación de contraseña también usan Lora autoalojada, con su propio `@font-face` para que el navegador registre el archivo.
- **Por qué:** se pidió que todo el texto use **Lora** porque Corbel no convencía. Lora se ve más cuidada y sus cifras alineadas evitan el problema de Candara; se dejan los respaldos Georgia y Times New Roman por si el `woff2` no carga.
- Test: `tests/Feature/LayoutTest.php` verifica Lora en cuerpo y títulos, que no estén Corbel ni Candara, `lining-nums` en el cuerpo, la precarga, la existencia de los archivos y que las vistas de autenticación no usen Bunny Fonts ni Figtree.
- **Hallazgo que cierra:** ninguno de la auditoría (ajuste tipográfico solicitado en revisión de interfaz).
- **Resultado:** 30 passed / 106 aserciones; Pint PASS.

## [2026-10-24]

### Parches de seguridad PHP/Laravel (aviso CISA del 21/10/2026)
- **PHP 8.3.33 → 8.3.36** (corrige CVE-2026-109618 y CVE-2026-109619, «php2shell», ejecución remota de código, CVSS 9.2): nueva carpeta `php-8.3.36-Win32-vs16-x64` en Laragon (el 8.3.33 queda intacto como respaldo). SHA-256 del ZIP oficial: `0606810ff8fc232406aaab677b760e06af93a63a366d33ff738d4ce90501dfa5`.
  - `php.ini` heredado del 8.3.33, con `extension_dir` reanclado a la nueva carpeta y la mitigación `session.upload_progress.enabled = 0` (CVE-2026-115560).
  - `laragon.ini` (`Version=`) y `etc/apache2/mod_php.conf` (`LoadModule`/`PHPIniDir`) reanclados a 8.3.36. Respaldos: `laragon.ini.bak-2026-10-24` y `mod_php.conf.bak-2026-10-24`. Hay que reiniciar los servicios de Laragon para que Apache cargue la versión nueva.
- **Laravel framework v12.67.0 → v12.70.1** (`composer update laravel/framework --with-dependencies`): cubre el TokenGuard (GHSA-f9x3-7vq9-cph6, no aplica al proyecto porque no usa token guard) y el XSS en páginas de depuración (CVE-2026-102279, aplicable con `APP_DEBUG=true`).
- **symfony/yaml v7.4.15 → v7.4.21** (`composer update symfony/yaml`): corrige CVE-2026-109413 (recursión sin límite al leer YAML, detectado con `composer audit`).
- **Verificación:** suite completa 25 passed / 62 aserciones (PHP 8.3.36), Pint 105 archivos PASS, 42 extensiones PHP idénticas entre versiones, `composer audit` sin advisories.
- **Repositorio:** solo se versionó `composer.lock` (el historial remoto en GitLab y la configuración del remoto no cambiaron).
- **Hallazgo que cierra:** ninguno de la auditoría (mejora de entorno citada en la auditoría como «PHP desactualizado / avisos de seguridad 2026-10»).

## [2026-10-14]

### Suite de tests ejecutable
- `phpunit.xml`: SQLite en memoria → MariaDB de prueba `db_entrenamiento_test` (`DB_CONNECTION=mysql`, `DB_URL=""`). La base se crea aparte; `RefreshDatabase` hace `migrate:fresh`, así que nunca hay que apuntar a `db_entrenamiento`.
- Tests alineados al modelo `Acceso` (PK `codAcceso`, contraseña en `clave`):
  - `tests/Feature/Auth/PasswordUpdateTest.php`: `$user->refresh()->password` → `$user->refresh()->clave`.
  - `tests/Feature/Auth/EmailVerificationTest.php`: `'id' => $user->id` → `$user->codAcceso`.
- **Hallazgo que cierra:** «La suite de tests no puede ejecutarse» (PHP sin `pdo_sqlite` con SQLite en memoria).
- **Resultado:** 25 passed / 0 failed (~12 s).

### Corrección de bug: 500 al editar el perfil
- `app/Http/Requests/ProfileUpdateRequest.php`: `Rule::unique(Acceso::class)->ignore($this->user()->codAcceso, 'codAcceso')`; antes usaba la columna por defecto `id`, que no existe en la tabla `acceso`.
- **Hallazgo que cierra:** «Bug 500 al editar perfil» (nuevo: se detectó al ejecutar la suite de tests y se registró después como hallazgo nuevo).

### Limpieza
- `.gitignore`: se añaden `/opencode.json` y `/_contexto/` (documentos privados, no se publican).
- **Hallazgo que cierra:** «`opencode.json` sin versionar ni en `.gitignore`».

### Documentación
- `AGENTS.md`: stack realineado al código (Bootstrap por CDN, `fetch` nativo, AlertifyJS, Font Awesome, FullCalendar; Tailwind + Alpine solo en auth), nota explícita de que jQuery/Select2/SweetAlert2/PaginationJS no se usan, entrada de Vite `resources/css/custom.css`, el aviso de que los tests corren sobre MariaDB y la nueva sección **«Definición de terminado»**.
- **Hallazgo que cierra:** «`AGENTS.md` desactualizado» (documentaba jQuery/Select2/SweetAlert2/PaginationJS que no se usan).

### Pendiente de este lote
- Sin cambios estructurales, así que no corresponde actualizar CONTEXTO_PROYECTO.md.
