<?php

namespace App\Livewire\Statistics;

use App\Models\ServiceRequestModel;
use App\Models\User;
use Livewire\Component;
use Asantibanez\LivewireCharts\Facades\LivewireCharts;
use Asantibanez\LivewireCharts\Models\columnChartModel;
use Asantibanez\LivewireCharts\Models\lineChartModel;
use Asantibanez\LivewireCharts\Models\pieChartModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;



class DueDiligences extends Component
{
    public $firstRun    = true;
    public $Concepto    = null;
    public $desde       = null;
    public $hasta       = null;
    public $estado      = null;

    public $showDataLabels = true;

    public $colorStatus = [
        'Pendiente'                         => 'f6ad55',
        'En proceso'                        => '#fc8181',
        'Realizada'                         => '#fc8181',
        'Cancelada'                         => '#fc8181',
        'Intensificada'                    => 'f6ad55',
    ];


    public function placeholder()
    {
        return <<<HTML
            <div>
                <div role="status" class="card card-compact mb-4 bg-white p-4 w-full shadow animate-pulse border border-base-300 rounded-lg dark:border-base-700">
                    <div class="h-2.5 bg-base-200 rounded-full dark:bg-base-700 w-32 mb-2.5"></div>
                    <div class="w-48 h-2 mb-10 bg-base-200 rounded-full dark:bg-base-700"></div>
                    <div class="flex items-baseline mt-4 gap-6">
                        <div class="bg-base-200 rounded-t-lg h-72 w-full"></div>
                        <div class="bg-base-200 rounded-t-lg h-56 w-full"></div>
                        <div class="bg-base-200 rounded-t-lg h-72 w-full"></div>
                        <div class="bg-base-200 rounded-t-lg h-64 w-full"></div>
                        <div class="bg-base-200 rounded-t-lg h-80 w-full"></div>
                        <div class="bg-base-200 rounded-t-lg h-72 w-full"></div>
                        <div class="bg-base-200 rounded-t-lg h-80 w-full"></div>
                    </div>
                    <span class="sr-only">Loading...</span>
                </div>
                <div role="status" class="card card-compact bg-white p-4 w-full shadow animate-pulse border border-base-300 rounded-lg dark:border-base-700">
                    <div class="h-2.5 bg-base-200 rounded-full dark:bg-base-700 w-32 mb-2.5"></div>
                    <div class="w-48 h-2 mb-10 bg-base-200 rounded-full dark:bg-base-700"></div>
                    <div class="flex items-baseline mt-4 gap-6">
                        <div class="bg-base-200 rounded-t-lg h-72 w-full"></div>
                        <div class="bg-base-200 rounded-t-lg h-56 w-full"></div>
                        <div class="bg-base-200 rounded-t-lg h-72 w-full"></div>
                        <div class="bg-base-200 rounded-t-lg h-64 w-full"></div>
                        <div class="bg-base-200 rounded-t-lg h-80 w-full"></div>
                        <div class="bg-base-200 rounded-t-lg h-72 w-full"></div>
                        <div class="bg-base-200 rounded-t-lg h-80 w-full"></div>
                    </div>
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
            HTML;
    }


    public function render()
    {
        // Obtener los registros del servicio "DueDiligences" según el rol o el usuario logueado
        $DueDiligences = ServiceRequestModel::where('type_service', 'Debida Diligencia')
    ->when($this->estado ?? null, function ($query) {
        $query->where('status', $this->estado);
    })
    ->when($this->Concepto ?? null, function ($query) {
        $query->where('result', $this->Concepto);
    })
    ->when($this->desde ?? null, function ($query) {
        $query->whereDate('created_at', '>=', $this->desde);
    })
    ->when($this->hasta ?? null, function ($query) {
        $query->whereDate('created_at', '<=', $this->hasta);
    })
    // --- FILTROS DE SEGURIDAD POR ROL / USUARIO ---
    ->where(function ($query) {
        $user = Auth::user();

        if ($user->hasRole('Root')) {
            // Root ve todas las solicitudes
        }
        elseif ($user->hasRole('Operador')) {
            $assignedCompanyIds = $user->companies->pluck('id');
            if ($assignedCompanyIds->isNotEmpty()) {
                $usersInAssignedCompanies = User::whereIn('company_id', $assignedCompanyIds)->pluck('id');
                $query->whereIn('user_id', $usersInAssignedCompanies);
            }
            // Si no tiene compañías asignadas, ve todo (sin filtro)
        }
        elseif ($user->hasRole('Admin')) {
            $usersInCompany = User::whereHas('company', function ($q) use ($user) {
                $q->where('companies.id', $user->company_id);
            })->pluck('id');

            $query->whereIn('user_id', $usersInCompany);
        }
        elseif ($user->hasRole('Oficial de Cumplimiento')) {
            $assignedCompanyIds = $user->companies->pluck('id');
            $usersInAssignedCompanies = User::whereIn('company_id', $assignedCompanyIds)->pluck('id');
            $query->whereIn('user_id', $usersInAssignedCompanies);
        }
        else {
            $assignedCompanyIds = $user->companies->pluck('id');
            $usersInAssignedCompanies = User::whereIn('company_id', $assignedCompanyIds)->pluck('id');
            $query->whereIn('user_id', $usersInAssignedCompanies);
        }
    })
    ->get();

        // Agrupar los registros de Debidas Diligencias por año y Mes
        $Mes = $DueDiligences->groupBy(function ($item) {
            return $item->created_at->format('Y-M');
        });

        // Agrupar los registros de Debidas Diligencias por Mes y Dia
        $Grouped = $DueDiligences->groupBy(function ($item) {
            return $item->created_at->format('M-d');
        });

        // Agrupar los registros de Debidas Diligencias  por Concepto
        $Concept = $DueDiligences->groupBy(function ($item) {
            return $item->result;
        });

        // Agrupar los registros de Debidas Diligencias por Cliente
        $Cliente = $DueDiligences->groupBy(function ($item) {
            return $item->user->company->name;
        });

        // Agrupar los registros de Debidas Diligencias por Estado
        $Status = $DueDiligences->groupBy(function ($item) {
            return $item->status;
        });

        $dataLabelsConfig = [
            'dataLabels' => [
                'enabled'  => true,
                'offsetY'  => -20,
                'style'    => ['colors' => ['#000000'], 'fontSize' => '12px'],
            ],
            'plotOptions' => [
                'bar' => ['dataLabels' => ['position' => 'top']],
            ],
        ];

        // Generar gráfico 1
        $columnChartModel = $Mes->reduce(
            function ($columnChartModel, $data, $date) {
                $value = $data->count();
                return $columnChartModel->addColumn($date, $value, '#f6ad55');
            },
            LivewireCharts::columnChartModel()
                ->setTitle('Cantidad de Debidas Diligencias por Mes')
                ->setAnimated($this->firstRun)
                ->setLegendVisibility(false)
                ->setDataLabelsEnabled($this->showDataLabels)
                ->setJsonConfig($dataLabelsConfig)
        );

        // Generar gráfico 2
        $lineChartModel = $Grouped->reduce(
            function ($lineChartModel, $data, $date) {
                $value = $data->count(); // Contar la cantidad de Debidas Diligencias en esa fecha

                return $lineChartModel->addPoint($date, $value); // Agregar la fecha y cantidad al gráfico
            },
            LivewireCharts::lineChartModel()
                ->setTitle('Cantidad de Debidas Diligencias por Día')
                ->setAnimated($this->firstRun)
                ->setLegendVisibility(false)
                ->setDataLabelsEnabled($this->showDataLabels)
                ->setColors(['#fc8181']) // Color de la línea
        );
        // Generar gráfico 3
        $pieChartModel = $Concept->reduce(
            function ($pieChartModel, $data, $date) {
                $value = $data->count(); // Contar la cantidad de Debidas Diligencias

                return $pieChartModel->addSlice($date, $value, '#fc8181'); // Agregar la fecha y cantidad al gráfico como una porción
            },
            LivewireCharts::pieChartModel()
                ->setTitle('Numero de Debidas Diligencias segun Concepto')
                ->setAnimated($this->firstRun)
                ->setLegendVisibility(true)
                ->setDataLabelsEnabled($this->showDataLabels)
                ->setColors(['#fc8181', '#ffed4a', '#6b7280']) // Colores de las porciones
        );

        // Generar gráfico 4
        $columnChartModel2 = $Cliente->reduce(
            function ($columnChartModel2, $data, $date) {
                $value = $data->count(); // Contar la cantidad de Debidas Diligencias en esa fecha

                return $columnChartModel2->addColumn($date, $value, '#f6ad55'); // Agregar la fecha y cantidad al gráfico
            },
            LivewireCharts::columnChartModel()
                ->setTitle('Cantidad de Debidas Diligencias por Cliente')
                ->setAnimated($this->firstRun)
                ->setLegendVisibility(false)
                ->setDataLabelsEnabled($this->showDataLabels)
                ->setJsonConfig([
                    'dataLabels' => [
                        'enabled' => true,
                        'offsetX' => 20,
                        'style'   => ['colors' => ['#000000'], 'fontSize' => '12px'],
                    ],
                    'plotOptions' => [
                        'bar' => [
                            'horizontal'  => true,
                            'dataLabels'  => ['position' => 'top'],
                        ],
                    ],
                ])
        );

        // Generar gráfico 5
        $columnChartModel3 = $Status->reduce(
            function ($columnChartModel3, $data, $date) {
                $value = $data->count(); // Contar la cantidad de Debidas Diligencias en esa fecha

                return $columnChartModel3->addColumn($date, $value, '#fc8181'); // Agregar la fecha y cantidad al gráfico
            },
            LivewireCharts::columnChartModel()
                ->setTitle('Cantidad de Debidas Diligencias por Estado')
                ->setAnimated($this->firstRun)
                ->setLegendVisibility(false)
                ->setDataLabelsEnabled($this->showDataLabels)
                ->setColors(['#fc8181', '#ffed4a', '#6b7280'])
                ->setJsonConfig($dataLabelsConfig)
        );


        $this->firstRun = false;

        return view('livewire.statistics.duediligences-statistics')->with([
            'columnChartModel' => $columnChartModel,
            'columnChartModel2' => $columnChartModel2,
            'columnChartModel3' => $columnChartModel3,
            'lineChartModel' => $lineChartModel,
            'pieChartModel' => $pieChartModel,
        ]);
    }
}
