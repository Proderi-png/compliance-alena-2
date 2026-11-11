<?php

namespace App\Livewire\Support\Admin;

use App\Enums\Support\SupportPermission;
use App\Services\Support\TicketReportService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Pantalla de reportes. El permiso support.reports se exige al montar y en cada render/acción.
 * Solo se calculan los datos de la sección activa; el ordenamiento y las secciones van en listas blancas.
 */
class Reports extends Component
{
    use WithPagination;

    public const DEFAULT_SECTION = 'resumen';

    /** slug => etiqueta */
    public const SECTIONS = [
        'resumen' => 'Resumen',
        'agente' => 'Por agente',
        'categoria' => 'Por categoría',
        'empresa' => 'Por empresa',
        'control' => 'Control de atención',
    ];

    private const SUMMARY_COLUMNS = ['name', 'resolved', 'avg_first_response_min', 'avg_resolution_min', 'first_response_sla_pct', 'resolution_sla_pct', 'avg_rating'];

    /** Columnas por las que se puede ordenar cada tabla (lista blanca). */
    private const SORTABLE = [
        'agente' => ['assigned', ...self::SUMMARY_COLUMNS],
        'categoria' => ['created', ...self::SUMMARY_COLUMNS],
        'empresa' => ['name', 'created', 'resolved'],
    ];

    private const PRESETS = ['today', '7d', '30d', 'month'];

    private const CONTROL_PER_PAGE = 15;

    #[Url(as: 'seccion')]
    public string $section = self::DEFAULT_SECTION;

    public string $from = '';

    public string $to = '';

    public string $agent_id = '';

    public string $category_id = '';

    public string $company_id = '';

    public string $search = '';

    public string $sortBy = 'name';

    public string $sortDir = 'asc';

    public function mount(): void
    {
        $this->authorizeReports();
        $this->normalizeSection();
        $this->resetDates();
        $this->resetSort();
    }

    // ---------- Acciones ----------

    public function setSection(string $section): void
    {
        $this->authorizeReports();
        $this->section = $section;
        $this->normalizeSection();
        $this->resetPage();
        $this->resetSort();
    }

    public function sort(string $column): void
    {
        $this->authorizeReports();

        if (! in_array($column, self::SORTABLE[$this->section] ?? [], true)) {
            return;
        }

        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';

            return;
        }

        $this->sortBy = $column;
        $this->sortDir = $column === 'name' ? 'asc' : 'desc';
    }

    public function preset(string $key): void
    {
        $this->authorizeReports();

        if (! in_array($key, self::PRESETS, true)) {
            return;
        }

        $today = now();
        [$from, $to] = match ($key) {
            'today' => [$today->copy(), $today->copy()],
            '7d' => [$today->copy()->subDays(6), $today->copy()],
            '30d' => [$today->copy()->subDays(29), $today->copy()],
            default => [$today->copy()->startOfMonth(), $today->copy()],
        };

        $this->from = $from->format('Y-m-d');
        $this->to = $to->format('Y-m-d');
        $this->resetPage();
    }

    public function clearFilter(string $name): void
    {
        $this->authorizeReports();

        match ($name) {
            'dates' => $this->resetDates(),
            'agent_id', 'category_id', 'company_id' => $this->{$name} = '',
            default => null,
        };
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->authorizeReports();
        $this->reset('agent_id', 'category_id', 'company_id', 'search');
        $this->resetDates();
        $this->resetPage();
    }

    // ---------- Hooks: cualquier cambio de filtro vuelve a la página 1 ----------

    public function updatedSection(): void
    {
        $this->normalizeSection();
        $this->resetPage();
        $this->resetSort();
    }

    public function updatedFrom(): void
    {
        $this->resetPage();
    }

    public function updatedTo(): void
    {
        $this->resetPage();
    }

    public function updatedAgentId(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryId(): void
    {
        $this->resetPage();
    }

    public function updatedCompanyId(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    // ---------- Datos ----------

    /** Filtros ya validados: lo inválido se descarta y se usa el valor por defecto. */
    public function filters(): array
    {
        return [
            'from' => $this->validDate($this->from) ?? now()->startOfMonth()->format('Y-m-d'),
            'to' => $this->validDate($this->to) ?? now()->format('Y-m-d'),
            'agent_id' => $this->isUuid($this->agent_id) ? $this->agent_id : '',
            'category_id' => ctype_digit($this->category_id) ? $this->category_id : '',
            'company_id' => $this->isUuid($this->company_id) ? $this->company_id : '',
        ];
    }

    public function render(TicketReportService $reports): View
    {
        $this->authorizeReports();
        $this->normalizeSection();

        $user = Auth::user();
        $filters = $this->filters();
        $options = $reports->filterOptions($user);

        $data = ['indicators' => null, 'statusBreakdown' => [], 'rows' => collect(), 'control' => null];

        switch ($this->section) {
            case 'agente':
                $data['rows'] = $this->sorted($reports->byAgent($user, $filters));
                break;
            case 'categoria':
                $data['rows'] = $this->sorted($reports->byCategory($user, $filters));
                break;
            case 'empresa':
                $data['rows'] = $this->sorted($reports->byCompany($user, $filters));
                break;
            case 'control':
                $data['control'] = $reports->controlPage($user, $filters, $this->search, self::CONTROL_PER_PAGE);
                break;
            default:
                $data['indicators'] = $reports->indicators($user, $filters);
                $data['statusBreakdown'] = $reports->statusBreakdown($user, $filters);
        }

        return view('livewire.support.admin.reports', $data + [
            'sections' => self::SECTIONS,
            'options' => $options,
            'chips' => $this->chips($filters, $options),
            'exportUrl' => route('support.admin.reports.export', array_filter($filters, fn ($v) => $v !== '')),
        ]);
    }

    // ---------- Internos ----------

    private function sorted(Collection $rows): Collection
    {
        $column = $this->sortBy;
        if (! in_array($column, self::SORTABLE[$this->section] ?? [], true)) {
            return $rows->values();
        }

        $withValue = $rows->filter(fn ($r) => $r[$column] !== null);
        $nulls = $rows->filter(fn ($r) => $r[$column] === null);

        return $withValue->sortBy($column, SORT_NATURAL | SORT_FLAG_CASE, $this->sortDir === 'desc')
            ->concat($nulls)->values();
    }

    /**
     * Filtros activos como chips (etiqueta + qué quitar).
     *
     * @return array<int, array{key: string, label: string}>
     */
    private function chips(array $filters, array $options): array
    {
        $chips = [];

        $default = [now()->startOfMonth()->format('Y-m-d'), now()->format('Y-m-d')];
        if ([$filters['from'], $filters['to']] !== $default) {
            $chips[] = ['key' => 'dates', 'label' => Carbon::parse($filters['from'])->format('d/m/Y').' – '.Carbon::parse($filters['to'])->format('d/m/Y')];
        }
        if ($filters['agent_id'] !== '') {
            $chips[] = ['key' => 'agent_id', 'label' => 'Agente: '.($options['agents'][$filters['agent_id']] ?? '—')];
        }
        if ($filters['category_id'] !== '') {
            $chips[] = ['key' => 'category_id', 'label' => 'Categoría: '.($options['categories'][(int) $filters['category_id']] ?? '—')];
        }
        if ($filters['company_id'] !== '') {
            $chips[] = ['key' => 'company_id', 'label' => 'Empresa: '.($options['companies'][$filters['company_id']] ?? '—')];
        }

        return $chips;
    }

    private function normalizeSection(): void
    {
        if (! array_key_exists($this->section, self::SECTIONS)) {
            $this->section = self::DEFAULT_SECTION;
        }
    }

    private function resetSort(): void
    {
        [$this->sortBy, $this->sortDir] = $this->section === 'empresa' ? ['created', 'desc'] : ['name', 'asc'];
    }

    private function resetDates(): void
    {
        $this->from = now()->startOfMonth()->format('Y-m-d');
        $this->to = now()->format('Y-m-d');
    }

    private function validDate(string $value): ?string
    {
        try {
            $date = Carbon::createFromFormat('!Y-m-d', $value);
        } catch (\Throwable) {
            return null;
        }

        return $date && $date->format('Y-m-d') === $value ? $value : null;
    }

    private function isUuid(string $value): bool
    {
        return preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $value) === 1;
    }

    private function authorizeReports(): void
    {
        abort_unless(Auth::user()?->can(SupportPermission::REPORTS), 403);
    }
}
