# Firma del Operador en PDF de Concepto — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Permitir a los operadores subir una imagen de firma en su perfil que aparece automáticamente (junto a nombre y cargo) al final del PDF de concepto de Debida Diligencia.

**Architecture:** Se agrega `signature_path` a la tabla `profiles`. `ProfileController::update` maneja la subida/eliminación de la imagen en el disco `public`. `ConceptPdfService` expone un nuevo método `resolveOperatorData` que carga el perfil del operador asignado y convierte la firma a base64. `generateConceptPdf` usa ese método y pasa los datos al blade. El blade renderiza el bloque de firma condicionalmente.

**Tech Stack:** Laravel 10, DomPDF (`barryvdh/laravel-dompdf`), Laravel Storage (disco `public`), PHPUnit con `RefreshDatabase`.

---

## File Map

| Archivo | Acción |
|---|---|
| `database/migrations/{ts}_add_signature_path_to_profiles_table.php` | Crear |
| `app/Models/ProfileModel.php` | Modificar — `$fillable` |
| `app/Http/Requests/Profile/ProfileUpdateRequest.php` | Modificar — validación |
| `app/Http/Controllers/User/ProfileController.php` | Modificar — subida/borrado |
| `resources/views/profile/index.blade.php` | Modificar — sección firma |
| `app/Services/ConceptPdfService.php` | Modificar — `resolveOperatorData` + usar en `generateConceptPdf` |
| `resources/views/emails/operador/notification-pdf.blade.php` | Modificar — bloque firma |
| `tests/Feature/Profile/SignatureUploadTest.php` | Crear |
| `tests/Feature/Services/ConceptPdfServiceTest.php` | Crear |

---

## Task 1: Migración y ProfileModel

**Files:**
- Create: `database/migrations/{ts}_add_signature_path_to_profiles_table.php`
- Modify: `app/Models/ProfileModel.php`
- Create: `tests/Feature/Profile/SignatureUploadTest.php`

- [ ] **Step 1: Crear el archivo de test**

```php
<?php
// tests/Feature/Profile/SignatureUploadTest.php
namespace Tests\Feature\Profile;

use App\Models\ProfileModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SignatureUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_model_accepts_signature_path(): void
    {
        $user = User::factory()->create();

        $profile = ProfileModel::create([
            'user_id'        => $user->id,
            'signature_path' => 'signatures/' . $user->id . '/signature.png',
        ]);

        $this->assertDatabaseHas('profiles', [
            'user_id'        => $user->id,
            'signature_path' => 'signatures/' . $user->id . '/signature.png',
        ]);
    }
}
```

- [ ] **Step 2: Verificar que el test falla**

```
php artisan test tests/Feature/Profile/SignatureUploadTest.php
```
Expected: FAIL — "Unknown column 'signature_path'" o similar.

- [ ] **Step 3: Crear la migración**

```
php artisan make:migration add_signature_path_to_profiles_table
```

Abrir el archivo generado en `database/migrations/` y reemplazar su contenido con:

```php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('signature_path')->nullable()->after('mobile')
                  ->comment('Ruta relativa en disco public de la imagen de firma');
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn('signature_path');
        });
    }
};
```

- [ ] **Step 4: Agregar `signature_path` al fillable de ProfileModel**

En `app/Models/ProfileModel.php`, reemplazar el array `$fillable`:

```php
protected $fillable = [
    'user_id',
    'workstation',
    'department',
    'mobile',
    'signature_path',
];
```

- [ ] **Step 5: Ejecutar migración y test**

```
php artisan migrate
php artisan test tests/Feature/Profile/SignatureUploadTest.php
```
Expected: PASS (1 test).

- [ ] **Step 6: Commit**

```
git add database/migrations/ app/Models/ProfileModel.php tests/Feature/Profile/SignatureUploadTest.php
git commit -m "feat: agregar signature_path a profiles"
```

---

## Task 2: Controlador — subida y eliminación de firma

**Files:**
- Modify: `app/Http/Requests/Profile/ProfileUpdateRequest.php`
- Modify: `app/Http/Controllers/User/ProfileController.php`
- Modify: `tests/Feature/Profile/SignatureUploadTest.php` (agregar tests)

- [ ] **Step 1: Agregar tests de subida y eliminación**

En `tests/Feature/Profile/SignatureUploadTest.php`, agregar estos métodos dentro de la clase (después del test existente):

```php
public function test_operator_can_upload_signature(): void
{
    Storage::fake('public');
    $user = User::factory()->create();
    $file = UploadedFile::fake()->image('firma.png', 200, 80);

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name'      => $user->name,
            'signature' => $file,
        ])
        ->assertRedirect(route('profile.index'));

    Storage::disk('public')->assertExists('signatures/' . $user->id . '/signature.png');

    $this->assertDatabaseHas('profiles', [
        'user_id'        => $user->id,
        'signature_path' => 'signatures/' . $user->id . '/signature.png',
    ]);
}

public function test_operator_can_remove_signature(): void
{
    Storage::fake('public');
    $user = User::factory()->create();
    Storage::disk('public')->put('signatures/' . $user->id . '/signature.png', 'fake-data');
    ProfileModel::updateOrCreate(
        ['user_id' => $user->id],
        ['signature_path' => 'signatures/' . $user->id . '/signature.png']
    );

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name'             => $user->name,
            'remove_signature' => '1',
        ])
        ->assertRedirect(route('profile.index'));

    Storage::disk('public')->assertMissing('signatures/' . $user->id . '/signature.png');

    $profile = ProfileModel::where('user_id', $user->id)->first();
    $this->assertNull($profile->signature_path);
}

public function test_existing_signature_unchanged_when_no_file_submitted(): void
{
    Storage::fake('public');
    $user = User::factory()->create();
    Storage::disk('public')->put('signatures/' . $user->id . '/signature.png', 'fake-data');
    ProfileModel::updateOrCreate(
        ['user_id' => $user->id],
        ['signature_path' => 'signatures/' . $user->id . '/signature.png']
    );

    $this->actingAs($user)
        ->put(route('profile.update'), ['name' => 'Nuevo Nombre'])
        ->assertRedirect(route('profile.index'));

    $this->assertDatabaseHas('profiles', [
        'user_id'        => $user->id,
        'signature_path' => 'signatures/' . $user->id . '/signature.png',
    ]);
}
```

- [ ] **Step 2: Verificar que los nuevos tests fallan**

```
php artisan test tests/Feature/Profile/SignatureUploadTest.php
```
Expected: test_profile_model_accepts_signature_path pasa, los 3 nuevos fallan.

- [ ] **Step 3: Actualizar ProfileUpdateRequest**

Reemplazar el método `rules()` en `app/Http/Requests/Profile/ProfileUpdateRequest.php`:

```php
public function rules()
{
    return [
        'name'             => 'required',
        'password'         => 'nullable|min:5|confirmed',
        'signature'        => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        'remove_signature' => 'nullable|in:0,1',
    ];
}
```

- [ ] **Step 4: Actualizar ProfileController**

Agregar al principio del archivo (junto a los otros `use`):

```php
use Illuminate\Support\Facades\Storage;
use App\Models\ProfileModel;
```

Reemplazar el método `update` en `app/Http/Controllers/User/ProfileController.php`:

```php
public function update(ProfileUpdateRequest $request)
{
    Auth::user()->update($request->only('name', 'lastname'));

    if ($request->input('password')) {
        Auth::user()->update([
            'password' => bcrypt($request->input('password'))
        ]);
    }

    if ($request->hasFile('signature')) {
        $ext  = $request->file('signature')->getClientOriginalExtension();
        $path = $request->file('signature')->storeAs(
            'signatures/' . Auth::id(),
            'signature.' . $ext,
            'public'
        );
        ProfileModel::updateOrCreate(
            ['user_id' => Auth::id()],
            ['signature_path' => $path]
        );
    } elseif ($request->input('remove_signature') == '1') {
        $profile = ProfileModel::where('user_id', Auth::id())->first();
        if ($profile && $profile->signature_path) {
            Storage::disk('public')->delete($profile->signature_path);
            $profile->update(['signature_path' => null]);
        }
    }

    return redirect()->route('profile.index')->with('success', 'Perfil actualizado.');
}
```

- [ ] **Step 5: Correr todos los tests y verificar que pasan**

```
php artisan test tests/Feature/Profile/SignatureUploadTest.php
```
Expected: PASS (4 tests).

- [ ] **Step 6: Commit**

```
git add app/Http/Requests/Profile/ProfileUpdateRequest.php app/Http/Controllers/User/ProfileController.php tests/Feature/Profile/SignatureUploadTest.php
git commit -m "feat: controlador maneja subida y eliminación de firma en perfil"
```

---

## Task 3: Vista del perfil — sección de firma

**Files:**
- Modify: `resources/views/profile/index.blade.php`

- [ ] **Step 1: Agregar `enctype` al formulario**

En `resources/views/profile/index.blade.php`, cambiar la línea:

```html
<form action="{{ route('profile.update') }}" method="post">
```
por:
```html
<form action="{{ route('profile.update') }}" method="post" enctype="multipart/form-data">
```

- [ ] **Step 2: Agregar la sección Firma Digital**

Insertar el siguiente bloque entre el cierre del div de "Cambio de Contraseña" y el div del botón "Actualizar" (`<div class="flex items-center justify-end mt-6">`):

```html
<!-- Firma Digital -->
<div>
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Firma Digital</h3>
    <div class="space-y-4">
        @php use Illuminate\Support\Facades\Storage; @endphp
        @if(Auth::user()->profile?->signature_path)
            <div>
                <p class="text-sm text-gray-600 mb-2">Firma actual:</p>
                <img src="{{ Storage::url(Auth::user()->profile->signature_path) }}"
                     alt="Firma actual"
                     class="max-h-20 border border-gray-200 rounded p-2 bg-white">
            </div>
            <div>
                <input type="hidden" name="remove_signature" value="0" id="remove_signature_input">
                <button type="button"
                        onclick="document.getElementById('remove_signature_input').value='1'; this.closest('form').submit();"
                        class="text-sm text-red-600 hover:underline">
                    Eliminar firma actual
                </button>
            </div>
        @endif
        <div>
            <x-label for="signature" value="Subir firma (PNG o JPG, máx. 2MB)" />
            <input id="signature" type="file" name="signature" accept=".png,.jpg,.jpeg"
                   class="block mt-1 w-full text-sm text-gray-500
                          file:mr-4 file:py-2 file:px-4 file:rounded file:border-0
                          file:text-sm file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
            <p class="text-sm text-gray-500 mt-1">
                Sube tu imagen de firma. Si ya tienes una, será reemplazada.
            </p>
            @error('signature')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>
```

- [ ] **Step 3: Asegurarse que el enlace de storage esté activo**

Si `public/storage` no existe como enlace simbólico:
```
php artisan storage:link
```

- [ ] **Step 4: Verificar visualmente**

Iniciar el servidor y visitar `/profile`:
```
php artisan serve
```
- Confirmar que aparece la sección "Firma Digital"
- Subir una imagen PNG y verificar que se muestra la preview
- Hacer clic en "Eliminar firma actual" y verificar que desaparece

- [ ] **Step 5: Commit**

```
git add resources/views/profile/index.blade.php
git commit -m "feat: sección de firma digital en perfil de usuario"
```

---

## Task 4: ConceptPdfService — cargar operador y firma

**Files:**
- Modify: `app/Services/ConceptPdfService.php`
- Create: `tests/Feature/Services/ConceptPdfServiceTest.php`

- [ ] **Step 1: Crear el archivo de test**

```php
<?php
// tests/Feature/Services/ConceptPdfServiceTest.php
namespace Tests\Feature\Services;

use App\Models\ProfileModel;
use App\Models\ServiceRequestModel;
use App\Models\User;
use App\Services\ConceptPdfService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ConceptPdfServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_resolve_operator_data_returns_base64_when_signature_exists(): void
    {
        Storage::fake('public');
        $operator = User::factory()->create();
        Storage::disk('public')->put(
            'signatures/' . $operator->id . '/signature.png',
            'fake-png-bytes'
        );
        ProfileModel::create([
            'user_id'        => $operator->id,
            'workstation'    => 'Analista de Cumplimiento',
            'signature_path' => 'signatures/' . $operator->id . '/signature.png',
        ]);
        $operator->load('profile');

        // $item solo necesita exponer userOperator para este método
        $fakeItem = (object) ['userOperator' => $operator];

        $result = ConceptPdfService::resolveOperatorData($fakeItem);

        $this->assertSame($operator->id, $result['operator']->id);
        $this->assertEquals(base64_encode('fake-png-bytes'), $result['signatureBase64']);
        $this->assertNotNull($result['signatureMime']);
    }

    public function test_resolve_operator_data_returns_null_signature_when_no_file(): void
    {
        Storage::fake('public');
        $operator = User::factory()->create();
        ProfileModel::create([
            'user_id'        => $operator->id,
            'workstation'    => 'Analista',
            'signature_path' => null,
        ]);
        $operator->load('profile');

        $fakeItem = (object) ['userOperator' => $operator];

        $result = ConceptPdfService::resolveOperatorData($fakeItem);

        $this->assertNull($result['signatureBase64']);
        $this->assertNull($result['signatureMime']);
    }

    public function test_resolve_operator_data_returns_nulls_when_no_operator(): void
    {
        $fakeItem = (object) ['userOperator' => null];

        $result = ConceptPdfService::resolveOperatorData($fakeItem);

        $this->assertNull($result['operator']);
        $this->assertNull($result['signatureBase64']);
        $this->assertNull($result['signatureMime']);
    }

    public function test_generate_concept_pdf_completes_when_operator_has_signature(): void
    {
        Storage::fake('public');
        $operator = User::factory()->create();
        Storage::disk('public')->put(
            'signatures/' . $operator->id . '/signature.png',
            'fake-png-bytes'
        );
        ProfileModel::create([
            'user_id'        => $operator->id,
            'workstation'    => 'Analista',
            'signature_path' => 'signatures/' . $operator->id . '/signature.png',
        ]);

        $serviceRequest = ServiceRequestModel::factory()->create([
            'user_operador_id' => $operator->id,
            'user_id'          => $operator->id,
            'result'           => 'Favorable',
            'type_service'     => 'Debida Diligencia',
        ]);

        $pdf = ConceptPdfService::generateConceptPdf($serviceRequest);

        $this->assertNotNull($pdf);
    }
}
```

- [ ] **Step 2: Verificar que los tests fallan**

```
php artisan test tests/Feature/Services/ConceptPdfServiceTest.php
```
Expected: FAIL — "Call to undefined method resolveOperatorData".

- [ ] **Step 3: Agregar `resolveOperatorData` y actualizar `generateConceptPdf` en ConceptPdfService**

En `app/Services/ConceptPdfService.php`, agregar el `use` al inicio:

```php
use Illuminate\Support\Facades\Storage;
```

Agregar el nuevo método estático `resolveOperatorData` antes del método `getFileName`:

```php
/**
 * Resolver datos del operador asignado para el PDF (nombre, cargo, firma en base64).
 */
public static function resolveOperatorData($item): array
{
    $operator = $item->userOperator ?? null;
    $operator?->load('profile');

    $signatureBase64 = null;
    $signatureMime   = null;

    if (
        $operator?->profile?->signature_path &&
        Storage::disk('public')->exists($operator->profile->signature_path)
    ) {
        $signatureBase64 = base64_encode(
            Storage::disk('public')->get($operator->profile->signature_path)
        );
        $signatureMime = Storage::disk('public')->mimeType($operator->profile->signature_path);
    }

    return [
        'operator'        => $operator,
        'signatureBase64' => $signatureBase64,
        'signatureMime'   => $signatureMime,
    ];
}
```

En el método `generateConceptPdf`, agregar antes de la llamada a `Pdf::loadView`:

```php
$operatorData = self::resolveOperatorData($item);
```

Y en el array que se pasa a `Pdf::loadView`, agregar al final:

```php
'operator'        => $operatorData['operator'],
'signatureBase64' => $operatorData['signatureBase64'],
'signatureMime'   => $operatorData['signatureMime'],
```

El array final queda así:

```php
$pdf = Pdf::loadView('emails.operador.notification-pdf', [
    'item'            => $item,
    'date'            => $date,
    'comment'         => $comment,
    'observations'    => $observations,
    'color'           => $color,
    'is_pep'          => $is_pep,
    'consult_number'  => $consultNumber,
    'operator'        => $operatorData['operator'],
    'signatureBase64' => $operatorData['signatureBase64'],
    'signatureMime'   => $operatorData['signatureMime'],
]);
```

- [ ] **Step 4: Correr tests y verificar que pasan**

```
php artisan test tests/Feature/Services/ConceptPdfServiceTest.php
```
Expected: PASS (4 tests).

- [ ] **Step 5: Commit**

```
git add app/Services/ConceptPdfService.php tests/Feature/Services/ConceptPdfServiceTest.php
git commit -m "feat: ConceptPdfService carga firma del operador para el PDF"
```

---

## Task 5: Blade del PDF — bloque de firma

**Files:**
- Modify: `resources/views/emails/operador/notification-pdf.blade.php`
- Modify: `tests/Feature/Services/ConceptPdfServiceTest.php` (agregar tests de renderizado blade)

- [ ] **Step 1: Agregar tests de renderizado del blade**

En `tests/Feature/Services/ConceptPdfServiceTest.php`, agregar estos métodos dentro de la clase:

```php
public function test_blade_renders_signature_block_when_operator_has_profile(): void
{
    $operator = User::factory()->create(['name' => 'María', 'lastname' => 'López']);
    ProfileModel::create([
        'user_id'        => $operator->id,
        'workstation'    => 'Oficial de Cumplimiento',
        'signature_path' => 'signatures/test/firma.png',
    ]);
    $operator->load('profile');

    $fakeItem = (object) [
        'name_of_the_evaluated' => 'Juan Pérez',
        'type_document'         => 'CC',
        'identification_number' => '123456789',
        'result'                => 'Favorable',
        'operador_to_customer_comment' => null,
    ];

    $html = view('emails.operador.notification-pdf', [
        'item'            => $fakeItem,
        'date'            => '13 de junio de 2026',
        'comment'         => '',
        'observations'    => '',
        'color'           => '#008000',
        'is_pep'          => 'No',
        'consult_number'  => '001',
        'operator'        => $operator,
        'signatureBase64' => 'base64TestData==',
        'signatureMime'   => 'image/png',
    ])->render();

    $this->assertStringContainsString('María López', $html);
    $this->assertStringContainsString('Oficial de Cumplimiento', $html);
    $this->assertStringContainsString('base64TestData==', $html);
}

public function test_blade_hides_signature_block_when_no_operator(): void
{
    $fakeItem = (object) [
        'name_of_the_evaluated' => 'Juan Pérez',
        'type_document'         => 'CC',
        'identification_number' => '123456789',
        'result'                => 'Favorable',
        'operador_to_customer_comment' => null,
    ];

    $html = view('emails.operador.notification-pdf', [
        'item'            => $fakeItem,
        'date'            => '13 de junio de 2026',
        'comment'         => '',
        'observations'    => '',
        'color'           => '#008000',
        'is_pep'          => 'No',
        'consult_number'  => '001',
        'operator'        => null,
        'signatureBase64' => null,
        'signatureMime'   => null,
    ])->render();

    $this->assertStringNotContainsString('data:image', $html);
}
```

- [ ] **Step 2: Verificar que los tests fallan**

```
php artisan test tests/Feature/Services/ConceptPdfServiceTest.php --filter=blade
```
Expected: FAIL — el bloque de firma aún no existe en el blade.

- [ ] **Step 3: Agregar el bloque de firma al blade**

En `resources/views/emails/operador/notification-pdf.blade.php`, agregar la siguiente fila `<tr>` antes del cierre `</table>`:

```html
@if(!empty($operator) && $operator->profile)
<tr>
    <td colspan="2" style="padding: 40px 80px 30px 80px; text-align: center;">
        @if($signatureBase64)
            <img src="data:{{ $signatureMime }};base64,{{ $signatureBase64 }}"
                 style="max-height: 80px; max-width: 220px; display: block; margin: 0 auto 10px auto;">
        @endif
        <div style="border-top: 1px solid #000; width: 220px; margin: 0 auto 8px auto;"></div>
        <strong>{{ $operator->name }} {{ $operator->lastname }}</strong><br>
        <span>{{ $operator->profile->workstation ?? '' }}</span>
    </td>
</tr>
@endif
```

- [ ] **Step 4: Correr todos los tests**

```
php artisan test tests/Feature/Services/ConceptPdfServiceTest.php
```
Expected: PASS (6 tests en total).

- [ ] **Step 5: Correr la suite completa para detectar regresiones**

```
php artisan test
```
Expected: todos los tests existentes siguen pasando.

- [ ] **Step 6: Commit final**

```
git add resources/views/emails/operador/notification-pdf.blade.php tests/Feature/Services/ConceptPdfServiceTest.php
git commit -m "feat: bloque de firma del operador en PDF de concepto de Debida Diligencia"
```

---

## Verificación manual end-to-end

1. Iniciar el servidor: `php artisan serve`
2. Ingresar como operador, ir a `/profile`, subir una imagen de firma PNG
3. Gestionar una solicitud de Debida Diligencia y marcarla como "Realizado"
4. Descargar el PDF del concepto — confirmar que aparece la imagen de firma, el nombre del operador y su cargo al final del documento
5. Ir al perfil, eliminar la firma, descargar el PDF nuevamente — confirmar que el bloque de firma no aparece
