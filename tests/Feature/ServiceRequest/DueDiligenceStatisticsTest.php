<?php

namespace Tests\Feature\ServiceRequest;

use App\Livewire\Statistics\GeneralStatistics;
use App\Models\ServiceRequestModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DueDiligenceStatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_statistics_filter_dd_and_ddi_separately(): void
    {
        $user = User::factory()->create();

        foreach (ServiceRequestModel::TYPE_SERVICE as $index => $type) {
            ServiceRequestModel::create([
                'user_id' => $user->id,
                'code' => 'STATS-' . $index,
                'type_service' => $type,
                'name_of_the_evaluated' => 'Evaluado',
                'identification_number' => '123',
                'status' => 'Realizado',
                'result' => 'Favorable',
            ]);
        }

        $component = Livewire::actingAs($user)->test(GeneralStatistics::class)
            ->assertSet('optionsTypeService', ServiceRequestModel::TYPE_SERVICE)
            ->assertViewHas('total', 2);

        foreach (ServiceRequestModel::TYPE_SERVICE as $type) {
            $component->set('type_service', $type)->assertViewHas('total', 1);
        }
    }
}
