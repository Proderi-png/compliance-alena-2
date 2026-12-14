# Identificación de funciones por tipo de servicio

Se identificaron funciones relacionadas con servicios distintos de **Debida Diligencia** y **Debida Diligencia Intensificada**, que son los tipos que se busca conservar.

Los servicios históricos identificados son:

- Poligrafía
- Visita domiciliaria
- Estudio de seguridad
- Estudio de confiabilidad
- Vetting
- Investigaciones
- Análisis financiero

Para facilitar su revisión, las funciones identificadas se señalaron con comentarios antes y después, indicando el nombre de la función y el servicio relacionado. Por ejemplo:

```php
// ================================
// nombreFuncion() — LEGACY tipo de servicio: Vetting
// ================================
function nombreFuncion() {
    // Código existente
}
// ================================
// FIN nombreFuncion() — LEGACY
// ================================
```

Ya existían otras marcas en el proyecto y se conservaron. No se eliminó código ni se modificó el funcionamiento de las funciones al marcarlas.

**Importante:** la revisión aún no confirma que todas las funciones relacionadas estén marcadas. Algunas funciones señaladas también pueden ser compartidas con Debida Diligencia o Debida Diligencia Intensificada, por lo que deben revisarse antes de cualquier eliminación.

## Avance: poligrafía y visita domiciliaria

Se retiraron sus rutas de estadísticas. El catálogo de solicitudes conserva Debida Diligencia y Debida Diligencia Intensificada, y no se eliminaron los datos históricos.

El retiro todavía no está completo: quedan referencias y funcionalidades históricas pendientes de revisión. Las pruebas específicas de solicitudes pasaron; la suite completa presentó ocho fallos en otras áreas.

## Avance: proveedores e investigaciones

Se retiraron los filtros de proveedores de poligrafía y visita domiciliaria de los informes general y administrativo, y la ruta de estadísticas de investigaciones. La gestión de proveedores ya no tenía rutas registradas; sus datos históricos se conservan.

El retiro sigue incompleto: permanecen componentes, importaciones, filtros internos y otras referencias históricas, que requieren revisión antes de eliminarlos sin afectar DD y DDI. Los detalles están en [detalle-cambios.md](detalle-cambios.md).

## Avance: seguridad, confiabilidad y Vetting

Se retiraron las estadísticas específicas de confiabilidad y Vetting, las importaciones dedicadas de los tres servicios y sus opciones en los filtros contables y administrativos. Se conservan los datos históricos y el código compartido que los consulta. Quedan referencias históricas en otras partes del proyecto; ver [detalle-cambios.md](detalle-cambios.md).

## Registro de cambios pendientes

El commit global incorpora las marcas de identificación que permanecían sin confirmar y otros cambios previos del proyecto, incluidos requisitos de PHP y Laravel, una migración y archivos de dependencias y recursos de Filament. Su inclusión no implica que se haya completado el retiro de los servicios históricos.

## Avance adicional: servicios históricos

Se retiraron las estadísticas y los importadores Excel específicos de poligrafía, visita domiciliaria, investigaciones y análisis financiero. Los filtros contables y administrativos y la exportación administrativa usan el catálogo de DD y DDI.

En esa etapa aún permanecían importaciones CSV, gestión histórica de proveedores y código compartido de reportes. Los registros históricos se conservan. Ver [detalle-cambios.md](detalle-cambios.md).

Se retiraron además las importaciones de proveedores de poligrafía y visita y las consultas de sus antiguos filtros en los informes.

## Limpieza posterior de puntos de entrada

Se retiraron los importadores CSV de los servicios antiguos y el flujo de respuestas de proveedores de poligrafía y visita. El selector de servicios contratados de cada empresa solo ofrece DD y DDI, sin modificar los contratos guardados. Se conservan datos y referencias históricas en reportes; siguen pendientes de revisión otros componentes antiguos sin rutas.

Se retiraron también los componentes y vistas sin rutas de administración de proveedores antiguos, sus métodos de controlador y el selector de proveedores sin uso. Se conserva la información histórica de proveedores.

Se retiraron las columnas de proveedores y fechas de poligrafía y visita de los listados contables y administrativos, y las columnas de proveedores de los informes en pantalla.

Se retiraron consultas de estadísticas de poligrafía sin llamadas y se añadió una prueba para comprobar que el selector de una empresa no habilite DD o DDI si no los tiene contratados.

La exportación contable ya no incluye fechas ni tipos de prueba de poligrafía y visita; se ajustaron sus encabezados, datos, estilos y filtro de Excel, con pruebas para DD y DDI.

Las exportaciones general y administrativa también fueron ajustadas: se retiraron los bloques específicos de poligrafista y visitador, sus fechas y tipo de prueba, y se alinearon los datos y estilos. Las tres exportaciones cuentan con pruebas para DD y DDI.

Las consultas de informes dejaron de unir tablas y aplicar filtros específicos de proveedores, poligrafía y Vetting que ya no utilizaban. Los registros y tablas históricas se conservan.

La exportación de solicitudes también dejó de incluir el tipo de prueba de poligrafía y el centro de costo de Vetting; sus columnas para DD y DDI se comprobaron mediante pruebas.

Se retiraron los campos ocultos de tipos de prueba de poligrafía de los formularios de clientes y la consulta de resultados de proveedores sin llamadas. Al editar un cliente se conserva la información histórica de tipos de prueba que ya tuviera almacenada.

El formulario de edición de solicitudes dejó de cargar el tipo de prueba de poligrafía y el centro de costo de Vetting. Una prueba comprueba que el formulario siga abriendo solicitudes DD y DDI.

- Detalle de Poligrafía: [poligrafia.md](poligrafia.md).

- Detalle de Visita domiciliaria: [visita-domiciliaria.md](visita-domiciliaria.md).

- Detalle de Investigaciones: [investigaciones.md](investigaciones.md).

- Detalle de Análisis financiero: [analisis-financiero.md](analisis-financiero.md).

- Detalle de Estudio de seguridad: [estudio-seguridad.md](estudio-seguridad.md).

- Detalle de Estudio de confiabilidad: [estudio-confiabilidad.md](estudio-confiabilidad.md).

- Detalle de Vetting: [vetting.md](vetting.md).
