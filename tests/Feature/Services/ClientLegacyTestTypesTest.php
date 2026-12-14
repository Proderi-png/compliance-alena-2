<?php

namespace Tests\Feature\Services;

use App\Livewire\Admin\Clients\EditClientsLivewire;
use App\Models\CompaniesModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientLegacyTestTypesTest extends TestCase
{
    use RefreshDatabase;

    public function test_editing_a_client_preserves_historical_test_types(): void
    {
        $company = CompaniesModel::factory()->create([
            'type_of_test' => ['Preempleo' => 123],
            'services' => ['Debida Diligencia' => 100],
        ]);

        $component = new EditClientsLivewire();
        $component->companies = $company;
        $component->name = $company->name;
        $component->nit = $company->nit;
        $component->email = $company->email;
        $component->phone = $company->phone;
        $component->country = $company->country;
        $component->city = $company->city;
        $component->address = $company->address;
        $component->status = $company->status;
        $component->services = [['type_service' => 'Debida Diligencia', 'cost' => 100]];
        $component->save();

        $this->assertSame(['Preempleo' => 123], $company->fresh()->type_of_test);
        $this->assertSame(['Debida Diligencia' => 100], $company->fresh()->services);
    }
}
