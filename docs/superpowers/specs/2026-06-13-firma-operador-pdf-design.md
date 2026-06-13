# Firma del Operador en PDF de Concepto

**Fecha:** 2026-06-13
**Estado:** Aprobado

## Resumen

Agregar soporte para que cada operador suba opcionalmente una imagen de firma en su perfil. Si el operador tiene firma configurada, esta aparece automáticamente en el PDF de concepto de Debida Diligencia junto con su nombre y cargo.

## Alcance

- Solo afecta el PDF generado por `ConceptPdfService` (`notification-pdf.blade.php`)
- No requiere cambios en `formDebida` — la firma aparece automáticamente si está disponible
- La firma se sube localmente (disco `public`)

---

## 1. Base de datos

### Migración
Agregar columna `signature_path` a la tabla `profiles`:

```php
$table->string('signature_path')->nullable()->comment('Ruta de la imagen de firma del operador');
```

### ProfileModel
Agregar `signature_path` al array `$fillable` en `app/Models/ProfileModel.php`.

---

## 2. Perfil — subida de firma

### Vista: `resources/views/profile/index.blade.php`
- Agregar `enctype="multipart/form-data"` al `<form>`
- Agregar nueva sección **"Firma Digital"** debajo de la sección de contraseña con:
  - Campo `<input type="file" name="signature">` (acepta PNG, JPG; máx. 2MB)
  - Preview de la firma actual si `Auth::user()->profile->signature_path` existe
  - Campo oculto `remove_signature` + botón para eliminar la firma actual

### Controlador: `app/Http/Controllers/User/ProfileController.php` — método `update`
Lógica adicional al final del método:

```
if ($request->hasFile('signature')) {
    → validar: mimes:png,jpg,jpeg | max:2048
    → guardar en storage/app/public/signatures/{user_id}/signature.{ext}
    → crear o actualizar ProfileModel: signature_path = ruta relativa
} elseif ($request->input('remove_signature')) {
    → eliminar archivo físico si existe
    → actualizar ProfileModel: signature_path = null
}
// Si no llega ninguno → no tocar signature_path existente
```

### Request: `app/Http/Requests/Profile/ProfileUpdateRequest.php`
Agregar reglas de validación para `signature` (nullable, image, mimes, max).

---

## 3. PDF del concepto

### Servicio: `app/Services/ConceptPdfService.php` — método `generateConceptPdf`
1. Resolver operador: `$operator = $item->userOperador` (relación `user_operador_id` en `ServiceRequestModel`)
2. Verificar si tiene firma: `$operator?->profile?->signature_path`
3. Si tiene firma → leer archivo con `Storage::get()` y convertir a base64:
   ```php
   $signatureBase64 = base64_encode(Storage::disk('public')->get($operator->profile->signature_path));
   $signatureMime = mime_content_type(Storage::disk('public')->path($operator->profile->signature_path));
   ```
4. Pasar al blade:
   - `'operator' => $operator` (nombre, lastname, workstation del profile)
   - `'signatureBase64' => $signatureBase64 ?? null`
   - `'signatureMime' => $signatureMime ?? null`

### Vista: `resources/views/emails/operador/notification-pdf.blade.php`
Agregar bloque al final del `<table>`, antes del cierre, solo si `$operator` tiene perfil:

```html
@if(!empty($operator?->profile))
<tr>
  <td colspan="2" style="padding: 40px 80px 20px 80px; text-align: center;">
    @if($signatureBase64)
      <img src="data:{{ $signatureMime }};base64,{{ $signatureBase64 }}"
           style="max-height: 80px; max-width: 200px; display: block; margin: 0 auto 8px auto;">
    @endif
    <div style="border-top: 1px solid #000; width: 200px; margin: 0 auto 6px auto;"></div>
    <strong>{{ $operator->name }} {{ $operator->lastname }}</strong><br>
    <span>{{ $operator->profile->workstation ?? '' }}</span>
  </td>
</tr>
@endif
```

---

## 4. Relación `userOperador` en ServiceRequestModel

Verificar que `ServiceRequestModel` tenga la relación:
```php
public function userOperador()
{
    return $this->belongsTo(User::class, 'user_operador_id');
}
```
Si no existe, agregarla.

---

## Archivos a modificar

| Archivo | Cambio |
|---|---|
| `database/migrations/NUEVA_firma_profile.php` | Nueva migración |
| `app/Models/ProfileModel.php` | Agregar `signature_path` a `$fillable` |
| `app/Http/Requests/Profile/ProfileUpdateRequest.php` | Validación de imagen |
| `app/Http/Controllers/User/ProfileController.php` | Manejar subida/borrado |
| `resources/views/profile/index.blade.php` | Sección firma en UI |
| `app/Services/ConceptPdfService.php` | Cargar operador y firma |
| `resources/views/emails/operador/notification-pdf.blade.php` | Bloque firma en PDF |
| `app/Models/ServiceRequestModel.php` | Verificar/agregar relación `userOperador` |

---

## Decisiones de diseño

- **Base64 en el PDF:** DomPDF con imágenes locales es más confiable usando base64 embebido que rutas de archivo o URLs, evitando problemas de permisos al renderizar.
- **Sin toggle en formDebida:** La firma aparece automáticamente si existe. Si el operador no quiere que aparezca, simplemente no sube la imagen en su perfil.
- **Ruta de almacenamiento:** `signatures/{user_id}/signature.{ext}` — una firma por usuario, se sobreescribe al subir nueva.
- **Alcance limitado:** Solo el PDF de Debida Diligencia. Otros PDFs del sistema no se ven afectados.
