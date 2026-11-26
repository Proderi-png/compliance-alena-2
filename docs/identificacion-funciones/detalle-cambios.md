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
