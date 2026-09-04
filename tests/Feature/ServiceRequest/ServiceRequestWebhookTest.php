<?php

namespace Tests\Feature\ServiceRequest;

use App\Jobs\SendServiceRequestWebhook;
use App\Models\ServiceRequestModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ServiceRequestWebhookTest extends TestCase
{
    use RefreshDatabase;

    private function makeServiceRequest(User $user): ServiceRequestModel
    {
        return ServiceRequestModel::create([
            'user_id'               => $user->id,
            'code'                  => 'TEST-' . uniqid(),
            'type_service'          => 'Debida Diligencia',
            'counterparty'          => 'Cliente',
            'name_of_the_evaluated' => 'Juan Perez',
            'identification_number' => '12345678',
            'type_document'         => 'CC',
            'person_type'           => 'Natural',
            'phone_1'               => '3001234567',
            'address'               => 'Calle 1 # 2-3',
            'city'                  => 'Bogota',
            'customer_comment'      => 'Comentario de prueba',
            'status'                => 'Pendiente',
            'formats'               => ['rut_file' => ['https://example.com/rut.pdf']],
            'members'               => [],
        ]);
    }

    public function test_job_posts_service_request_payload_to_configured_webhook(): void
    {
        Http::fake(['https://webhook.example.com/*' => Http::response([], 200)]);
        config()->set('services.alena_diligence.webhook_url', 'https://webhook.example.com/alena');

        $user = User::factory()->create();
        $serviceRequest = $this->makeServiceRequest($user);

        (new SendServiceRequestWebhook($serviceRequest))->handle();

        Http::assertSent(function ($request) use ($serviceRequest) {
            $data = $request->data();

            return $request->url() === 'https://webhook.example.com/alena'
                && $request->hasHeader('Accept', 'application/json')
                && $data['code'] === $serviceRequest->code
                && $data['type_service'] === 'Debida Diligencia'
                && $data['counterparty'] === 'Cliente'
                && $data['name_of_the_evaluated'] === 'Juan Perez'
                && $data['identification_number'] === '12345678'
                && $data['status'] === 'Pendiente'
                && $data['formats'] === ['rut_file' => ['https://example.com/rut.pdf']]
                && array_key_exists('company', $data)
                && array_key_exists('created_at', $data);
        });
    }

    public function test_job_does_nothing_when_webhook_url_is_not_configured(): void
    {
        Http::fake();
        config()->set('services.alena_diligence.webhook_url', null);

        $user = User::factory()->create();
        $serviceRequest = $this->makeServiceRequest($user);

        (new SendServiceRequestWebhook($serviceRequest))->handle();

        Http::assertNothingSent();
    }
}
