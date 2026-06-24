# Informes Admin Cliente — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Habilitar al usuario con rol "Admin" (cliente) para acceder, filtrar y descargar el informe de solicitudes de su empresa desde el módulo "Generar Informes" existente, sin exponer datos internos de Alena.

**Architecture:** Se adaptan 3 archivos existentes con cambios mínimos y un flag `$isClientAdmin` que activa el comportamiento restringido. El flag se propaga desde el componente Livewire hasta el export. Ninguna ruta, servicio ni vista nueva es creada.

**Tech Stack:** Laravel 9+, Livewire 3, Spatie Permissions, Maatwebsite/Laravel-Excel, Blade.

## Global Constraints

- No crear rutas nuevas — la ruta `ope.reports.generar` ya existe y permite `admin`.
- No modificar `ServiceRequests::paginatereports()` ni `ServiceRequests::generalreports()`.
- No modificar `generalReports.php`, `GeneralReports.php`, `AccountantReports.php`, `AdministrativeReports.php`.
- El segundo parámetro del constructor de `generarReports` debe tener `default = false` para no romper el caller existente.
- El comportamiento para roles `root`, `management`, `operador`, `contador`, `administrativo` no debe cambiar en absoluto.
- La restricción de empresa debe aplicarse en el servidor en cada consulta, no solo en `mount()`.

---

## Archivos involucrados

| Acción   | Archivo |
|----------|---------|
| Modificar | `resources/views/layouts/sidebar.blade.php` |
| Modificar | `app/Livewire/Reports/GenerarReports.php` |
| Modificar | `app/Exports/Reports/generarReports.php` |
| Sin cambio | `resources/views/livewire/reports/generar-reports.blade.php` |

---

### Task 1: Sidebar — link "Generar Informes" para admin cliente

**Files:**
- Modify: `resources/views/layouts/sidebar.blade.php` (línea 84, después del `@endcanany` del bloque `service.requests`)

**Interfaces:**
- Produce: link visible en el sidebar cuando el usuario tiene el permiso `admin`

- [ ] **Step 1: Localizar el punto de inserción**

Abrir `resources/views/layouts/sidebar.blade.php`. Encontrar el bloque que termina así (líneas ~83-84):

```blade
        {{-- @endcanany --}}
    @endcanany
```

El bloque `@canany(['service.requests','audit.request'])` cierra en la línea 84 con `@endcanany`. El nuevo bloque se inserta **inmediatamente después** de ese `@endcanany`.

- [ ] **Step 2: Insertar el bloque de Reportes para admin cliente**

Después de la línea que contiene `@endcanany` (fin del bloque `service.requests`/`audit.request`), agregar:

```blade
        @can('admin')
            <li class="menu-title mt-4">
                <span>{{ __('Reportes') }}</span>
            </li>
            <li>
                <x-nav-link :href="route('ope.reports.generar')" :active="request()->routeIs('ope.reports.generar')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Generar Informes') }}</span>
                </x-nav-link>
            </li>
        @endcan
```

- [ ] **Step 3: Verificar visualmente**

Iniciar el servidor con `php artisan serve`. Iniciar sesión con un usuario de empresa cliente que tenga rol "Admin". Verificar que el sidebar muestra la sección "Reportes" con el link "Generar Informes". Verificar que con un usuario de rol distinto (operador, root) el link NO aparece en ese bloque nuevo.

- [ ] **Step 4: Commit**

```bash
git add resources/views/layouts/sidebar.blade.php
git commit -m "feat: mostrar link Generar Informes en sidebar para admin cliente"
```

---

### Task 2: Componente Livewire — bloquear empresa y propagar flag

**Files:**
- Modify: `app/Livewire/Reports/GenerarReports.php`

**Interfaces:**
- Consumes: `Auth::user()->company_id`, `Auth::user()->roles[0]->name`
- Produces: propiedad pública `$isClientAdmin` (bool) disponible en la vista; `filters['company']` bloqueado al `company_id` del usuario autenticado en `init()` y `donwload()` cuando `$isClientAdmin = true`

- [ ] **Step 1: Agregar la propiedad pública `$isClientAdmin`**

En `app/Livewire/Reports/GenerarReports.php`, agregar la propiedad justo antes de `$filters`:

```php
public $isClientAdmin = false;
```

El bloque de propiedades quedará:

```php
public $companies;
public $provider_visit;
public $provider_polygraphy;
public $optionsTypeService;
public $optionsStatusService;
public $optionsStatusAccounting;
public $optionsPaymentSupplier;
public $optionsResult;
public $optionsOperador;
public $isClientAdmin = false;
private $dbs;
```

- [ ] **Step 2: Activar el flag en `mount()` para admin cliente**

Localizar el bloque existente en `mount()`:

```php
if (Auth::user()->operador == 1) {
    $this->filters['user_id'] = (Auth::user()->roles[0]->name == "Admin") ? '' : Auth::user()->id;
    $this->filters['company'] = (Auth::user()->roles[0]->name == "Admin") ? Auth::user()->company_id : '';
}
```

Reemplazarlo con:

```php
if (Auth::user()->operador == 1) {
    $this->filters['user_id'] = (Auth::user()->roles[0]->name == "Admin") ? '' : Auth::user()->id;
    $this->filters['company'] = (Auth::user()->roles[0]->name == "Admin") ? Auth::user()->company_id : '';
    $this->isClientAdmin     = (Auth::user()->roles[0]->name == "Admin");
}
```

- [ ] **Step 3: Re-aplicar la restricción de empresa en `init()`**

Localizar el método `init()` existente:

```php
public function init()
{
    $db = ServiceRequests::paginatereports($this->filters);
    $this->dbs = $db;
}
```

Reemplazarlo con:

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

- [ ] **Step 4: Re-aplicar la restricción de empresa en `donwload()` y pasar el flag al export**

Localizar el método `donwload()` existente:

```php
private function donwload()
{
    return Excel::download(new ReportsGenerarReports($this->filters), 'Informe_'.date('d-m-Y-Hsi').'.xlsx' );
}
```

Reemplazarlo con:

```php
private function donwload()
{
    if ($this->isClientAdmin) {
        $this->filters['company'] = Auth::user()->company_id;
    }
    return Excel::download(new ReportsGenerarReports($this->filters, $this->isClientAdmin), 'Informe_'.date('d-m-Y-Hsi').'.xlsx');
}
```

- [ ] **Step 5: Verificar que los otros roles no cambian**

Con el servidor corriendo, iniciar sesión con un usuario `operador` (operador == 2). Ir a `/operaciones/reports/generar`. Verificar que la tabla y los filtros funcionan exactamente igual que antes. Hacer lo mismo con un usuario `root`.

- [ ] **Step 6: Verificar el scope para admin cliente**

Iniciar sesión con el usuario admin cliente. Ir a "Generar Informes". Verificar que la tabla muestra solo las solicitudes de su empresa. Probar los filtros de fecha, tipo de servicio, estado y concepto — deben funcionar y siempre quedar acotados a la empresa del usuario.

- [ ] **Step 7: Commit**

```bash
git add app/Livewire/Reports/GenerarReports.php
git commit -m "feat: bloquear empresa en GenerarReports para admin cliente y propagar flag"
```

---

### Task 3: Export — columnas limpias para admin cliente

**Files:**
- Modify: `app/Exports/Reports/generarReports.php`

**Interfaces:**
- Consumes: `$isClientAdmin` (bool) recibido del componente `GenerarReports`
- Produces: Excel con 22 columnas cuando `$isClientAdmin = true` (sin Operador, Documento Proveedor, Estado del proveedor); 25 columnas cuando `false` (comportamiento actual intacto)

- [ ] **Step 1: Agregar la propiedad y actualizar el constructor**

Localizar el constructor actual:

```php
public $filters;

public function __construct($filters)
{
    $this->filters = $filters;
}
```

Reemplazarlo con:

```php
public $filters;
public $isClientAdmin;

public function __construct($filters, $isClientAdmin = false)
{
    $this->filters      = $filters;
    $this->isClientAdmin = $isClientAdmin;
}
```

- [ ] **Step 2: Bifurcar `headings()` según el flag**

Reemplazar el método `headings()` completo con:

```php
public function headings(): array
{
    if ($this->isClientAdmin) {
        return [
            "Code",
            "Fecha de solicitud",
            "Empresa",
            "Usuario",
            "Tipo de servicio",
            "Evaluado",
            "Identificación",
            "Contraparte",
            "Cargo",
            "Ciudad",
            "Comentario del Cliente",
            "Formatos",
            "Informe",
            "Concepto",
            "¿Es PEP?",
            "Fecha de finalizado el servicio",
            "Persona de contacto",
            "Cargo de la persona de contacto",
            "Correo de la persona de contacto",
            "Estado",
            "Comentario del Operador",
            "Observación",
        ];
    }

    return [
        "Code",
        "Fecha de solicitud",
        "Operador",
        "Empresa",
        "Usuario",
        "Tipo de servicio",
        "Evaluado",
        "Identificación",
        "Contraparte",
        "Cargo",
        "Ciudad",
        "Comentario del Cliente",
        "Formatos",
        "Informe",
        "Documento Proveedor",
        "Concepto",
        "¿Es PEP?",
        "Estado del proveedor",
        "Fecha de finalizado el servicio",
        "Persona de contacto",
        "Cargo de la persona de contacto",
        "Correo de la persona de contacto",
        "Estado",
        "Comentario del Operador",
        "Observación",
    ];
}
```

- [ ] **Step 3: Bifurcar `map()` según el flag**

Reemplazar el método `map()` completo con:

```php
public function map($row): array
{
    $operador = $row?->operador_name . " " . $row->operador_lastname ?? '';

    if ($this->isClientAdmin) {
        return [
            $row->code,
            $row->created_at,
            $row->companies,
            $row->client_name . " " . $row->client_lastname,
            $row->type_service,
            $row->name_of_the_evaluated,
            $row->identification_number,
            $row->counterparty,
            $row->workstation,
            $row->city,
            $row->customer_comment,
            $this->convertUrl($row->formats),
            $this->reportsUrl($row->code),
            $row->result,
            $row->is_pep ?? 'No',
            $row->date_end_service,
            $row->contact_person_name,
            $row->contact_person_position,
            $row->contact_person_email,
            $row->status,
            $row->operador_to_customer_comment ?? '',
            $row->observacion ?? '',
        ];
    }

    return [
        $row->code,
        $row->created_at,
        $operador,
        $row->companies,
        $row->client_name . " " . $row->client_lastname,
        $row->type_service,
        $row->name_of_the_evaluated,
        $row->identification_number,
        $row->counterparty,
        $row->workstation,
        $row->city,
        $row->customer_comment,
        $this->convertUrl($row->formats),
        $this->reportsUrl($row->code),
        $this->supplierUrl($row->supplier_result_document),
        $row->result,
        $row->is_pep ?? 'No',
        $row->supplier_status,
        $row->date_end_service,
        $row->contact_person_name,
        $row->contact_person_position,
        $row->contact_person_email,
        $row->status,
        $row->operador_to_customer_comment ?? '',
        $row->observacion ?? '',
    ];
}
```

- [ ] **Step 4: Ajustar el rango de estilos en `styles()`**

Localizar el método `styles()` actual:

```php
public function styles(Worksheet $sheet)
{
    $colum = 'Y';
    $sheet->getStyle('A1:' . $colum . '1')->applyFromArray([...]);
    ...
    $sheet->getStyle('A1:' . $colum . $sheet->getHighestRow())->applyFromArray([...]);
```

Cambiar la primera línea del método para que use el rango correcto según el modo:

```php
public function styles(Worksheet $sheet)
{
    $colum = $this->isClientAdmin ? 'V' : 'Y';
    // el resto del método queda exactamente igual
```

El método `styles()` completo resultante es:

```php
public function styles(Worksheet $sheet)
{
    $colum = $this->isClientAdmin ? 'V' : 'Y';
    $sheet->getStyle('A1:' . $colum . '1')->applyFromArray([
        'font' => [
            'bold' => true
        ],
        'fill' => [
            'fillType' => 'solid',
            'startColor' => [
                'argb' => 'C5D9F1'
            ]
        ]
    ]);

    $sheet->getStyle('A1:' . $colum . $sheet->getHighestRow())->applyFromArray([
        'borders' => [
            'allBorders' => [
                'borderStyle' => 'thin'
            ]
        ]
    ]);
    $sheet->getStyle('A2')->applyFromArray([

    ]);
}
```

- [ ] **Step 5: Verificar el export para admin cliente**

Iniciar sesión como admin cliente. Ir a "Generar Informes". Hacer clic en "Descargar Informe". Abrir el Excel descargado y verificar:
- 22 columnas (A hasta V)
- Encabezados: Code, Fecha de solicitud, Empresa, Usuario, Tipo de servicio, Evaluado, Identificación, Contraparte, Cargo, Ciudad, Comentario del Cliente, Formatos, Informe, Concepto, ¿Es PEP?, Fecha de finalizado el servicio, Persona de contacto, Cargo de la persona de contacto, Correo de la persona de contacto, Estado, Comentario del Operador, Observación
- No aparecen: "Operador", "Documento Proveedor", "Estado del proveedor"
- Solo hay datos de la empresa del usuario autenticado

- [ ] **Step 6: Verificar que el export de otros roles no cambia**

Iniciar sesión como usuario `root` o `operador`. Ir a "Generar Informes". Descargar el informe. Verificar que el Excel tiene 25 columnas (A hasta Y) con todos los datos de siempre.

- [ ] **Step 7: Commit**

```bash
git add app/Exports/Reports/generarReports.php
git commit -m "feat: filtrar columnas internas del export para admin cliente"
```
