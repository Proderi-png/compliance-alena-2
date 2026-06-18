<?php

namespace App\Livewire\Statistics;

use App\Models\ServiceRequestModel;
use App\Models\User;
use Livewire\Component;
use Asantibanez\LivewireCharts\Facades\LivewireCharts;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class GeneralStatistics extends Component
{
    public $desde            = null;
    public $hasta            = null;
    public $estado           = null;
    public $concepto         = null;
    public $firstRun         = true;
    public $type_service     = null;
    public $showDataLabels   = true;

    public $optionsResult        = [];
    public $optionsTypeService   = [];
    public $optionsStatusService = [];

    public function mount()
    {
        $this->optionsResult        = ServiceRequestModel::RESULT;
        $this->optionsStatusService = ServiceRequestModel::STATUS;
        $this->optionsTypeService   = ServiceRequestModel::TYPE_SERVICE;
    }

    public function placeholder()
    {
        return <<<HTML
            <div class="space-y-4 animate-pulse p-4">
                <div class="grid grid-cols-5 gap-4">
                    <div class="h-24 bg-base-200 rounded-lg"></div>
                    <div class="h-24 bg-base-200 rounded-lg"></div>
                    <div class="h-24 bg-base-200 rounded-lg"></div>
                    <div class="h-24 bg-base-200 rounded-lg"></div>
                    <div class="h-24 bg-base-200 rounded-lg"></div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="h-80 bg-base-200 rounded-lg"></div>
                    <div class="h-80 bg-base-200 rounded-lg"></div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="h-80 bg-base-200 rounded-lg"></div>
                    <div class="h-80 bg-base-200 rounded-lg"></div>
                </div>
                <div class="h-64 bg-base-200 rounded-lg"></div>
            </div>
            HTML;
    }

    public function render()
    {
        $records = ServiceRequestModel::select(
                'id', 'type_service', 'status', 'created_at', 'result',
                'user_id', 'user_operador_id', 'date_end_service', 'is_pep'
            )
            ->when($this->type_service ?? null, fn($q) => $q->where('type_service', $this->type_service))
            ->when($this->estado ?? null,        fn($q) => $q->where('status', $this->estado))
            ->when($this->concepto ?? null,      fn($q) => $q->where('result', $this->concepto))
            ->when($this->desde ?? null, fn($q) => $q->whereDate('created_at', '>=', $this->desde))
            ->when($this->hasta ?? null,  fn($q) => $q->whereDate('created_at', '<=', $this->hasta))
            ->where(function ($query) {
                $user = Auth::user();

                if ($user->hasRole('Root')) {
                    // Ve todo
                } elseif ($user->hasRole('Operador')) {
                    $assignedCompanyIds = $user->companies->pluck('id');
                    if ($assignedCompanyIds->isNotEmpty()) {
                        $usersIn = User::whereIn('company_id', $assignedCompanyIds)->pluck('id');
                        $query->whereIn('user_id', $usersIn);
                    }
                } elseif ($user->hasRole('Admin')) {
                    $usersIn = User::whereHas('company', fn($q) => $q->where('companies.id', $user->company_id))->pluck('id');
                    $query->whereIn('user_id', $usersIn);
                } elseif ($user->hasRole('Oficial de Cumplimiento')) {
                    $assignedCompanyIds = $user->companies->pluck('id');
                    if ($assignedCompanyIds->isNotEmpty()) {
                        $usersIn = User::whereIn('company_id', $assignedCompanyIds)->pluck('id');
                        $query->whereIn('user_id', $usersIn);
                    }
                    // Sin compañías asignadas → ve todo
                } else {
                    $assignedCompanyIds = $user->companies->pluck('id');
                    if ($assignedCompanyIds->isNotEmpty()) {
                        $usersIn = User::whereIn('company_id', $assignedCompanyIds)->pluck('id');
                        $query->whereIn('user_id', $usersIn);
                    } elseif ($user->company_id) {
                        $usersIn = User::where('company_id', $user->company_id)->pluck('id');
                        $query->whereIn('user_id', $usersIn);
                    }
                }
            })
            ->with(['user.company', 'userOperator'])
            ->get();

        // --- KPIs ---
        $total      = $records->count();
        $realizadas = $records->where('status', 'Realizado');
        $activas    = $records->whereIn('status', ['Pendiente', 'En proceso', 'Intensificada'])->count();

        $pctCompletitud = $total > 0
            ? round($realizadas->count() / $total * 100, 1)
            : 0;

        $canceladasRechazadas = $records->whereIn('status', ['Cancelada', 'Cancelada por el cliente', 'Rechazada'])->count();
        $pctCancelacion = $total > 0
            ? round($canceladasRechazadas / $total * 100, 1)
            : 0;

        $promedioDias = round(
            $realizadas->filter(fn($r) => $r->date_end_service)
                ->avg(fn($r) => Carbon::parse($r->created_at)->diffInDays(Carbon::parse($r->date_end_service))) ?? 0,
            1
        );

        // --- Configs de labels ---
        $labelsTop = [
            'dataLabels' => [
                'enabled' => true,
                'offsetY' => -20,
                'style'   => ['colors' => ['#111827'], 'fontSize' => '12px', 'fontWeight' => '600'],
            ],
            'plotOptions' => ['bar' => ['dataLabels' => ['position' => 'top']]],
        ];

        $labelsHorizontal = [
            'dataLabels' => [
                'enabled' => true,
                'offsetX' => 20,
                'style'   => ['colors' => ['#111827'], 'fontSize' => '12px', 'fontWeight' => '600'],
            ],
            'plotOptions' => ['bar' => ['horizontal' => true, 'dataLabels' => ['position' => 'top']]],
        ];

        // --- Gráfico 1: Tendencia mensual (barras) ---
        $porMes = $records->groupBy(fn($i) => $i->created_at->format('Y-M'));
        $columnChartModel = $porMes->reduce(
            fn($chart, $data, $date) => $chart->addColumn($date, $data->count(), '#60a5fa'),
            LivewireCharts::columnChartModel()
                ->setTitle('Tendencia Mensual de Solicitudes')
                ->setAnimated($this->firstRun)
                ->setLegendVisibility(false)
                ->setDataLabelsEnabled($this->showDataLabels)
                ->setJsonConfig($labelsTop)
        );

        // --- Gráfico 2: Distribución por Estado (pie) ---
        $statusColors = [
            'Realizado'             => '#4ade80',
            'Pendiente'             => '#facc15',
            'En proceso'            => '#60a5fa',
            'Intensificada'         => '#fb923c',
            'Cancelada'             => '#f87171',
            'Cancelada por el cliente' => '#e879f9',
            'Rechazada'             => '#ef4444',
        ];
        $porEstado = $records->groupBy(fn($i) => $i->status);
        $pieEstadoModel = $porEstado->reduce(
            fn($chart, $data, $label) => $chart->addSlice($label, $data->count(), $statusColors[$label] ?? '#94a3b8'),
            LivewireCharts::pieChartModel()
                ->setTitle('Distribución por Estado')
                ->setAnimated($this->firstRun)
                ->setLegendVisibility(true)
                ->setDataLabelsEnabled($this->showDataLabels)
        );

        // --- Gráfico 3: Top clientes por volumen (barras horizontales) ---
        $porCliente = $records
            ->groupBy(fn($i) => $i->user->company->name ?? 'Sin cliente')
            ->sortByDesc(fn($items) => $items->count())
            ->take(15);

        $clienteChartModel = $porCliente->reduce(
            fn($chart, $data, $nombre) => $chart->addColumn($nombre, $data->count(), '#f6ad55'),
            LivewireCharts::columnChartModel()
                ->setTitle('Top Clientes por Volumen')
                ->setAnimated($this->firstRun)
                ->setLegendVisibility(false)
                ->setDataLabelsEnabled($this->showDataLabels)
                ->setJsonConfig($labelsHorizontal)
        );

        // --- Gráfico 4: Rendimiento por Operador (barras horizontales) ---
        $colors = [
            '#60a5fa','#4ade80','#fb923c','#f87171','#a78bfa',
            '#34d399','#fbbf24','#e879f9','#38bdf8','#f472b6',
        ];
        $porOperador = $records
            ->groupBy(function ($i) {
                $op = $i->userOperator;
                return $op ? trim($op->name . ' ' . $op->lastname) : 'Sin Asignar';
            })
            ->sortByDesc(fn($items) => $items->count());

        $operadorChartModel = $porOperador->reduce(
            function ($chart, $data, $nombre) use (&$colors) {
                $color = array_shift($colors);
                array_push($colors, $color);
                return $chart->addColumn($nombre, $data->count(), $color);
            },
            LivewireCharts::columnChartModel()
                ->setTitle('Solicitudes por Operador')
                ->setAnimated($this->firstRun)
                ->setLegendVisibility(false)
                ->setDataLabelsEnabled($this->showDataLabels)
                ->setJsonConfig($labelsTop)
        );

        // --- Tabla resumen por cliente ---
        $tablaClientes = $records
            ->groupBy(fn($i) => $i->user->company->name ?? 'Sin cliente')
            ->map(function ($items, $cliente) {
                $realizadosCliente = $items->where('status', 'Realizado');
                $cancelados        = $items->whereIn('status', ['Cancelada', 'Cancelada por el cliente', 'Rechazada'])->count();
                $favorables        = $realizadosCliente->where('result', 'Favorable')->count();
                $desfavorables     = $realizadosCliente->where('result', 'Desfavorable')->count();
                $pctFav            = $realizadosCliente->count() > 0
                    ? round($favorables / $realizadosCliente->count() * 100, 1)
                    : 0;
                $diasProm          = round(
                    $realizadosCliente->filter(fn($r) => $r->date_end_service)
                        ->avg(fn($r) => Carbon::parse($r->created_at)->diffInDays(Carbon::parse($r->date_end_service))) ?? 0,
                    1
                );

                return [
                    'cliente'       => $cliente,
                    'total'         => $items->count(),
                    'realizados'    => $realizadosCliente->count(),
                    'cancelados'    => $cancelados,
                    'favorables'    => $favorables,
                    'desfavorables' => $desfavorables,
                    'pct_favorable' => $pctFav,
                    'dias_promedio' => $diasProm,
                ];
            })
            ->sortByDesc('total')
            ->values();

        $this->firstRun = false;

        return view('livewire.statistics.general-statistics')->with([
            'total'              => $total,
            'activas'            => $activas,
            'pctCompletitud'     => $pctCompletitud,
            'pctCancelacion'     => $pctCancelacion,
            'promedioDias'       => $promedioDias,
            'columnChartModel'   => $columnChartModel,
            'pieEstadoModel'     => $pieEstadoModel,
            'clienteChartModel'  => $clienteChartModel,
            'operadorChartModel' => $operadorChartModel,
            'tablaClientes'      => $tablaClientes,
        ]);
    }
}
