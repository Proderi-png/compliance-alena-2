<?php

namespace App\Livewire\Reports;

use App\Exports\Reports\generalReports as ReportsGeneralReports;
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

class GeneralReports extends Component
{
    use WithPagination;
    public $companies;
    public $provider_visit;
    public $provider_polygraphy;
    public $optionsTypeService;
    public $optionsStatusService;
    public $optionsStatusAccounting;
    public $optionsPaymentSupplier;
    public $optionsResult;
    public $optionsOperador;
    private $dbs;

    public $filters = [
        'desde'                 => '',
        'hasta'                 => '',
        'company'               => '',
        'provider_polygraphy'   => '',
        'provider_visit'        => '',
        'type_service'          => '',
        'status_service'        => '',
        'status_accounting'     => '',
        'payment_supplier'      => '',
        'result'                => '',
        'operador'              => '',
        'status'                => ''
    ];

    // ================================
    // mount() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria (filtro de proveedores)
    // ================================
    public function mount()
    {
        $this->companies                = CompaniesModel::select('id','name')->whereNotIn('id', [Auth::user()->company_id] )->get()->pluck('name','id')->toArray();
        $this->provider_polygraphy      = ProviderModel::select( 'id','name')->where('status', ProviderModel::ACTIVE)->whereRaw("services REGEXP '.*\"Poligrafia\".*'")->get()->pluck('name','id')->toArray();
        $this->provider_visit           = ProviderModel::select( 'id','name')->where('status', ProviderModel::ACTIVE)->whereRaw("services REGEXP '.*\"Visita domiciliaria\".*'")->get()->pluck('name','id')->toArray();
        $this->optionsTypeService       = ServiceRequestModel::TYPE_SERVICE;
        $this->optionsStatusAccounting  = ServiceRequestModel::STATUS_ACCOUNTING;
        $this->optionsPaymentSupplier   = ServiceRequestModel::PAYMENT_SUPPLIER;
        $this->optionsStatusService     = ServiceRequestModel::STATUS;
        $this->optionsResult            = ServiceRequestModel::RESULT;
        $this->optionsOperador          = User::select('id','name','lastname')->where('operador', 2)->get()->pluck('full_name','id')->toArray();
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
        return Excel::download(new ReportsGeneralReports($this->filters), 'Reporte_'.date('d-m-Y-Hsi').'.xlsx' );
    }

    public function reload()
    {
        $this->resetPage();
    }

    public function init()
    {
        $db = ServiceRequests::paginatereports($this->filters);
        $this->dbs = $db;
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
        return view('livewire.reports.general-reports',[
            "db" => $this->dbs
        ]);
    }
}
