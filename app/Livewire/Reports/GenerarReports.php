<?php

namespace App\Livewire\Reports;


use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ProviderModel;
use App\Models\CompaniesModel;
use App\Services\ServiceRequests;
use App\Models\ServiceRequestModel;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Reports\generarReports as ReportsGenerarReports;

class GenerarReports extends Component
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
    public $isClientAdmin = false;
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
        'status'                => '',
        'is_pep'                => '',
        'ddi'                   => '',
        'user_id'               => ''
    ];

    public function mount()
    {
        $this->optionsTypeService       = ServiceRequestModel::TYPE_SERVICE;
        $this->optionsStatusAccounting  = ServiceRequestModel::STATUS_ACCOUNTING;
        $this->optionsPaymentSupplier   = ServiceRequestModel::PAYMENT_SUPPLIER;
        $this->optionsStatusService     = ServiceRequestModel::STATUS;
        $this->optionsResult            = ServiceRequestModel::RESULT;
        $this->companies                = [];
        $this->optionsOperador          = [];

        if (Auth::user()->operador == 1) {
            $isAdmin = Auth::user()->roles->isNotEmpty() && Auth::user()->roles[0]->name === "Admin";
            $this->filters['user_id'] = $isAdmin ? '' : Auth::user()->id;
            $this->filters['company'] = $isAdmin ? Auth::user()->company_id : '';
            $this->isClientAdmin     = $isAdmin;
        }

        if (Auth::user()->operador == 2) {
            $this->filters['operador'] = Auth::user()->id;

            $assignedCompanyIds = Auth::user()->companies()->pluck('companies.id')->toArray();

            if (!empty($assignedCompanyIds)) {
                $this->companies = CompaniesModel::whereIn('id', $assignedCompanyIds)->select('id','name')->get()->pluck('name','id')->toArray();
                $this->filters['company'] = $assignedCompanyIds;
            } else {
                $this->companies = CompaniesModel::select('id','name')->get()->pluck('name','id')->toArray();
                $this->filters['company'] = '';
            }

            $this->optionsOperador = (Auth::user()->roles[0]->name == 'Operador')
                ? [Auth::user()->id => Auth::user()->full_name]
                : User::select('id','name','lastname')->where('operador', 2)->get()->pluck('full_name','id')->toArray();
        }

        if (Auth::user()->operador == 6) {
            $assignedCompanyIds = Auth::user()->companies()->pluck('companies.id')->toArray();

            if (empty($assignedCompanyIds) && Auth::user()->company_id) {
                $assignedCompanyIds = [Auth::user()->company_id];
            }

            if (!empty($assignedCompanyIds)) {
                $this->companies = CompaniesModel::whereIn('id', $assignedCompanyIds)->select('id','name')->get()->pluck('name','id')->toArray();
                $this->filters['company'] = $assignedCompanyIds;

                $this->optionsOperador = User::select('id','name','lastname')
                    ->where('operador', 2)
                    ->whereHas('companies', fn($q) => $q->whereIn('companies.id', $assignedCompanyIds))
                    ->get()->pluck('full_name','id')->toArray();
            } else {
                $this->companies = [];
                $this->filters['company'] = '';
                $this->optionsOperador = [];
            }
        }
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
        if ($this->isClientAdmin) {
            $this->filters['company'] = Auth::user()->company_id;
        }
        return Excel::download(new ReportsGenerarReports($this->filters, $this->isClientAdmin), 'Informe_'.date('d-m-Y-Hsi').'.xlsx');
    }

    public function reload()
    {
        $this->resetPage();
    }

    public function init()
    {
        if ($this->isClientAdmin) {
            $this->filters['company'] = Auth::user()->company_id;
        }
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
        return view('livewire.reports.generar-reports',[
            "db" => $this->dbs
        ]);
    }
}
