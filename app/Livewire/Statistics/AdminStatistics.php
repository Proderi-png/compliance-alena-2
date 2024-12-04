<?php

namespace App\Livewire\Statistics;

use App\Models\ServiceRequestModel;
use Livewire\Component;
use Asantibanez\LivewireCharts\Facades\LivewireCharts;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;


use Asantibanez\LivewireCharts\Models\columnChartModel;
use Asantibanez\LivewireCharts\Models\lineChartModel;
use Asantibanez\LivewireCharts\Models\pieChartModel;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;



class AdminStatistics extends Component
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


    public function render()
{
    $colors = [
        '#f6ad55', '#fc8181', '#90cdf4', '#66c2a5', '#ff7f0e',
        '#d62728', '#9467bd', '#8c564b', '#2ca02c', '#1f77b4',
        '#e377c2', '#17becf', '#bcbd22', '#ffbb78', '#98df8a',
        '#ff9896', '#aec7e8', '#c5b0d5', '#c49c94', '#f7b6d2'
    ];

    $admin = ServiceRequestModel::when($this->filtrado ?? null, function ($query) {
        $query->where('status', $this->filtrado);
    })
    ->when($this->Concepto ?? null, function ($query) {
        $query->where('result', $this->Concepto);
    })
    ->when($this->desde ?? null, function ($query) {
        $desde = Carbon::parse($this->desde);  // Convierte la fecha en un objeto Carbon
        $query->whereMonth('created_at', '=', $desde->month)  // Filtra por mes
              ->whereYear('created_at', '=', $desde->year);  // Filtra por año
    })
    ->where('user_id', Auth::id())  // Filtra por el ID del usuario logueado
    ->get();

    // Agrupar los registros de Vetting por año y Mes
    $Mes = $admin->groupBy(function($item) {
        return Carbon::parse($item->created_at)->format('Y-M');
    });


    // Agrupar los registros de Vetting por Concepto
    $Concept = $admin->groupBy(function($item) {
        return $item->result;
    });

    // Agrupar los registros de Vetting por Cliente
    $Cliente = $admin->groupBy(function($item) {
        return $item->user->name;
    });

    // Agrupar los registros de Vetting por Estado
    $Status = $admin->groupBy(function($item) {
        return $item->status;
    });

    $Proveedor = $admin->groupBy(function($item) {
        return $item->provider->name ?? 'Sin Proveedor';
    });

    // Generar gráfico 1
    $columnChartModel = $Mes->reduce(function ($columnChartModel, $data, $date) {
        $value = $data->count(); // Contar la cantidad de vettings en esa fecha

        return $columnChartModel->addColumn($date, $value, '#f6ad55'); // Agregar la fecha y cantidad al gráfico
    }, LivewireCharts::columnChartModel()
        ->setTitle('Cantidad de servicios por Mes')
        ->setAnimated($this->firstRun)
        ->withOnColumnClickEventName('onColumnClick')
        ->setLegendVisibility(false)
        ->setDataLabelsEnabled($this->showDataLabels)
    );

      // Generar gráfico 2
    $lineChartModel = $Mes->reduce(function ($lineChartModel, $data, $date) {
        $value = $data->count(); // Contar la cantidad de vettings en esa fecha

        return $lineChartModel->addPoint($date, $value); // Agregar la fecha y cantidad al gráfico
    }, LivewireCharts::lineChartModel()
        ->setTitle('Cantidad de servicios por Mes')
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
        ->setTitle('Numero de servicios segun Concepto')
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
        ->setTitle('Cantidad de servicios por Usuario')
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
        ->setTitle('Cantidad de servicios por Estado')
        ->setAnimated($this->firstRun)
        ->withOnColumnClickEventName('onColumnClick')
        ->setLegendVisibility(false)
        ->setDataLabelsEnabled($this->showDataLabels)
    );

    // grafico 6 Servicios
    $columnChartModel4 = $admin->groupBy('type_service')
    ->reduce(function ($columnChartModel4, $data) use (&$colors) {
    $type = $data->first()->type_service;
    $value = $data->count();
    $color = array_shift($colors);

    return $columnChartModel4->addColumn($type, $value, $color);
}, LivewireCharts::columnChartModel()
    ->setTitle('Solicitudes por servicio')
    ->setAnimated($this->firstRun)
    ->withOnColumnClickEventName('onColumnClick')
    ->setLegendVisibility(false)
    ->setDataLabelsEnabled($this->showDataLabels)
);
    // grafico 7 proveedor
    $lineChartModel2 = $Proveedor->reduce(function ($lineChartModel2, $data, $date) {
        $value = $data->count(); // Contar la cantidad de vettings en esa fecha

        return $lineChartModel2->addPoint($date, $value); // Agregar la fecha y cantidad al gráfico
    }, LivewireCharts::lineChartModel()
        ->setTitle('Cantidad de Servicios por Proveedor')
        ->setAnimated($this->firstRun)
        ->setLegendVisibility(false)
        ->setDataLabelsEnabled($this->showDataLabels)
        ->setColors(['#fc8181']) // Color de la línea
    );


    $this->firstRun = false;

    return view('livewire.statistics.admin-statistics')->with([
        'columnChartModel' => $columnChartModel,
        'columnChartModel2' => $columnChartModel2,
        'columnChartModel3' => $columnChartModel3,
        'columnChartModel4' => $columnChartModel4,
       'lineChartModel' => $lineChartModel,
       'lineChartModel2' => $lineChartModel2,
       'pieChartModel' =>$pieChartModel,
    ]);
}

}
