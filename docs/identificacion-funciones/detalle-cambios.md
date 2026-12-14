# Detalle de la identificación y el retiro de servicios

## Objetivo

El objetivo es conservar los servicios **Debida Diligencia (DD)** y **Debida Diligencia Intensificada (DDI)**, sin alterar su lógica, y revisar el código relacionado con los demás servicios. Los registros históricos deben conservarse.

## Identificación de funciones

Se revisaron referencias a servicios históricos en el código y se encontraron funciones relacionadas con poligrafía, visita domiciliaria, estudio de seguridad, estudio de confiabilidad, Vetting, investigaciones y análisis financiero.

Para facilitar una revisión posterior, las funciones identificadas se señalaron con comentarios `LEGACY` y separadores. Algunas marcas ya existían y se conservaron. En `app/Http/Controllers/proderiController.php` se añadieron marcas a seis funciones de importación: `proderiInvestigaciones()`, `proderiFinancieros()`, `proderiVetting()`, `proderiVisita()`, `proderiSeguridad()` y `proderiConfiabilidad()`.

Las marcas son una **guía de revisión**, no una indicación de que se pueda eliminar una función completa. Algunas funciones contienen lógica compartida con otros servicios. La revisión tampoco garantiza que todas las funciones relacionadas hayan sido identificadas.

## Retiro iniciado: poligrafía y visita domiciliaria

En `routes/web.php` se retiraron las rutas de estadísticas específicas de poligrafía y visita domiciliaria. En `app/Http/Controllers/StatisticsController.php` se retiraron los métodos `polygraphy()` y `visit()`, que devolvían esas vistas. La ruta de estadísticas de debidas diligencias se mantuvo.

Este cambio **no elimina completamente** poligrafía ni visita domiciliaria: todavía existen referencias y funcionalidades históricas en importaciones, reportes y otras partes del proyecto. Tampoco se eliminaron registros históricos ni columnas de la base de datos.

## Pruebas realizadas

Se añadió `tests/Feature/ServiceRequest/SupportedServiceTypesTest.php` para comprobar que:

- El catálogo de tipos de solicitud contiene DD y DDI.
- Las rutas de estadísticas retiradas ya no están registradas.
- La ruta de estadísticas de debidas diligencias sigue registrada.

Se ejecutaron las pruebas de solicitudes de servicio: **19 pruebas y 59 aserciones, sin fallos**, con avisos de deprecación de PDO.

También se ejecutó la suite completa. Esta presentó **ocho fallos** en pruebas de acceso inicial, ayuda, recuperación de contraseña, registro y generación de concepto. Estas pruebas no demuestran por sí solas que todos los flujos de DD y DDI funcionen correctamente.

## Pendiente

Revisar las referencias y funciones restantes antes de retirar más código, comprobar sus dependencias con DD y DDI y repetir las pruebas pertinentes. Los fallos de la suite completa también necesitan revisión.

## Avance posterior: proveedores e investigaciones

- Se retiraron de los informes general y administrativo los selectores de proveedores de poligrafía y visita domiciliaria. Las columnas históricas y los datos almacenados se conservaron.
- Se retiraron la ruta de estadísticas de investigaciones y el método `investigations()` de `StatisticsController`.
- La gestión de proveedores ya no tenía rutas registradas y su enlace en el menú estaba comentado. Se añadió una comprobación de que las rutas de listado, creación y edición no estén registradas.
- Se amplió la prueba de rutas para verificar que las estadísticas de investigaciones no estén registradas y que la ruta de DD permanezca disponible.

**Alcance pendiente:** permanecen componentes e importaciones de investigaciones y proveedores, consultas y filtros internos, y otras referencias históricas. Este avance no representa la eliminación completa de estas funcionalidades. No se modificó la lógica de DD ni DDI ni se eliminaron datos históricos.

## Avance: seguridad, confiabilidad y Vetting

- Se retiraron las rutas, métodos, componentes y vistas de estadísticas específicos de Vetting y estudio de confiabilidad.
- Se retiraron los importadores dedicados a los tres servicios y los métodos correspondientes del controlador de importaciones, incluida la importación CSV de Vetting.
- Se retiraron sus opciones de los filtros contables y administrativos, así como los dos estudios de los filtros de informes y exportación administrativos.
- Se conservan las tablas, relaciones y consultas compartidas para no eliminar ni inutilizar los registros históricos. Quedan referencias históricas, como estados antiguos, comentarios y campos usados en informes compartidos. Esto no equivale a borrar todas las referencias de esos nombres.
- Las pruebas de solicitudes verifican que DD y DDI sigan en el catálogo y que las rutas de estadísticas retiradas no estén registradas.

## Avance adicional: poligrafía, visita, investigaciones y análisis financiero

Se retiraron los componentes y vistas de estadísticas específicos de los cuatro servicios, la última ruta de estadísticas de análisis financiero y los importadores Excel dedicados. Los filtros contables y administrativos y el filtro de la exportación administrativa se actualizaron para DD y DDI.

En esa etapa aún quedaban métodos de importación CSV y de proveedores en `proderiController.php`, así como código compartido de reportes y referencias históricas. No se borraron datos históricos.

### Limpieza posterior

Se retiraron las importaciones Excel y CSV de proveedores antiguos y las consultas que cargaban proveedores para filtros ya retirados de los informes. Se conserva la importación de usuarios.

### Puntos de entrada retirados

Se retiraron los cuatro métodos de importación CSV mencionados arriba, conservando la importación de usuarios. También se retiraron la ruta, el formulario y los correos del flujo de respuestas de proveedores de poligrafía y visita.

`CompaniesService::pluckService()` limita las opciones al catálogo DD/DDI, pero sigue respetando los servicios contratados y no modifica los datos almacenados. Las pruebas de solicitudes pasaron con 22 pruebas y 79 aserciones; las vistas Blade compilaron. La limpieza total aún requiere revisar componentes antiguos sin rutas y referencias históricas compartidas.

### Componentes antiguos de proveedores

Se retiraron los componentes Livewire y vistas de administración de proveedores sin rutas, sus métodos en `AdminController`, el servicio utilizado exclusivamente por esos componentes y el selector sin llamadas de `FormCustomTrait`. La tabla y el modelo de proveedores permanecen para las consultas históricas compartidas.

Se regeneró el autoload de Composer sin ejecutar scripts, porque el mapa anterior apuntaba a clases eliminadas. Las pruebas de solicitudes pasaron: 22 pruebas y 82 aserciones, con avisos de deprecación. Composer también advirtió sobre el nombre de archivo existente de `SharePointService`, que no se modificó.

### Listados e informes en pantalla

Se retiraron los campos de proveedores y fechas de visita y poligrafía de los cinco listados contables y administrativos. También se retiraron las columnas de proveedores de los informes general y administrativo en pantalla y las propiedades de filtros de proveedores sin uso en el generador de informes. Los datos y las exportaciones históricas se conservaron; estas últimas todavía necesitan revisión.

### Revisión adicional

Se retiraron las consultas de estadísticas de poligrafía sin llamadas en `app/Services/dashboardService.php`, conservando el resto de ese archivo. Se añadió una prueba que confirma que el selector de una empresa no otorga servicios DD/DDI que no tiene contratados. Las exportaciones Excel aún contienen columnas históricas y deben revisarse conjuntamente con sus estilos y mapeos.

### Exportación contable

Se retiraron de la exportación contable las columnas de tipo de prueba y fechas de poligrafía y visita. Se ajustaron sus datos, encabezados, agrupaciones visuales y rango de filtro de Excel. `tests/Unit/AccountantReportsTest.php` verifica la alineación de columnas para DD y DDI.

### Exportación general

Se retiraron los bloques del poligrafista y visitador, las fechas y tipo de prueba y el comentario al poligrafista. Se ajustaron los rangos de estilo y el mapeo; el número de factura de proveedor se conserva sin derivar un prefijo del tipo de factura del proveedor antiguo. `tests/Feature/Services/GeneralReportsExportTest.php` comprueba la alineación para DD y DDI.

### Exportación administrativa

Se retiraron los bloques de poligrafista y visitador, el tipo de prueba y las fechas específicas de esos servicios. Se ajustaron el mapeo, los estilos y el filtro de Excel; el número de factura de proveedor se conserva sin añadir un prefijo derivado del proveedor antiguo. `tests/Unit/AdministrativeReportsTest.php` comprueba la alineación para DD y DDI. Las pruebas de las tres exportaciones pasaron con 30 aserciones.

### Consultas compartidas de informes

Se retiraron de `generalreports()` y `paginatereports()` las uniones, campos y filtros de proveedores, pruebas de poligrafía y Vetting que las vistas y exportaciones ya no usaban. Las tablas y sus registros no se modificaron. `tests/Feature/Services/ServiceReportsQueryTest.php` verifica los filtros de DD y DDI, la empresa y la conservación de un registro histórico de Vetting.

### Exportación de solicitudes

Se retiraron los campos de tipo de prueba de poligrafía y centro de costo de Vetting de `ServiceRequestExport`, tanto de los encabezados como del mapeo. `tests/Feature/Services/ServiceRequestExportTest.php` verifica los valores y la alineación para DD y DDI. Los datos históricos no se modificaron.

### Formularios de clientes

Se retiraron los campos ocultos de tipo de prueba de poligrafía y sus validaciones en los formularios de creación y edición de clientes. La edición ya no sobrescribe el dato histórico `type_of_test`. También se retiró `findResultByCode()`, consulta sin llamadas del antiguo flujo de proveedores. `tests/Feature/Services/ClientLegacyTestTypesTest.php` verifica que la edición preserve ese dato histórico y el servicio DD.

### Edición de solicitudes

Se retiraron del formulario de edición las propiedades y la carga del tipo de prueba de poligrafía y del centro de costo de Vetting. Se retiró también un selector de estados antiguos sin llamadas. `tests/Feature/ServiceRequest/EditServiceRequestFileHydrationTest.php` comprueba que el formulario abra solicitudes tanto DD como DDI.

## Verificación posterior

Se revisaron las referencias restantes: los estados antiguos aparecen en colores de estadísticas y listados y en la notificación de cambio de estado; `VettingRequestModel` apunta a una tabla histórica; otras coincidencias son comentarios. Se mantuvieron para no eliminar la interpretación de datos anteriores sin una decisión específica.

La suite completa se ejecutó contra SQLite temporal aislada: 8 fallos, 3 pruebas aprobadas y 72 con avisos de deprecación. La raíz devuelve una redirección aunque su prueba espera 200; la prueba de guía crea permisos sin el `title` obligatorio; las pruebas de contraseña esperan una notificación de Laravel mientras el usuario envía `ResetPasswordNotification`; y la plantilla del concepto solo muestra el nombre del operador si hay firma, aunque una prueba espera verlo sin firma. El fallo de registro requiere investigación adicional.

Las pruebas dirigidas de solicitudes, consultas y exportaciones pasaron con 139 aserciones. Se agregaron verificaciones automáticas del selector de creación y de estadísticas para DD y DDI. No se realizó la comprobación manual autenticada en navegador ni el envío completo de solicitudes desde la interfaz.

### Estado al detener las pruebas

PHPUnit se configuró para usar SQLite en memoria y evitar utilizar la base de desarrollo. Se ajustaron las pruebas de la redirección de inicio, la notificación personalizada de recuperación de contraseña y los datos y aislamiento de la guía.

La última suite completa mostró **2 fallos, 3 pruebas aprobadas y 78 con avisos de deprecación**. El registro devuelve un error porque `users.company_id` es obligatorio y el registro público no lo proporciona. La prueba del concepto sin firma espera el nombre y cargo, pero la plantilla actual oculta el bloque completo. Ninguno de los dos comportamientos se modificó; las pruebas manuales se realizarán al final.
