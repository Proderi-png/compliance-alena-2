<?php

namespace App\Livewire\Statistics;

use App\Models\ServiceRequestModel;
use Livewire\Component;
use Asantibanez\LivewireCharts\Facades\LivewireCharts;
use Asantibanez\LivewireCharts\Models\columnChartModel;
use Asantibanez\LivewireCharts\Models\lineChartModel;
use Asantibanez\LivewireCharts\Models\pieChartModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;



class StudyStatistics extends Component
{
    public $firstRun = true;
    public $filtrado = null;
    public $Concepto = null;
    public $desde = null;
    public $hasta = null;
    public $estado = null;

    public $showDataLabels = true;

    protected $listeners = [
        'onPointClick' => 'handleOnPointClick',
        'onSliceClick' => 'handleOnSliceClick',
        'onColumnClick' => 'handleOnColumnClick',
        'onBlockClick' => 'handleOnBlockClick',
    ];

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


    public function handleOnColumnClick($column)
    {
        $this->estado = null;
        $this->filtrado = $column['title'];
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


    // ================================
    // render() — LEGACY tipos de servicio: Estudio de confiabilidad
    // ================================
    public function render()
{
    // Obtener solo los registros del servicio "Vetting"
    $Vetting = ServiceRequestModel::when($this->filtrado ?? null, function ($query) {
        $query->where('status', $this->filtrado);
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
    ->where('type_service', 'Estudio de confiabilidad')
    ->get();

    // Agrupar los registros de Vetting por año y Mes
    $Mes = $Vetting->groupBy(function($item) {
        return $item->created_at->format('Y-M');
    });

    // Agrupar los registros de Vetting por Mes y Dia
    $Grouped = $Vetting->groupBy(function($item) {
        return $item->created_at->format('M-d');
    });

    // Agrupar los registros de Vetting por Concepto
    $Concept = $Vetting->groupBy(function($item) {
        return $item->result;
    });

    // Agrupar los registros de Vetting por Cliente
    $Cliente = $Vetting->groupBy(function($item) {
        return $item->user->company->name;
    });

    // Agrupar los registros de Vetting por Estado
    $Status = $Vetting->groupBy(function($item) {
        return $item->status;
    });

    // Generar gráfico 1
    $columnChartModel = $Mes->reduce(function ($columnChartModel, $data, $date) {
        $value = $data->count(); // Contar la cantidad de vettings en esa fecha

        return $columnChartModel->addColumn($date, $value, '#f6ad55'); // Agregar la fecha y cantidad al gráfico
    }, LivewireCharts::columnChartModel()
        ->setTitle('Cantidad de Estudio de confiabilidad por Mes')
        ->setAnimated($this->firstRun)
        ->withOnColumnClickEventName('onColumnClick')
        ->setLegendVisibility(false)
        ->setDataLabelsEnabled($this->showDataLabels)
    );

      // Generar gráfico 2
    $lineChartModel = $Grouped->reduce(function ($lineChartModel, $data, $date) {
        $value = $data->count(); // Contar la cantidad de vettings en esa fecha

        return $lineChartModel->addPoint($date, $value); // Agregar la fecha y cantidad al gráfico
    }, LivewireCharts::lineChartModel()
        ->setTitle('Cantidad de Estudio de confiabilidad por Día')
        ->setAnimated($this->firstRun)
        ->setLegendVisibility(false)
        ->setDataLabelsEnabled($this->showDataLabels)
        ->setColors(['#fc8181']) // Color de la línea
    );
        // Generar gráfico 3
    $pieChartModel = $Concept->reduce(function ($pieChartModel, $data, $date) {
        $value = $data->count(); // Contar la cantidad de vettings

        return $pieChartModel->addSlice($date, $value,'#fc8181'); // Agregar la fecha y cantidad al gráfico como una porción
    }, LivewireCharts::pieChartModel()
        ->setTitle('Numero de Estudio de confiabilidad segun Concepto')
        ->setAnimated($this->firstRun)
        ->setLegendVisibility(true)
        ->setDataLabelsEnabled($this->showDataLabels)
        ->setColors(['#fc8181', '#ffed4a', '#6b7280']) // Colores de las porciones
    );

    // Generar gráfico 4
    $columnChartModel2 = $Cliente->reduce(function ($columnChartModel2, $data, $date) {
        $value = $data->count(); // Contar la cantidad de vettings en esa fecha

        return $columnChartModel2->addColumn($date, $value, '#f6ad55'); // Agregar la fecha y cantidad al gráfico
    }, LivewireCharts::columnChartModel()
        ->setTitle('Cantidad de Estudio de confiabilidad por Cliente')
        ->setAnimated($this->firstRun)
        ->withOnColumnClickEventName('onColumnClick')
        ->setLegendVisibility(false)
        ->setDataLabelsEnabled($this->showDataLabels)
    );

     // Generar gráfico 5
     $columnChartModel3 = $Status->reduce(function ($columnChartModel3, $data, $date) {
        $value = $data->count(); // Contar la cantidad de vettings en esa fecha

        return $columnChartModel3->addColumn($date, $value, '#fc8181'); // Agregar la fecha y cantidad al gráfico
    }, LivewireCharts::columnChartModel()
        ->setTitle('Cantidad de Estudio de confiabilidad por Estado')
        ->setAnimated($this->firstRun)
        ->withOnColumnClickEventName('onColumnClick')
        ->setLegendVisibility(false)
        ->setDataLabelsEnabled($this->showDataLabels)
    );


    $this->firstRun = false;

    return view('livewire.statistics.study-statistics')->with([
        'columnChartModel' => $columnChartModel,
        'columnChartModel2' => $columnChartModel2,
        'columnChartModel3' => $columnChartModel3,
       'lineChartModel' => $lineChartModel,
       'pieChartModel' =>$pieChartModel,
    ]);
    // ================================
    // FIN render() — LEGACY
    // ================================
}

}
