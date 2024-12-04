<?php

namespace App\Livewire\Statistics;

use App\Models\ServiceRequestModel;
use Livewire\Component;
use Asantibanez\LivewireCharts\Facades\LivewireCharts;
use Asantibanez\LivewireCharts\Models\columnChartModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;



class GeneralStatistics extends Component
{
    public $desde                   = null;
    public $hasta                   = null;
    public $estado                  = null;
    public $concepto                = null;
    public $firstRun                = true;
    public $type_service            = null;
    public $optionsResult           = [];
    public $optionsTypeService      = [];
    public $optionsStatusService    = [];

    public $showDataLabels = true;

    public $colorStatus = [
        'Pendiente'                         => 'f6ad55',
        'En proceso'                        => '#fc8181',
        'Realizada'                         => '#fc8181',
        'Cancelada'                         => '#fc8181',
        'No se presento'                    => 'f6ad55',
        'Vetting realizado'                 => '#90cdf4',
        'Poligrafia agendada'               => '#66DA26',
        'Poligrafia realizada'              => '#90cdf4',
        'Poligrafia reprogramada'           => 'f6ad55',
        'Cancelada por el cliente'          => '#90cdf4',
        'Visita domiciliaria agendada'      => 'f6ad55',
        'Visita domiciliaria cancelada'     => '#fc8181',
        'Visita domiciliaria reprogramada'  => 'f6ad55',
    ];


    public function mount()
    {
        $this->optionsResult        = ServiceRequestModel::RESULT;
        $this->optionsStatusService = ServiceRequestModel::STATUS;
        $this->optionsTypeService   = ServiceRequestModel::TYPE_SERVICE;
    }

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
        // Definir un array de colores
        $colors = [
            '#f6ad55', '#fc8181', '#90cdf4', '#66c2a5', '#ff7f0e',
            '#d62728', '#9467bd', '#8c564b', '#2ca02c', '#1f77b4',
            '#e377c2', '#17becf', '#bcbd22', '#ffbb78', '#98df8a',
            '#ff9896', '#aec7e8', '#c5b0d5', '#c49c94', '#f7b6d2'
        ];


        //grafico 1
        $dbmaster = ServiceRequestModel::select('id','type_service','status','created_at','result','provider_polygraphy_id','user_id', 'user_operador_id')->when($this->type_service ?? null,function($query){
            $query->where('type_service', $this->type_service);
        })->when($this->estado ?? null,function($query){
            $query->where('status', $this->estado);
        })->when($this->desde ?? null, function ($query) {
            $query->whereDate('created_at', '>=', $this->desde);
        })
        ->when($this->concepto ?? null, function ($query) {
            $query->where('result', $this->concepto);
        })
        ->when($this->hasta ?? null, function ($query) {
            $query->whereDate('created_at', '<=', $this->hasta);
        })->get();

        // Agrupados por Año y mes
        $ReportMes = $dbmaster->groupBy(function($item) {
            return $item->created_at->format('Y-M');
        });

        //Agrupados por conceptos
        $ReportConcept = $dbmaster->groupBy(function($item) {
            return $item->result;
        });

        // Agrupados  por Estado
        $ReportStatus = $dbmaster->groupBy(function($item) {
        return $item->status;
        });

        //Agrupados por cliente
        $ReportCliente = $dbmaster->groupBy(function($item) {
            return $item->user->company->name;
        });
        //Agrupados por proveedor
        $ReportProveedor = $dbmaster->groupBy(function($item) {
            return $item->provider_polygraphy->name ?? 'Sin Proveedor';
        });

        //Agrupados por proveedor
        $ReportOperator = $dbmaster->groupBy(function($item) {
            return $item->userOperator->name ?? 'Sin Asignar';
        });

        //grafico 1 Años y mes
        $lineChartModel = $ReportMes->reduce(function ($lineChartModel, $data, $date) {
            $value = $data->count(); // Contar la cantidad de vettings en esa fecha

            return $lineChartModel->addPoint($date, $value); // Agregar la fecha y cantidad al gráfico
        }, LivewireCharts::lineChartModel()
            ->setTitle('Cantidad de Servicios por Mes')
            ->setAnimated($this->firstRun)
            ->setLegendVisibility(false)
            ->setDataLabelsEnabled($this->showDataLabels)
            ->setColors(['#fc8181']) // Color de la línea
        );

        //grafico 2 Conceptos

        $pieChartModel = $ReportConcept->reduce(function ($pieChartModel, $data, $date) {
            $value = $data->count(); // Contar la cantidad de vettings

            return $pieChartModel->addSlice($date, $value,'#fc8181'); // Agregar la fecha y cantidad al gráfico como una porción
        }, LivewireCharts::pieChartModel()
            ->setTitle('Servicios segun Concepto')
            ->setAnimated($this->firstRun)
            ->setLegendVisibility(true)
            ->setDataLabelsEnabled($this->showDataLabels)
            ->setColors($colors) // Colores de las porciones
        );


        // grafico 3 Servicios
        $columnChartModel = $dbmaster->groupBy('type_service')
        ->reduce(function ($columnChartModel, $data) use (&$colors) {
        $type = $data->first()->type_service;
        $value = $data->count();
        $color = array_shift($colors);

        return $columnChartModel->addColumn($type, $value, $color);
    }, LivewireCharts::columnChartModel()
        ->setTitle('Solicitudes por servicio')
        ->setAnimated($this->firstRun)
        // ->withOnColumnClickEventName('onColumnClick')
        ->setLegendVisibility(false)
        ->setDataLabelsEnabled($this->showDataLabels)
    );

    //grafico 4 Estados
    $columnChartModel2 = $ReportStatus->reduce(function ($columnChartModel2, $data) use (&$colors) {
        $estado = $data->first()->status; // Usar el estado como etiqueta
        $value = $data->count(); // Contar la cantidad de servicios en ese estado

        // Asignar un color de la lista
        $color = array_shift($colors);
        array_push($colors, $color); // Devolver el color al final del array para reutilizarlo si es necesario

        return $columnChartModel2->addColumn($estado, $value, $color);
    }, LivewireCharts::columnChartModel()
        ->setTitle('Cantidad de Servicios por Estado')
        ->setAnimated($this->firstRun)
        // ->withOnColumnClickEventName('onColumnClick')
        ->setLegendVisibility(false)
        ->setDataLabelsEnabled($this->showDataLabels)
    );
        //grafico 5 Por cliente
        $lineChartModel2 = $ReportCliente->reduce(function ($lineChartModel2, $data, $date) {
            $value = $data->count(); // Contar la cantidad de vettings en esa fecha

            return $lineChartModel2->addPoint($date, $value); // Agregar la fecha y cantidad al gráfico
        }, LivewireCharts::lineChartModel()
            ->setTitle('Cantidad de Servicios por Cliente')
            ->setAnimated($this->firstRun)
            ->setLegendVisibility(false)
            ->setDataLabelsEnabled($this->showDataLabels)
            ->setColors(['#fc8181']) // Color de la línea
        );

        //grafico 6 Por Proveedor
        $lineChartModel3 = $ReportProveedor->reduce(function ($lineChartModel3, $data, $date) {
            $value = $data->count(); // Contar la cantidad de vettings en esa fecha

            return $lineChartModel3->addPoint($date, $value); // Agregar la fecha y cantidad al gráfico
        }, LivewireCharts::lineChartModel()
            ->setTitle('Cantidad de Servicios por Proveedor')
            ->setAnimated($this->firstRun)
            ->setLegendVisibility(false)
            ->setDataLabelsEnabled($this->showDataLabels)
            ->setColors(['#fc8181']) // Color de la línea
        );

            //grafico 7 Operador
            $columnChartModel3 = $ReportOperator->reduce(function ($columnChartModel3, $data) use (&$colors) {
                $operator = $data->first()->userOperator->name ?? 'Sin Asignar'; // Usar el estado como etiqueta
                $value = $data->count(); // Contar la cantidad de servicios en ese estado

                // Asignar un color de la lista
                $color = array_shift($colors);
                array_push($colors, $color); // Devolver el color al final del array para reutilizarlo si es necesario

                return $columnChartModel3->addColumn($operator, $value, $color);
            }, LivewireCharts::columnChartModel()
                ->setTitle('Cantidad de Servicios por Operador')
                ->setAnimated($this->firstRun)
                // ->withOnColumnClickEventName('onColumnClick')
                ->setLegendVisibility(false)
                ->setDataLabelsEnabled($this->showDataLabels)
            );


        $this->firstRun = false;


        return view('livewire.statistics.general-statistics')->with([
            'pieChartModel'     => $pieChartModel,
            'lineChartModel'    => $lineChartModel,
            'lineChartModel2'   => $lineChartModel2,
            'lineChartModel3'   => $lineChartModel3,
            'columnChartModel'  => $columnChartModel,
            'columnChartModel2' => $columnChartModel2,
            'columnChartModel3' => $columnChartModel3,
        ]);
    }
}
