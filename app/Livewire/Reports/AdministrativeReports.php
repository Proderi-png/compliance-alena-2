<?php

namespace App\Livewire\Reports;

use App\Exports\Reports\AdministrativeReports as ReportsAdministrativeReports;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\CompaniesModel;
use App\Models\ProviderModel;
use App\Models\ServiceRequestModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Services\ServiceRequests;
use Livewire\Component;
use Livewire\WithPagination;

class AdministrativeReports extends Component
{
    use WithPagination;
    public $companies;
    public $provider_visit;
    public $provider_polygraphy;
    public $optionsTypeService;
    public $optionsPaymentSupplier;
    private $dbs;

    public $filters = [
        'desde'                 => '',
        'hasta'                 => '',
        'company'               => '',
        'provider_polygraphy'   => '',
        'provider_visit'        => '',
        'type_service'          => '',
        'payment_supplier'      => '',
    ];

    // ================================
    // mount() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria, Estudio de seguridad, Estudio de confiabilidad
    // ================================
    public function mount()
    {
        $this->companies                = CompaniesModel::select('id','name')->whereNotIn('id', [Auth::user()->company_id] )->get()->pluck('name','id')->toArray();
        $this->provider_polygraphy      = ProviderModel::select( 'id','name')->where('status', ProviderModel::ACTIVE)->whereRaw("services REGEXP '.*\"Poligrafia\".*'")->get()->pluck('name','id')->toArray();
        $this->provider_visit           = ProviderModel::select( 'id','name')->where('status', ProviderModel::ACTIVE)->whereRaw("services REGEXP '.*\"Visita domiciliaria\".*'")->get()->pluck('name','id')->toArray();
        $this->optionsTypeService       = ['Poligrafia', 'Estudio de seguridad', 'Visita domiciliaria','Estudio de confiabilidad'];
        $this->optionsPaymentSupplier   = ServiceRequestModel::PAYMENT_SUPPLIER;
    // ================================
    // FIN mount() — LEGACY
    // ================================
    }

    public function generateReports()
    {
        $this->dispatch('alert', [
            'title' => 'Descargando informe!',
            'text'  => 'Se genero el informe exitosamente.',
            'icon'  => 'success'
        ]);
        return $this->donwload();
    }

    private function donwload()
    {
        return Excel::download(new ReportsAdministrativeReports($this->filters), 'Informe_administative_'.date('d-m-Y-Hsi').'.xlsx' );
    }

    public function reload()
    {
        $this->resetPage();
    }

    public function init()
    {
        if (count(array_filter($this->filters)) > 0) {
            $this->filters['status'] = 'Realizado';
            $db = ServiceRequests::paginatereports($this->filters);
            $this->dbs = $db;
        }
        $this->filters['status'] = '';
    }

    public function placeholder()
    {
        return <<<HTML
            <div>


                <div class="overflow-x-auto bg-white">
                    <table class="table w-full">
                        <thead>
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th><div class="h-4 bg-base-300 rounded animate-pulse"></div></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        </tr>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        </tr>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        </tr>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                        </tr>
                        <tr>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td></td>
                            <td></td>
                            <td><div class="h-4 bg-base-300 rounded animate-pulse"></div></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        </tbody>
                    </table>
                </div>

            </div>
            HTML;
    }

    public function render()
    {
        $this->init();
        return view('livewire.reports.administrative-reports',[
            "db" => $this->dbs
        ]);
    }
}
