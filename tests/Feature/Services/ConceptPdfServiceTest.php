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

        // $item only needs to expose userOperator for this method
        $fakeItem = (object) ['userOperator' => $operator];

        $result = ConceptPdfService::resolveOperatorData($fakeItem);

        $this->assertSame($operator->id, $result['operator']->id);
        $this->assertEquals(base64_encode('fake-png-bytes'), $result['signatureBase64']);
        $this->assertEquals('image/png', $result['signatureMime']);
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

        $serviceRequest = ServiceRequestModel::create([
            'user_operador_id' => $operator->id,
            'user_id'          => $operator->id,
            'result'           => 'Favorable',
            'type_service'     => 'Debida Diligencia',
            'code'             => 'TST-0001',
        ]);

        $pdf = ConceptPdfService::generateConceptPdf($serviceRequest);

        $this->assertNotNull($pdf);
    }

    public function test_resolve_operator_data_returns_null_when_signature_path_set_but_file_missing(): void
    {
        Storage::fake('public');
        $operator = User::factory()->create();
        ProfileModel::create([
            'user_id'        => $operator->id,
            'workstation'    => 'Analista',
            'signature_path' => 'signatures/' . $operator->id . '/signature.png',
        ]);
        $operator->loadMissing('profile');

        // File is NOT put on disk — simulating a missing file scenario
        $fakeItem = (object) ['userOperator' => $operator];

        $result = ConceptPdfService::resolveOperatorData($fakeItem);

        $this->assertNull($result['signatureBase64']);
        $this->assertNull($result['signatureMime']);
        $this->assertNotNull($result['operator']);
    }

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
            'name_of_the_evaluated'        => 'Juan Pérez',
            'type_document'                => 'CC',
            'identification_number'        => '123456789',
            'result'                       => 'Favorable',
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
            'name_of_the_evaluated'        => 'Juan Pérez',
            'type_document'                => 'CC',
            'identification_number'        => '123456789',
            'result'                       => 'Favorable',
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

    public function test_blade_renders_name_and_line_when_operator_has_no_signature_file(): void
    {
        $operator = User::factory()->create(['name' => 'Carlos', 'lastname' => 'Ruiz']);
        ProfileModel::create([
            'user_id'        => $operator->id,
            'workstation'    => 'Gerente de Cumplimiento',
            'signature_path' => null,
        ]);
        $operator->load('profile');

        $fakeItem = (object) [
            'name_of_the_evaluated'        => 'Pedro López',
            'type_document'                => 'CC',
            'identification_number'        => '987654321',
            'result'                       => 'Favorable',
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
            'signatureBase64' => null,
            'signatureMime'   => null,
        ])->render();

        $this->assertStringContainsString('Carlos Ruiz', $html);
        $this->assertStringContainsString('Gerente de Cumplimiento', $html);
        $this->assertStringNotContainsString('data:image', $html);
    }
}
