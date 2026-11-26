<?php

namespace App\Livewire\Reports;

use App\Exports\Reports\AccountantReports as ReportsAccountantReports;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ProviderModel;
use App\Models\CompaniesModel;
use App\Services\ServiceRequests;
use App\Models\ServiceRequestModel;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class AccountantReports extends Component
{
    use WithPagination;
    public $companies;
    public $optionsTypeService;
    public $optionsStatusAccounting;
    private $dbs;

    public $filters = [
        'desde'                 => '',
        'hasta'                 => '',
        'company'               => '',
        'type_service'          => '',
        'status_accounting'     => '',
    ];

    // ================================
    // mount() — LEGACY tipos de servicio: Poligrafia, Visita domiciliaria, Estudio de seguridad, Estudio de confiabilidad
    // ================================
    public function mount()
    {

        $this->optionsTypeService       = ['Poligrafia', 'Estudio de seguridad', 'Visita domiciliaria','Estudio de confiabilidad'];
        $this->optionsStatusAccounting  = ServiceRequestModel::STATUS_ACCOUNTING;
        $this->companies                = CompaniesModel::select('id','name')->whereNotIn('id', [Auth::user()->company_id] )->get()->pluck('name','id')->toArray();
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
        return Excel::download(new ReportsAccountantReports($this->filters), 'Informe_accountant_'.date('d-m-Y-Hsi').'.xlsx' );
    }

    public function reload()
    {
        $this->resetPage();
    }

    public function init()
    {
        if (count(array_filter($this->filters)) > 0) {
            $this->filters['status'] = 'Realizado';
            $db = ServiceRequests::paginatereports($this->filters,10);
            $this->dbs = $db;
        }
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
        return view('livewire.reports.accountant-reports',[
            "db" => $this->dbs
        ]);

    }
}
