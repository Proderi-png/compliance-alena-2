<?php

namespace Tests\Feature\ServiceRequest;

use App\Models\ServiceRequestModel;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SupportedServiceTypesTest extends TestCase
{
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
        $this->assertTrue(Route::has('ope.statistics.duediligences'));
    }

    public function test_legacy_provider_management_routes_are_not_registered(): void
    {
        $this->assertFalse(Route::has('admin.suppliers.index'));
        $this->assertFalse(Route::has('admin.suppliers.create'));
        $this->assertFalse(Route::has('admin.suppliers.edit'));
    }
}
