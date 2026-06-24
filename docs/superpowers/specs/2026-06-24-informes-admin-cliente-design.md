# Diseño: Informes para Admin Cliente

**Fecha:** 2026-06-24
**Estado:** Aprobado

## Contexto

El sistema Compliance de Alena tiene usuarios de empresa cliente con rol "Admin". Estos usuarios pueden ver y gestionar las solicitudes de su empresa, pero actualmente no tienen acceso al módulo de "Generar Informes" porque el sidebar no muestra el link para ese rol, aunque la ruta `/operaciones/reports/generar` ya les permite el acceso por middleware.

El objetivo es habilitarles el acceso a ese módulo con datos automáticamente filtrados a su empresa y un export sin columnas internas de Alena.

## Decisiones de diseño

- **Enfoque:** Adaptar el componente y export existentes mediante un flag `$isClientAdmin`, sin crear nuevas rutas ni nuevos componentes. Impacto mínimo en el código existente.
- **Seguridad:** El filtro de empresa se re-aplica en el servidor en cada operación (consulta y descarga), no solo en `mount()`, para resistir manipulación del protocolo Livewire.
- **Export:** Se crea una variante de columnas dentro de la clase existente con parámetro opcional (default `false`), sin cambiar la firma para callers actuales.

## Archivos que cambian

### 1. `resources/views/layouts/sidebar.blade.php`

Agregar sección "Reportes" para el admin cliente **después** del bloque `@canany(['service.requests','audit.request'])` existente (no anidada dentro), usando `@can('admin')`. El bloque de servicios existente no se modifica.

```blade
@can('admin')
    <li class="menu-title mt-4">
        <span>{{ __('Reportes') }}</span>
    </li>
    <li>
        <x-nav-link :href="route('ope.reports.generar')" :active="request()->routeIs('ope.reports.generar')" class="flex gap-4">
            <span class="flex-none">
                <!-- ícono de gráfico/informe -->
            </span>
            <span class="flex-1">{{ __('Generar Informes') }}</span>
        </x-nav-link>
    </li>
@endcan
```

### 2. `app/Livewire/Reports/GenerarReports.php`

**Agregar propiedad pública:**
```php
public $isClientAdmin = false;
```

**En `mount()`, dentro del branch `operador == 1` + role "Admin" ya existente:**
```php
$this->isClientAdmin = true;
```

**En `init()`, re-aplicar la restricción de empresa:**
```php
public function init()
{
    if ($this->isClientAdmin) {
        $this->filters['company'] = Auth::user()->company_id;
    }
    $db = ServiceRequests::paginatereports($this->filters);
    $this->dbs = $db;
}
```

**En `donwload()`, lo mismo antes de exportar:**
```php
private function donwload()
{
    if ($this->isClientAdmin) {
        $this->filters['company'] = Auth::user()->company_id;
    }
    return Excel::download(new ReportsGenerarReports($this->filters, $this->isClientAdmin), 'Informe_'.date('d-m-Y-Hsi').'.xlsx');
}
```

### 3. `app/Exports/Reports/generarReports.php`

**Constructor:** aceptar `$isClientAdmin = false` como segundo parámetro (opcional, no rompe callers existentes).

**`headings()`:** cuando `$isClientAdmin = true`, omitir:
- "Operador" (nombre de empleado interno de Alena)
- "Documento Proveedor" (documento interno del proveedor)
- "Estado del proveedor" (estado interno)

Columnas resultantes para admin cliente (22 columnas):
Code, Fecha de solicitud, Empresa, Usuario, Tipo de servicio, Evaluado, Identificación, Contraparte, Cargo, Ciudad, Comentario del Cliente, Formatos, Informe, Concepto, ¿Es PEP?, Fecha de finalizado el servicio, Persona de contacto, Cargo de la persona de contacto, Correo de la persona de contacto, Estado, Comentario del Operador, Observación.

**`map()`:** omitir los mismos campos en el array de retorno cuando `$isClientAdmin = true`.

**`styles()`:** ajustar el rango de estilos al número de columnas correcto (`V` en lugar de `Y` para 22 columnas).

### 4. `resources/views/livewire/reports/generar-reports.blade.php`

**Sin cambios.** La vista ya:
- Oculta filtros de empresa/operador para `operador == 1`
- Muestra columna "Usuario" con `@can('admin')`
- Expone filtros de fecha, tipo, estado y concepto para todos los roles

## Qué no cambia

- La ruta `/operaciones/reports/generar` (ya permite `admin` en middleware)
- Los flujos de `root`, `management`, `operador interno`, `contador`, `administrativo`
- Las clases `generalReports.php`, `GeneralReports.php`, `AccountantReports.php`, `AdministrativeReports.php`
- El servicio `ServiceRequests::paginatereports()` y `ServiceRequests::generalreports()`

## Criterios de aceptación

1. Un usuario con rol "Admin" (cliente) ve la sección "Reportes" → "Generar Informes" en el sidebar.
2. Al entrar, la tabla muestra únicamente las solicitudes de su empresa.
3. Los filtros de empresa y operador NO aparecen (ya ocultos por `operador == 1`).
4. Los filtros de fecha, tipo de servicio, estado y concepto funcionan correctamente.
5. El botón "Descargar Informe" genera un Excel con 22 columnas (sin datos internos de Alena).
6. Los demás roles (root, operador, contador) no ven ningún cambio en su experiencia.
7. Un admin cliente no puede ver solicitudes de otras empresas, ni por UI ni por manipulación del protocolo Livewire.
