<?php

namespace Tests\Feature\ServiceRequest;

use App\Http\Controllers\proderiController;
use App\Livewire\Module\ServiceRequest\CreateServiceRequestLivewire;
use App\Models\CompaniesModel;
use App\Models\ServiceRequestModel;
use App\Services\CompaniesService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Tests\TestCase;

class SupportedServiceTypesTest extends TestCase
{
    use RefreshDatabase;
    public function test_only_due_diligence_service_types_are_offered(): void
    {
        $this->assertSame([
            'Debida Diligencia',
            'Debida Diligencia Intensificada',
        ], ServiceRequestModel::TYPE_SERVICE);
    }

    public function test_legacy_service_statistics_routes_are_not_registered(): void
    {
        $this->assertFalse(Route::has('ope.statistics.polygraphy'));
        $this->assertFalse(Route::has('ope.statistics.visit'));
        $this->assertFalse(Route::has('ope.statistics.investigations'));
        $this->assertFalse(Route::has('ope.statistics.vetting'));
        $this->assertFalse(Route::has('ope.statistics.study'));
        $this->assertFalse(Route::has('ope.statistics.analisis'));
        $this->assertFalse(Route::has('ope.service-request.send-comments'));
        $this->assertTrue(Route::has('ope.statistics.duediligences'));
    }

    public function test_legacy_provider_management_routes_are_not_registered(): void
    {
        $this->assertFalse(Route::has('admin.suppliers.index'));
        $this->assertFalse(Route::has('admin.suppliers.create'));
        $this->assertFalse(Route::has('admin.suppliers.edit'));
        $this->assertFalse(class_exists(\App\Livewire\Admin\Suppliers\CreateSuppliersLivewire::class));
        $this->assertFalse(class_exists(\App\Livewire\Admin\Suppliers\EditSuppliersLivewire::class));
        $this->assertFalse(class_exists(\App\Livewire\Admin\Suppliers\SuppliersLivewire::class));
    }

    public function test_legacy_spreadsheet_import_entry_points_are_removed(): void
    {
        foreach (['proderiProvider', 'provider_create', 'proderiPoligrafia', 'proderiVisita', 'proderiInvestigaciones', 'proderiFinancieros', 'poligrafia_create', 'domiciliaria_create', 'investigaciones_create', 'financieros_create'] as $method) {
            $this->assertFalse(method_exists(proderiController::class, $method));
        }
    }

    public function test_company_options_preserve_contracted_due_diligence_and_exclude_legacy_services(): void
    {
        $company = CompaniesModel::factory()->create(['services' => [
            'Debida Diligencia' => 1,
            'Debida Diligencia Intensificada' => 1,
            'Poligrafia' => 1,
            'Vetting' => 1,
        ]]);

        $this->assertSame([
            'Debida Diligencia' => 'Debida Diligencia',
            'Debida Diligencia Intensificada' => 'Debida Diligencia Intensificada',
        ], CompaniesService::pluckService($company->id));

        $this->assertArrayHasKey('Poligrafia', $company->fresh()->services);
    }

    public function test_company_options_do_not_grant_uncontracted_due_diligence_services(): void
    {
        $company = CompaniesModel::factory()->create(['services' => [
            'Debida Diligencia' => 1,
            'Análisis financiero' => 1,
        ]]);

        $this->assertSame([
            'Debida Diligencia' => 'Debida Diligencia',
        ], CompaniesService::pluckService($company->id));
    }

    public function test_create_form_offers_only_contracted_due_diligence_types(): void
    {
        $company = CompaniesModel::factory()->create(['services' => [
            'Debida Diligencia' => 100,
            'Debida Diligencia Intensificada' => 200,
            'Poligrafia' => 300,
        ]]);
        $user = \App\Models\User::factory()->create(['company_id' => $company->id]);

        Livewire::actingAs($user)
            ->test(CreateServiceRequestLivewire::class)
            ->assertFormFieldExists('type_service', function ($field) {
                return array_keys($field->getOptions()) === ServiceRequestModel::TYPE_SERVICE;
            });
    }
}
