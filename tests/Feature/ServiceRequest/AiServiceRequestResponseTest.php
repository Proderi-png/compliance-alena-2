<?php

namespace Tests\Feature\ServiceRequest;

use App\Models\ServiceRequestModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiServiceRequestResponseTest extends TestCase
{
    use RefreshDatabase;

    private const TOKEN = 'test-webhook-token';

    private function makeServiceRequest(User $user): ServiceRequestModel
    {
        return ServiceRequestModel::create([
            'user_id'               => $user->id,
            'code'                  => 'OSR-' . uniqid(),
            'type_service'          => 'Debida Diligencia',
            'counterparty'          => 'Cliente',
            'name_of_the_evaluated' => 'Juan Perez',
            'identification_number' => '12345678',
            'status'                => 'En proceso',
        ]);
    }

    private function aiPayload(string $code): array
    {
        return [
            'code'                    => $code,
            'no_vixor'                => 'VX-12345',
            'type_service'            => 'Debida Diligencia',
            'company'                 => ['id' => 1, 'name' => 'Empresa SAS'],
            'concepto_final'          => 'FAVORABLE',
            'requiere_revision_humana' => false,
            'resumen'                 => 'Resumen de la diligencia.',
            'conclusion'              => 'Conclusión de la diligencia.',
            'sujetos'                 => [
                [
                    'nombre'         => 'Juan Perez',
                    'identificador'  => '12345678',
                    'rol'            => 'Evaluado',
                    'contraparte'    => 'Cliente',
                    'no_vixor'       => 'VX-12345',
                    'concepto'       => 'FAVORABLE',
                    'msj'            => 'Sin hallazgos.',
                    'nivel_confianza' => 'ALTO',
                ],
            ],
            'archivos'                => ['https://example.com/informe.pdf'],
            'fecha'                   => '2026-07-20',
        ];
    }

    // -------------------------------------------------------------------------
    // Endpoint
    // -------------------------------------------------------------------------

    public function test_endpoint_stores_ai_response_as_pending(): void
    {
        config()->set('services.alena_diligence.token', self::TOKEN);

        $user = User::factory()->create();
        $serviceRequest = $this->makeServiceRequest($user);

        $response = $this->postJson(
            "/api/operaciones/service-request/ai-response/{$serviceRequest->code}",
            $this->aiPayload($serviceRequest->code),
            ['X-Webhook-Token' => self::TOKEN],
        );

        $response->assertOk();

        $serviceRequest->refresh();
        $this->assertSame('Pendiente', $serviceRequest->ai_response_status);
        $this->assertSame('FAVORABLE', $serviceRequest->ai_response['concepto_final']);
        $this->assertSame('VX-12345', $serviceRequest->ai_response['no_vixor']);
    }

    public function test_endpoint_rejects_invalid_token(): void
    {
        config()->set('services.alena_diligence.token', self::TOKEN);

        $user = User::factory()->create();
        $serviceRequest = $this->makeServiceRequest($user);

        $this->postJson(
            "/api/operaciones/service-request/ai-response/{$serviceRequest->code}",
            $this->aiPayload($serviceRequest->code),
            ['X-Webhook-Token' => 'token-incorrecto'],
        )->assertUnauthorized();

        $this->postJson(
            "/api/operaciones/service-request/ai-response/{$serviceRequest->code}",
            $this->aiPayload($serviceRequest->code),
        )->assertUnauthorized();

        $this->assertNull($serviceRequest->refresh()->ai_response_status);
    }

    public function test_endpoint_returns_404_for_unknown_code(): void
    {
        config()->set('services.alena_diligence.token', self::TOKEN);

        $this->postJson(
            '/api/operaciones/service-request/ai-response/OSR-NO-EXISTE',
            $this->aiPayload('OSR-NO-EXISTE'),
            ['X-Webhook-Token' => self::TOKEN],
        )->assertNotFound();
    }

    // -------------------------------------------------------------------------
    // Aprobación / rechazo
    // -------------------------------------------------------------------------

    public function test_approve_ai_response_closes_the_service_request(): void
    {
        $user = User::factory()->create();
        $serviceRequest = $this->makeServiceRequest($user);
        $serviceRequest->update([
            'ai_response'        => $this->aiPayload($serviceRequest->code),
            'ai_response_status' => 'Pendiente',
        ]);

        $serviceRequest->approveAiResponse([
            'is_pep'                  => 'No',
            'contact_person_name'     => 'Maria Gomez',
            'contact_person_position' => 'Gerente de Cumplimiento',
            'contact_person_email'    => 'maria.gomez@empresa.com',
            'observacion'             => 'Observación editada por el operador.',
        ]);
        $serviceRequest->refresh();

        $this->assertSame('Realizado', $serviceRequest->status);
        $this->assertSame('Favorable', $serviceRequest->result);
        $this->assertSame('No', $serviceRequest->is_pep);
        $this->assertSame('Maria Gomez', $serviceRequest->contact_person_name);
        $this->assertSame('Gerente de Cumplimiento', $serviceRequest->contact_person_position);
        $this->assertSame('maria.gomez@empresa.com', $serviceRequest->contact_person_email);
        $this->assertSame('Observación editada por el operador.', $serviceRequest->observacion);
        $this->assertSame('https://example.com/informe.pdf', $serviceRequest->result_document);
        $this->assertSame('VX-12345', $serviceRequest->num_consult);
        $this->assertSame('Por facturar', $serviceRequest->status_accounting);
        $this->assertSame('Aprobada', $serviceRequest->ai_response_status);
        $this->assertNotNull($serviceRequest->date_end_service);
    }

    public function test_approve_ai_response_uses_ai_observacion_when_no_data_is_given(): void
    {
        $user = User::factory()->create();
        $serviceRequest = $this->makeServiceRequest($user);
        $serviceRequest->update([
            'ai_response'        => $this->aiPayload($serviceRequest->code),
            'ai_response_status' => 'Pendiente',
        ]);

        $serviceRequest->approveAiResponse();
        $serviceRequest->refresh();

        $this->assertStringContainsString('Resumen de la diligencia.', (string) $serviceRequest->observacion);
        $this->assertStringContainsString('Conclusión de la diligencia.', (string) $serviceRequest->observacion);
    }

    public function test_ai_result_concept_mapping(): void
    {
        $user = User::factory()->create();
        $serviceRequest = $this->makeServiceRequest($user);

        foreach (['FAVORABLE' => 'Favorable', 'DESFAVORABLE' => 'Desfavorable', 'REVISION' => 'Para revisión', 'OTRO' => 'Sin Definir'] as $concepto => $expected) {
            $serviceRequest->ai_response = ['concepto_final' => $concepto];
            $this->assertSame($expected, $serviceRequest->aiResultConcept());
        }
    }

    public function test_reject_ai_response_keeps_request_untouched(): void
    {
        $user = User::factory()->create();
        $serviceRequest = $this->makeServiceRequest($user);
        $serviceRequest->update([
            'ai_response'        => $this->aiPayload($serviceRequest->code),
            'ai_response_status' => 'Pendiente',
        ]);

        $serviceRequest->rejectAiResponse();
        $serviceRequest->refresh();

        $this->assertSame('Rechazada', $serviceRequest->ai_response_status);
        $this->assertSame('En proceso', $serviceRequest->status);
        $this->assertNotSame('Favorable', $serviceRequest->result);
        $this->assertNull($serviceRequest->date_end_service);
    }

    public function test_has_pending_ai_response(): void
    {
        $user = User::factory()->create();
        $serviceRequest = $this->makeServiceRequest($user);

        $this->assertFalse($serviceRequest->hasPendingAiResponse());

        $serviceRequest->update([
            'ai_response'        => $this->aiPayload($serviceRequest->code),
            'ai_response_status' => 'Pendiente',
        ]);

        $this->assertTrue($serviceRequest->refresh()->hasPendingAiResponse());
    }
}
