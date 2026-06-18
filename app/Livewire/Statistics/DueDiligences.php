<?php

namespace App\Livewire\Statistics;

use App\Models\ServiceRequestModel;
use App\Models\User;
use Livewire\Component;
use Asantibanez\LivewireCharts\Facades\LivewireCharts;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DueDiligences extends Component
{
    public $firstRun       = true;
    public $Concepto       = null;
    public $desde          = null;
    public $hasta          = null;
    public $estado         = null;
    public $showDataLabels = true;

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
        $DueDiligences = ServiceRequestModel::where('type_service', 'Debida Diligencia')
            ->when($this->estado ?? null, fn($q) => $q->where('status', $this->estado))
            ->when($this->Concepto ?? null, fn($q) => $q->where('result', $this->Concepto))
            ->when($this->desde ?? null, fn($q) => $q->whereDate('created_at', '>=', $this->desde))
            ->when($this->hasta ?? null, fn($q) => $q->whereDate('created_at', '<=', $this->hasta))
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
        $total    = $DueDiligences->count();
        $activas  = $DueDiligences->whereIn('status', ['Pendiente', 'En proceso', 'Intensificada'])->count();
        $realizadas = $DueDiligences->where('status', 'Realizado');

        $pctFavorable = $realizadas->count() > 0
            ? round($realizadas->where('result', 'Favorable')->count() / $realizadas->count() * 100, 1)
            : 0;

        $pctPep = $realizadas->count() > 0
            ? round($realizadas->where('is_pep', 'Sí')->count() / $realizadas->count() * 100, 1)
            : 0;

        $promedioDias = round(
            $realizadas->filter(fn($r) => $r->date_end_service)
                ->avg(fn($r) => Carbon::parse($r->created_at)->diffInDays(Carbon::parse($r->date_end_service))) ?? 0,
            1
        );

        // --- Config labels encima en negro ---
        $labelsTop = [
            'dataLabels' => [
                'enabled' => true,
                'offsetY' => -20,
                'style'   => ['colors' => ['#111827'], 'fontSize' => '12px', 'fontWeight' => '600'],
            ],
            'plotOptions' => ['bar' => ['dataLabels' => ['position' => 'top']]],
        ];

        $labelsTopHorizontal = [
            'dataLabels' => [
                'enabled' => true,
                'offsetX' => 20,
                'style'   => ['colors' => ['#111827'], 'fontSize' => '12px', 'fontWeight' => '600'],
            ],
            'plotOptions' => ['bar' => ['horizontal' => true, 'dataLabels' => ['position' => 'top']]],
        ];

        // --- Gráfico 1: Tendencia mensual ---
        $porMes = $DueDiligences->groupBy(fn($i) => $i->created_at->format('Y-M'));
        $columnChartModel = $porMes->reduce(
            fn($chart, $data, $date) => $chart->addColumn($date, $data->count(), '#f6ad55'),
            LivewireCharts::columnChartModel()
                ->setTitle('Tendencia Mensual de Solicitudes')
                ->setAnimated($this->firstRun)
                ->setLegendVisibility(false)
                ->setDataLabelsEnabled($this->showDataLabels)
                ->setJsonConfig($labelsTop)
        );

        // --- Gráfico 2: Distribución por Concepto (pie) ---
        $conceptColors = [
            'Favorable'                  => '#4ade80',
            'Desfavorable'               => '#f87171',
            'Favorable con observación'  => '#facc15',
            'Sin Definir'                => '#94a3b8',
        ];
        $porConcepto = $DueDiligences->groupBy(fn($i) => $i->result ?? 'Sin Definir');
        $pieChartModel = $porConcepto->reduce(
            fn($chart, $data, $label) => $chart->addSlice($label, $data->count(), $conceptColors[$label] ?? '#94a3b8'),
            LivewireCharts::pieChartModel()
                ->setTitle('Distribución por Concepto')
                ->setAnimated($this->firstRun)
                ->setLegendVisibility(true)
                ->setDataLabelsEnabled($this->showDataLabels)
        );

        // --- Gráfico 3: Rendimiento por Operador (barras horizontales) ---
        $porOperador = $realizadas
            ->groupBy(function ($i) {
                $op = $i->userOperator;
                return $op ? trim($op->name . ' ' . $op->lastname) : 'Sin asignar';
            })
            ->sortByDesc(fn($items) => $items->count());

        $operadorChartModel = $porOperador->reduce(
            fn($chart, $data, $nombre) => $chart->addColumn($nombre, $data->count(), '#60a5fa'),
            LivewireCharts::columnChartModel()
                ->setTitle('Solicitudes Realizadas por Operador')
                ->setAnimated($this->firstRun)
                ->setLegendVisibility(false)
                ->setDataLabelsEnabled($this->showDataLabels)
                ->setJsonConfig($labelsTopHorizontal)
        );

        // --- Gráfico 4: Tipo de Persona (pie) ---
        $personaColors = ['Natural' => '#818cf8', 'Jurídica' => '#fb923c', 'Sin definir' => '#94a3b8'];
        $porPersona = $DueDiligences->groupBy(fn($i) => $i->person_type ?? 'Sin definir');
        $personaPieModel = $porPersona->reduce(
            fn($chart, $data, $label) => $chart->addSlice($label, $data->count(), $personaColors[$label] ?? '#94a3b8'),
            LivewireCharts::pieChartModel()
                ->setTitle('Distribución por Tipo de Persona')
                ->setAnimated($this->firstRun)
                ->setLegendVisibility(true)
                ->setDataLabelsEnabled($this->showDataLabels)
        );

        // --- Tabla resumen por Cliente ---
        $tablaClientes = $DueDiligences
            ->groupBy(fn($i) => $i->user->company->name)
            ->map(function ($items, $cliente) {
                $realizadosCliente = $items->where('status', 'Realizado');
                $favorables        = $realizadosCliente->where('result', 'Favorable')->count();
                $desfavorables     = $realizadosCliente->where('result', 'Desfavorable')->count();
                $conObservacion    = $realizadosCliente->where('result', 'Favorable con observación')->count();
                $pep               = $realizadosCliente->where('is_pep', 'Sí')->count();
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
                    'favorables'    => $favorables,
                    'con_obs'       => $conObservacion,
                    'desfavorables' => $desfavorables,
                    'pct_favorable' => $pctFav,
                    'pep'           => $pep,
                    'dias_promedio' => $diasProm,
                ];
            })
            ->sortByDesc('total')
            ->values();

        $this->firstRun = false;

        return view('livewire.statistics.duediligences-statistics')->with([
            'total'              => $total,
            'activas'            => $activas,
            'pctFavorable'       => $pctFavorable,
            'pctPep'             => $pctPep,
            'promedioDias'       => $promedioDias,
            'columnChartModel'   => $columnChartModel,
            'pieChartModel'      => $pieChartModel,
            'operadorChartModel' => $operadorChartModel,
            'personaPieModel'    => $personaPieModel,
            'tablaClientes'      => $tablaClientes,
        ]);
    }
}
