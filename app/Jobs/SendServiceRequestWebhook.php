<?php

namespace App\Jobs;

use App\Models\ServiceRequestModel;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendServiceRequestWebhook implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public $backoff = [10, 60, 300];

    /**
     * Create a new job instance.
     */
    public function __construct(public ServiceRequestModel $serviceRequest)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $url = config('services.alena_diligence.webhook_url');

        if (empty($url)) {
            Log::info('SendServiceRequestWebhook: WEBHOOK_ALENA_DILIGENCE no configurada, se omite el envío.', [
                'service_request_code' => $this->serviceRequest->code,
            ]);
            return;
        }

        Http::timeout(10)
            ->acceptJson()
            ->post($url, $this->payload())
            ->throw();
    }

    /**
     * Datos de la solicitud que se envían al webhook.
     */
    protected function payload(): array
    {
        $request = $this->serviceRequest;

        return [
            'code'                  => $request->code,
            'type_service'          => $request->type_service,
            'counterparty'          => $request->counterparty,
            'name_of_the_evaluated' => $request->name_of_the_evaluated,
            'identification_number' => $request->identification_number,
            'type_document'         => $request->type_document,
            'person_type'           => $request->person_type,
            'workstation'           => $request->workstation,
            'phone_1'               => $request->phone_1,
            'phone_2'               => $request->phone_2,
            'address'               => $request->address,
            'city'                  => $request->city,
            'customer_comment'      => $request->customer_comment,
            'status'                => $request->status,
            'formats'               => $request->formats,
            'members'               => $request->members,
            'created_at'            => $request->created_at?->toIso8601String(),
            'company'               => [
                'id'   => $request->user?->company?->id,
                'name' => $request->user?->company?->name,
            ],
        ];
    }

    /**
     * Se ejecuta cuando el job agota los reintentos.
     */
    public function failed(?Throwable $exception): void
    {
        Log::error('SendServiceRequestWebhook: falló el envío del webhook.', [
            'service_request_code' => $this->serviceRequest->code,
            'error'                => $exception?->getMessage(),
        ]);
    }
}
