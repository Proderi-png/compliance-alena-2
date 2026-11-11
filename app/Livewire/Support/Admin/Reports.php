<?php

namespace App\Livewire\Support\Admin;

use App\Enums\Support\SupportPermission;
use App\Services\Support\TicketReportService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/** Pantalla de reportes. El permiso support.reports se exige al montar y en cada render/acción. */
class Reports extends Component
{
    public string $from = '';

    public string $to = '';

    public string $agent_id = '';

    public string $category_id = '';

    public string $company_id = '';

    public function mount(): void
    {
        $this->authorizeReports();
        $this->from = now()->startOfMonth()->format('Y-m-d');
        $this->to = now()->format('Y-m-d');
    }

    public function clearFilters(): void
    {
        $this->authorizeReports();
        $this->reset('agent_id', 'category_id', 'company_id');
        $this->from = now()->startOfMonth()->format('Y-m-d');
        $this->to = now()->format('Y-m-d');
    }

    /** @return array<string, string> */
    public function filters(): array
    {
        return [
            'from' => $this->from, 'to' => $this->to, 'agent_id' => $this->agent_id,
            'category_id' => $this->category_id, 'company_id' => $this->company_id,
        ];
    }

    public function render(TicketReportService $reports): View
    {
        $this->authorizeReports();
        $user = Auth::user();
        $filters = $this->filters();

        return view('livewire.support.admin.reports', [
            'options' => $reports->filterOptions($user),
            'indicators' => $reports->indicators($user, $filters),
            'byAgent' => $reports->byAgent($user, $filters),
            'byCategory' => $reports->byCategory($user, $filters),
            'byCompany' => $reports->byCompany($user, $filters),
            'control' => $reports->controlTable($user, $filters, 100),
            'exportUrl' => route('support.admin.reports.export', array_filter($filters, fn ($v) => $v !== '')),
        ]);
    }

    private function authorizeReports(): void
    {
        abort_unless(Auth::user()?->can(SupportPermission::REPORTS), 403);
    }
}
