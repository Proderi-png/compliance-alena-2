# Identificación de funciones por tipo de servicio

## Estado actual

El catálogo de solicitudes contiene **Debida Diligencia (DD)** y **Debida Diligencia Intensificada (DDI)**. El selector de cada empresa muestra únicamente los servicios DD y DDI que tiene contratados; no se modificaron los contratos ni se eliminaron los registros históricos.

Se retiraron importadores, rutas, componentes y vistas específicas de los siete servicios históricos identificados. También se limpiaron partes compartidas de proveedores, formularios, consultas e informes. **Todavía existen referencias y estructuras históricas**, por lo que este documento no certifica que se haya eliminado toda referencia a los servicios anteriores.

Los cambios se organizaron en un commit compartido (`70bbe05`) y un commit por servicio:

| Servicio histórico | Documentación | Commit de componentes exclusivos |
|---|---|---|
| Poligrafía | [poligrafia.md](poligrafia.md) | `2f983b4` |
| Visita domiciliaria | [visita-domiciliaria.md](visita-domiciliaria.md) | `9f92911` |
| Investigaciones | [investigaciones.md](investigaciones.md) | `e4c9d47` |
| Análisis financiero | [analisis-financiero.md](analisis-financiero.md) | `f056385` |
| Estudio de seguridad | [estudio-seguridad.md](estudio-seguridad.md) | `0f83671` |
| Estudio de confiabilidad | [estudio-confiabilidad.md](estudio-confiabilidad.md) | `2fb6dd1` |
| Vetting | [vetting.md](vetting.md) | `c9cdb74` |

Antes de esos commits se ejecutaron 30 pruebas dirigidas con 134 aserciones, sin fallos y con avisos de deprecación. No se ejecutó la suite completa en esa etapa; en una ejecución anterior se habían registrado ocho fallos en otras áreas. El detalle del proceso está en [detalle-cambios.md](detalle-cambios.md).

## Verificación posterior

Se revisaron las referencias restantes: incluyen estados y colores para registros históricos, un modelo de Vetting y comentarios de identificación. Se conservaron los datos históricos y no se concluyó que todas las referencias puedan eliminarse sin afectar su consulta.

La suite completa se ejecutó sobre una base SQLite temporal aislada: **8 pruebas fallaron, 3 pasaron y 72 mostraron avisos de deprecación**. Los fallos corresponden a la redirección inicial, permisos de la guía, recuperación de contraseña, registro y un concepto sin firma. Las pruebas dirigidas de solicitudes, estadísticas y exportaciones pasaron con **139 aserciones**, con avisos de deprecación.

Se añadieron pruebas automáticas para el selector de creación y el filtro de estadísticas de DD y DDI. No se realizó una prueba manual autenticada en navegador ni se completó el envío de una solicitud desde la interfaz; esas comprobaciones siguen pendientes.

### Estado al detener las pruebas

Se configuró PHPUnit para utilizar SQLite en memoria y se actualizaron pruebas de redirección, permisos y recuperación de contraseña para reflejar el comportamiento existente. En la última ejecución de la suite quedaron **2 pruebas fallidas**, 3 aprobadas y 78 con avisos de deprecación:

- El registro público devuelve un error porque intenta crear un usuario sin la empresa obligatoria.
- La prueba del concepto espera mostrar nombre y cargo del operador sin firma, pero la plantilla oculta ese bloque.

No se modificó el registro ni la plantilla del concepto. Las pruebas manuales quedan para el final.

## Antecedentes y avances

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

En esa etapa aún permanecían componentes, importaciones, filtros internos y otras referencias históricas. Los avances posteriores están en [detalle-cambios.md](detalle-cambios.md).

## Avance: seguridad, confiabilidad y Vetting

Se retiraron las estadísticas específicas de confiabilidad y Vetting, las importaciones dedicadas de los tres servicios y sus opciones en los filtros contables y administrativos. Se conservan los datos históricos y el código compartido que los consulta. Quedan referencias históricas en otras partes del proyecto; ver [detalle-cambios.md](detalle-cambios.md).

## Registro de cambios pendientes

El commit global incorpora las marcas de identificación que permanecían sin confirmar y otros cambios previos del proyecto, incluidos requisitos de PHP y Laravel, una migración y archivos de dependencias y recursos de Filament. Su inclusión no implica que se haya completado el retiro de los servicios históricos.

## Avance adicional: servicios históricos

Se retiraron las estadísticas y los importadores Excel específicos de poligrafía, visita domiciliaria, investigaciones y análisis financiero. Los filtros contables y administrativos y la exportación administrativa usan el catálogo de DD y DDI.

En esa etapa aún permanecían importaciones CSV, gestión histórica de proveedores y código compartido de reportes. Los registros históricos se conservan. Ver [detalle-cambios.md](detalle-cambios.md).

Se retiraron además las importaciones de proveedores de poligrafía y visita y las consultas de sus antiguos filtros en los informes.

## Limpieza posterior de puntos de entrada

Se retiraron los importadores CSV de los servicios antiguos y el flujo de respuestas de proveedores de poligrafía y visita. El selector de servicios contratados de cada empresa solo ofrece DD y DDI, sin modificar los contratos guardados. Se conservan datos y referencias históricas.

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
