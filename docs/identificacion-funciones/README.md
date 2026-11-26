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

## Registro de cambios pendientes

El commit global incorpora las marcas de identificación que permanecían sin confirmar y otros cambios previos del proyecto, incluidos requisitos de PHP y Laravel, una migración y archivos de dependencias y recursos de Filament. Su inclusión no implica que se haya completado el retiro de los servicios históricos.
