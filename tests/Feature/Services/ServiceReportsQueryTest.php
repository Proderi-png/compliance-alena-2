<?php

namespace Tests\Feature\Services;

use App\Models\ServiceRequestModel;
use App\Models\User;
use App\Services\ServiceRequests;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceReportsQueryTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_queries_preserve_due_diligence_filters_and_historical_records(): void
    {
        $user = User::factory()->create();
        foreach (['Debida Diligencia', 'Debida Diligencia Intensificada', 'Vetting'] as $index => $type) {
            ServiceRequestModel::create([
                'user_id' => $user->id,
                'code' => 'REPORT-' . $index,
                'type_service' => $type,
                'name_of_the_evaluated' => 'Evaluado',
                'identification_number' => '123',
                'status' => 'Realizado',
            ]);
        }

        foreach (ServiceRequestModel::TYPE_SERVICE as $type) {
            $filters = ['type_service' => $type, 'company' => $user->company_id];
            $export = ServiceRequests::generalreports($filters);
            $page = ServiceRequests::paginatereports($filters);

            $this->assertCount(1, $export);
            $this->assertSame($type, $export->first()->type_service);
            $this->assertSame($user->company->name, $export->first()->companies);
            $this->assertSame($export->first()->code, $page->items()[0]->code);
        }

        $this->assertDatabaseHas('service_requests', ['type_service' => 'Vetting']);
    }
}
