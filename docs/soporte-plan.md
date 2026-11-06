# Módulo de Soporte (tickets): plan de trabajo

Cada bloque termina en **un commit corto** (idealmente menos de 20 archivos). Al terminar un bloque se marcan sus casillas, se hace el commit y se avisa antes del push.

## Reglas de trabajo

- [ ] Marcar cada casilla apenas se termina, no al final.
- [ ] Un bloque = un commit. Nunca mezclar bloques.
- [ ] Mensajes de commit en español, formato `feat(soporte): ...`.
- [ ] Las pruebas del módulo van en `.gitignore` y no se suben (`tests/Feature/Support/`, `tests/Support/`).
- [ ] Antes de cada commit: `php -l` de lo editado y pruebas del bloque en verde.
- [ ] El push lo hace el usuario o se hace solo cuando él lo pida.

## Decisiones tomadas

- Módulo autónomo: modelos, servicios, correos, rutas, vistas y permisos propios. Solo comparte `users` y el login.
- Clientes: cualquier usuario autenticado, sin permiso; cada uno ve solo sus tickets (`requester_id`).
- Equipo con 4 permisos, sin rol nuevo: `support.agent`, `support.manage`, `support.reports`, `support.settings`.
- La prioridad la fija el agente. El ticket nace "Sin definir".
- Estados: abierto, asignado, en proceso, en espera del cliente, resuelto, cerrado.
- El agente resuelve; el tiempo cierra tras una ventana de 3 días (ajustable). Si el cliente responde dentro de la ventana, se reabre solo. El agente solo cierra a mano por spam o duplicado. El cliente nunca cierra.
- Un agente nunca atiende un ticket que él mismo creó. Tickets o adjuntos ajenos responden 404.
- SLA en horas hábiles: primera respuesta por categoría, resolución por prioridad.
- Adjuntos: PDF, Office, JPG, PNG, ZIP, RAR. Máx. 10 MB por archivo y 5 por mensaje, en disco privado.
- Interfaz con componentes sueltos de Filament (forms, tables, infolists, actions, notifications) dentro del layout actual. Sin instalar el panel.
- Solo la conversación, la línea de tiempo y la bitácora quedan en Blade.
- Pruebas: SQLite en memoria y MySQL de Herd (base `compliance_alena_test`, solo bases terminadas en `_test`).

---

## Bloque 0: preparación

- [x] Agregar las carpetas de pruebas del módulo al `.gitignore`.
- [x] Base de pruebas `SupportTestCase` (SQLite en memoria, modo MySQL de Herd con guarda `_test`).
- [x] Prueba de humo de la infraestructura (4 pruebas en verde en SQLite y en MySQL de Herd; la guarda rechaza `compliance_alena`).
- Commit: `chore(soporte): plan de trabajo y pruebas locales ignoradas` (`.gitignore` y este plan; las pruebas no se suben)

## Bloque 1: base de datos y modelos

- [x] Migración con 8 tablas: tickets, mensajes, adjuntos, eventos, categorías, ajustes, control de atención, respuestas rápidas.
- [x] Enums: estado, prioridad, motivo de cierre, permisos.
- [x] Modelos: Ticket, Category, Message, Attachment, Event, AttentionLog, CannedResponse, Setting (con valores por defecto).
- [x] Probar migración en SQLite y en MySQL de Herd (21 pruebas; en MySQL también rollback y re-aplicación limpia).
- Commit: `feat(soporte): tablas, enums y modelos del módulo de tickets`

## Bloque 2: política de acceso y permisos

- [x] `TicketPolicy` (ver, responder, notas internas, asignarse, reasignar, trabajar, cerrar, reabrir, calificar, adjuntos).
- [x] `SupportServiceProvider` y registro en `bootstrap/providers.php`.
- [x] `SupportSeeder`: 4 permisos y 6 categorías con campos adicionales (idempotente; no asigna permisos a ningún rol).
- [x] Pruebas de la política (cliente ajeno, agente que es solicitante, supervisor, permiso por rol) y del seeder: 21 pruebas nuevas, verdes en SQLite y MySQL de Herd.
- Commit: `feat(soporte): política de acceso, permisos y datos iniciales`

## Bloque 3: servicios de apoyo

- [x] `TicketSlaService` (horas hábiles).
- [x] `TicketEventRecorder` (bitácora).
- [x] `TicketAttachmentService` (extensión, MIME real, tamaño, cantidad, nombre aleatorio, limpieza de huérfanos).
- [x] Pruebas: fines de semana, fuera de horario, archivos `.php`/`.exe`/doble extensión/MIME falso (64 pruebas nuevas; 106 en total, verdes en SQLite y MySQL de Herd).
- Commit: `feat(soporte): servicios de SLA, bitácora y adjuntos`

## Bloque 4: servicio de tickets

- [x] `TicketService`: crear (valida campos de la categoría y ticket relacionado), responder (reapertura automática en la ventana), calificar.
- [x] Autorización repetida con la fila bloqueada y notificaciones tras el commit (`NotifiesAfterCommit`).
- [x] Pruebas, incluida ventana vencida y falla de correo (112 pruebas nuevas; 218 en total, verdes en SQLite y MySQL de Herd).
- Se adelantaron dos piezas mínimas que este bloque necesita: esqueleto de `TicketNotificationService` (lo implementa el bloque 6) y `TicketWorkflowService::applyReopen` (el bloque 5 agrega el resto de la clase).
- Commit: `feat(soporte): servicio de creación, respuesta y calificación de tickets`

## Bloque 5: asignación y flujo de estados

- [x] `TicketAssignmentService`: asignarse (atómico), reasignar, liberar huérfanos.
- [x] `TicketWorkflowService`: cambiar estado y prioridad, resolver, cierre manual, reabrir, cierre por tiempo.
- [x] Fila en `support_attention_log` al resolver.
- [x] Pruebas: asignación concurrente, transiciones inválidas, cierre idempotente (175 pruebas nuevas, 89 de ellas adversariales escritas solo desde la especificación; 393 en total, verdes en SQLite y MySQL de Herd).
- Commit: `feat(soporte): asignación y flujo de estados de tickets`

## Bloque 6: correos

- [x] `TicketNotificationService` y correo genérico en cola.
- [x] Vista de correo.
- [x] 9 avisos: creado, nuevo sin asignar, asignado, cambio de estado, respuesta, resuelto, reabierto, cerrado, recordatorio (más resúmenes de escalamiento, pendientes, huérfanos y exceso de reaperturas para el equipo).
- [x] Pruebas: destinatarios, sin notas internas, un fallo no rompe el flujo (27 pruebas nuevas).
- Commit: `feat(soporte): notificaciones por correo`

## Bloque 7: tareas programadas

- [ ] Comandos: cierre por tiempo, recordatorios, escalamiento, resumen horario, liberar huérfanos.
- [ ] Registro en `routes/console.php` con `withoutOverlapping()->onOneServer()`.
- [ ] Pruebas de idempotencia.
- Commit: `feat(soporte): comandos programados del módulo`

## Bloque 8: rutas, menú y layout

- [ ] `routes/support.php` y carga en `bootstrap/app.php`.
- [ ] `SupportController` (delgado) y vistas contenedoras.
- [ ] Entradas del menú lateral (cliente, administración, reportes, configuración).
- [ ] Contenedor de notificaciones de Filament en el layout.
- [ ] Pruebas de rutas: invitado, cliente, agente, supervisor; 404 en tickets ajenos.
- Commit: `feat(soporte): rutas, menú y notificaciones en el layout`

## Bloque 9: cliente, lista de tickets

- [ ] Filament Table: código, asunto, categoría, estado, prioridad, agente, fecha.
- [ ] Filtros y búsqueda segura; solo sus tickets.
- Commit: `feat(soporte): lista de tickets del cliente`

## Bloque 10: cliente, nuevo ticket

- [ ] Filament Form con campos dinámicos por categoría.
- [ ] Adjuntos y ticket relacionado (solo cerrados propios).
- [ ] Límite de 10 tickets por hora, contado antes de ejecutar.
- Commit: `feat(soporte): formulario de nuevo ticket del cliente`

## Bloque 11: cliente, detalle

- [ ] Cabecera (Infolist), conversación y línea de tiempo (Blade).
- [ ] Responder con adjuntos (30 por hora), aviso de ventana, calificar, crear ticket relacionado.
- [ ] Pruebas: ajeno 403/404, sin notas internas, sin cierre por el cliente.
- Commit: `feat(soporte): detalle del ticket para el cliente`

## Bloque 12: equipo, bandejas

- [ ] Sin asignar, mis tickets, todos.
- [ ] Acciones asignarme y reasignar; columna SLA; prioridad "Sin definir".
- Commit: `feat(soporte): bandejas del equipo de soporte`

## Bloque 13: equipo, detalle del ticket

- [ ] Infolists del ticket, solicitante y seguimiento; conversación y bitácora.
- [ ] Responder, nota interna, respuestas rápidas.
- [ ] Acciones: asignarme, estado, prioridad, resolver, reasignar, cierre manual, reabrir.
- [ ] El solicitante recibe 403 aunque sea agente.
- Commit: `feat(soporte): detalle del ticket para el equipo`

## Bloque 14: panel del agente

- [ ] Tarjetas y listas cortas con componentes de Filament.
- [ ] Alcance: agente (suyos y sin asignar), supervisor (global).
- Commit: `feat(soporte): panel del equipo de soporte`

## Bloque 15: reportes

- [ ] `TicketReportService` y exportación a Excel (sin inyección de fórmulas).
- [ ] Filtros, indicadores, tablas por agente, categoría y empresa, tabla de control.
- [ ] Permiso `support.reports` en cada acción.
- Commit: `feat(soporte): reportes y exportación`

## Bloque 16: ajustes generales

- [ ] Formulario: ventana, recordatorio, escalamiento, reaperturas, SLA, horario hábil, adjuntos.
- [ ] Validación estricta de rangos.
- Commit: `feat(soporte): ajustes generales del módulo`

## Bloque 17: categorías y respuestas rápidas

- [ ] CRUD de categorías con editor de campos adicionales.
- [ ] Categoría con tickets: solo se desactiva.
- [ ] CRUD de respuestas rápidas.
- Commit: `feat(soporte): categorías y respuestas rápidas`

## Bloque 18: seguridad

- [ ] Auditoría de solo lectura de todo el módulo.
- [ ] Corregir cada hallazgo con su prueba de regresión.
- Commit: `fix(soporte): correcciones de la auditoría de seguridad`

## Bloque 19: cierre

- [ ] Revisión visual en el navegador con datos de ejemplo.
- [ ] Buscar y borrar archivos, métodos e imports sin uso.
- [ ] Compilar estilos con `npm run build`.
- [ ] Suite completa en SQLite y MySQL de Herd.
- Commit: `chore(soporte): limpieza y ajustes visuales`

---

## Antes de usar en producción

- [ ] Correr migraciones y `SupportSeeder` en la base real.
- [ ] Asignar los permisos `support.*` a los roles que correspondan.
- [ ] Scheduler (`schedule:run`) y worker de la cola de correos activos.
- [ ] Compilar los assets en el despliegue (`public/build` no se sube).
