# MÃ³dulo de Soporte (tickets): plan de trabajo

Cada bloque termina en **un commit corto** (idealmente menos de 20 archivos). Al terminar un bloque se marcan sus casillas, se hace el commit y se avisa antes del push.

## Reglas de trabajo

- [ ] Marcar cada casilla apenas se termina, no al final.
- [ ] Un bloque = un commit. Nunca mezclar bloques.
- [ ] Mensajes de commit en espaÃ±ol, formato `feat(soporte): ...`.
- [ ] Las pruebas del mÃ³dulo van en `.gitignore` y no se suben (`tests/Feature/Support/`, `tests/Support/`).
- [ ] Antes de cada commit: `php -l` de lo editado y pruebas del bloque en verde.
- [ ] El push lo hace el usuario o se hace solo cuando Ã©l lo pida.

## Decisiones tomadas

- MÃ³dulo autÃ³nomo: modelos, servicios, correos, rutas, vistas y permisos propios. Solo comparte `users` y el login.
- Clientes: cualquier usuario autenticado, sin permiso; cada uno ve solo sus tickets (`requester_id`).
- Equipo con 4 permisos, sin rol nuevo: `support.agent`, `support.manage`, `support.reports`, `support.settings`.
- La prioridad la fija el agente. El ticket nace "Sin definir".
- Estados: abierto, asignado, en proceso, en espera del cliente, resuelto, cerrado.
- El agente resuelve; el tiempo cierra tras una ventana de 3 dÃ­as (ajustable). Si el cliente responde dentro de la ventana, se reabre solo. El agente solo cierra a mano por spam o duplicado. El cliente nunca cierra.
- Un agente nunca atiende un ticket que Ã©l mismo creÃ³. Tickets o adjuntos ajenos responden 404.
- SLA en horas hÃ¡biles: primera respuesta por categorÃ­a, resoluciÃ³n por prioridad.
- Adjuntos: PDF, Office, JPG, PNG, ZIP, RAR. MÃ¡x. 10 MB por archivo y 5 por mensaje, en disco privado.
- Interfaz con componentes sueltos de Filament (forms, tables, infolists, actions, notifications) dentro del layout actual. Sin instalar el panel.
- Solo la conversaciÃ³n, la lÃ­nea de tiempo y la bitÃ¡cora quedan en Blade.
- Pruebas: SQLite en memoria y MySQL de Herd (base `compliance_alena_test`, solo bases terminadas en `_test`).

---

## Bloque 0: preparaciÃ³n

- [x] Agregar las carpetas de pruebas del mÃ³dulo al `.gitignore`.
- [x] Base de pruebas `SupportTestCase` (SQLite en memoria, modo MySQL de Herd con guarda `_test`).
- [x] Prueba de humo de la infraestructura (4 pruebas en verde en SQLite y en MySQL de Herd; la guarda rechaza `compliance_alena`).
- Commit: `chore(soporte): plan de trabajo y pruebas locales ignoradas` (`.gitignore` y este plan; las pruebas no se suben)

## Bloque 1: base de datos y modelos

- [x] MigraciÃ³n con 8 tablas: tickets, mensajes, adjuntos, eventos, categorÃ­as, ajustes, control de atenciÃ³n, respuestas rÃ¡pidas.
- [x] Enums: estado, prioridad, motivo de cierre, permisos.
- [x] Modelos: Ticket, Category, Message, Attachment, Event, AttentionLog, CannedResponse, Setting (con valores por defecto).
- [x] Probar migraciÃ³n en SQLite y en MySQL de Herd (21 pruebas; en MySQL tambiÃ©n rollback y re-aplicaciÃ³n limpia).
- Commit: `feat(soporte): tablas, enums y modelos del mÃ³dulo de tickets`

## Bloque 2: polÃ­tica de acceso y permisos

- [x] `TicketPolicy` (ver, responder, notas internas, asignarse, reasignar, trabajar, cerrar, reabrir, calificar, adjuntos).
- [x] `SupportServiceProvider` y registro en `bootstrap/providers.php`.
- [x] `SupportSeeder`: 4 permisos y 6 categorÃ­as con campos adicionales (idempotente; no asigna permisos a ningÃºn rol).
- [x] Pruebas de la polÃ­tica (cliente ajeno, agente que es solicitante, supervisor, permiso por rol) y del seeder: 21 pruebas nuevas, verdes en SQLite y MySQL de Herd.
- Commit: `feat(soporte): polÃ­tica de acceso, permisos y datos iniciales`

## Bloque 3: servicios de apoyo

- [x] `TicketSlaService` (horas hÃ¡biles).
- [x] `TicketEventRecorder` (bitÃ¡cora).
- [x] `TicketAttachmentService` (extensiÃ³n, MIME real, tamaÃ±o, cantidad, nombre aleatorio, limpieza de huÃ©rfanos).
- [x] Pruebas: fines de semana, fuera de horario, archivos `.php`/`.exe`/doble extensiÃ³n/MIME falso (64 pruebas nuevas; 106 en total, verdes en SQLite y MySQL de Herd).
- Commit: `feat(soporte): servicios de SLA, bitÃ¡cora y adjuntos`

## Bloque 4: servicio de tickets

- [x] `TicketService`: crear (valida campos de la categorÃ­a y ticket relacionado), responder (reapertura automÃ¡tica en la ventana), calificar.
- [x] AutorizaciÃ³n repetida con la fila bloqueada y notificaciones tras el commit (`NotifiesAfterCommit`).
- [x] Pruebas, incluida ventana vencida y falla de correo (112 pruebas nuevas; 218 en total, verdes en SQLite y MySQL de Herd).
- Se adelantaron dos piezas mÃ­nimas que este bloque necesita: esqueleto de `TicketNotificationService` (lo implementa el bloque 6) y `TicketWorkflowService::applyReopen` (el bloque 5 agrega el resto de la clase).
- Commit: `feat(soporte): servicio de creaciÃ³n, respuesta y calificaciÃ³n de tickets`

## Bloque 5: asignaciÃ³n y flujo de estados

- [x] `TicketAssignmentService`: asignarse (atÃ³mico), reasignar, liberar huÃ©rfanos.
- [x] `TicketWorkflowService`: cambiar estado y prioridad, resolver, cierre manual, reabrir, cierre por tiempo.
- [x] Fila en `support_attention_log` al resolver.
- [x] Pruebas: asignaciÃ³n concurrente, transiciones invÃ¡lidas, cierre idempotente (175 pruebas nuevas, 89 de ellas adversariales escritas solo desde la especificaciÃ³n; 393 en total, verdes en SQLite y MySQL de Herd).
- Commit: `feat(soporte): asignaciÃ³n y flujo de estados de tickets`

## Bloque 6: correos

- [x] `TicketNotificationService` y correo genÃ©rico en cola.
- [x] Vista de correo.
- [x] 9 avisos: creado, nuevo sin asignar, asignado, cambio de estado, respuesta, resuelto, reabierto, cerrado, recordatorio (mÃ¡s resÃºmenes de escalamiento, pendientes, huÃ©rfanos y exceso de reaperturas para el equipo).
- [x] Pruebas: destinatarios, sin notas internas, un fallo no rompe el flujo (27 pruebas nuevas).
- Commit: `feat(soporte): notificaciones por correo`

## Bloque 7: tareas programadas

- [x] Comandos: cierre por tiempo, recordatorios, escalamiento, resumen horario, liberar huÃ©rfanos.
- [x] Registro en `routes/console.php` con `withoutOverlapping()->onOneServer()`.
- [x] Pruebas de idempotencia.
- Commit: `feat(soporte): comandos programados del mÃ³dulo`

## Bloque 8: rutas, menÃº y layout

- [x] `routes/support.php` y carga en `bootstrap/app.php`.
- [x] `SupportController` (delgado) y vistas contenedoras.
- [x] Entradas del menÃº lateral (cliente, administraciÃ³n, reportes, configuraciÃ³n).
- [x] Contenedor de notificaciones de Filament en el layout.
- [x] Pruebas de rutas: invitado, cliente, agente, supervisor; 404 en tickets ajenos.
- Commit: `feat(soporte): rutas, menÃº y notificaciones en el layout`

## Bloque 9: cliente, lista de tickets

- [x] Filament Table: cÃ³digo, asunto, categorÃ­a, estado, prioridad, agente, fecha.
- [x] Filtros y bÃºsqueda segura; solo sus tickets.
- Commit: `feat(soporte): lista de tickets del cliente`

## Bloque 10: cliente, nuevo ticket

- [x] Filament Form con campos dinÃ¡micos por categorÃ­a.
- [x] Adjuntos y ticket relacionado (solo cerrados propios).
- [x] LÃ­mite de 10 tickets por hora, contado antes de ejecutar.
- Commit: `feat(soporte): formulario de nuevo ticket del cliente`

## Bloque 11: cliente, detalle

- [x] Cabecera (Infolist), conversaciÃ³n y lÃ­nea de tiempo (Blade).
- [x] Responder con adjuntos (30 por hora), aviso de ventana, calificar, crear ticket relacionado.
- [x] Pruebas: ajeno 403/404, sin notas internas, sin cierre por el cliente.
- Commit: `feat(soporte): detalle del ticket para el cliente`

## Bloque 12: equipo, bandejas

- [x] Sin asignar, mis tickets, todos.
- [x] Acciones asignarme y reasignar; columna SLA; prioridad "Sin definir".
- Commit: `feat(soporte): bandejas del equipo de soporte`

## Bloque 13: equipo, detalle del ticket

- [ ] Infolists del ticket, solicitante y seguimiento; conversaciÃ³n y bitÃ¡cora.
- [ ] Responder, nota interna, respuestas rÃ¡pidas.
- [ ] Acciones: asignarme, estado, prioridad, resolver, reasignar, cierre manual, reabrir.
- [ ] El solicitante recibe 403 aunque sea agente.
- Commit: `feat(soporte): detalle del ticket para el equipo`

## Bloque 14: panel del agente

- [ ] Tarjetas y listas cortas con componentes de Filament.
- [ ] Alcance: agente (suyos y sin asignar), supervisor (global).
- Commit: `feat(soporte): panel del equipo de soporte`

## Bloque 15: reportes

- [x] `TicketReportService` y exportaciÃ³n a Excel (sin inyecciÃ³n de fÃ³rmulas).
- [x] Filtros, indicadores, tablas por agente, categorÃ­a y empresa, tabla de control.
- [x] Permiso `support.reports` en cada acciÃ³n.
- Commit: `feat(soporte): reportes y exportaciÃ³n`

## Bloque 16: ajustes generales

- [x] Formulario: ventana, recordatorio, escalamiento, reaperturas, SLA, horario hÃ¡bil, adjuntos.
- [x] ValidaciÃ³n estricta de rangos.
- Commit: `feat(soporte): ajustes generales del mÃ³dulo`

## Bloque 17: categorÃ­as y respuestas rÃ¡pidas

- [x] CRUD de categorÃ­as con editor de campos adicionales.
- [x] CategorÃ­a con tickets: solo se desactiva.
- [x] CRUD de respuestas rÃ¡pidas.
- Commit: `feat(soporte): categorÃ­as y respuestas rÃ¡pidas`

## Bloque 18: seguridad

- [ ] AuditorÃ­a de solo lectura de todo el mÃ³dulo.
- [ ] Corregir cada hallazgo con su prueba de regresiÃ³n.
- Commit: `fix(soporte): correcciones de la auditorÃ­a de seguridad`

## Bloque 19: cierre

- [ ] RevisiÃ³n visual en el navegador con datos de ejemplo.
- [ ] Buscar y borrar archivos, mÃ©todos e imports sin uso.
- [ ] Compilar estilos con `npm run build`.
- [ ] Suite completa en SQLite y MySQL de Herd.
- Commit: `chore(soporte): limpieza y ajustes visuales`

---

## Antes de usar en producciÃ³n

- [ ] Correr migraciones y `SupportSeeder` en la base real.
- [ ] Asignar los permisos `support.*` a los roles que correspondan.
- [ ] Scheduler (`schedule:run`) y worker de la cola de correos activos.
- [ ] Compilar los assets en el despliegue (`public/build` no se sube).
