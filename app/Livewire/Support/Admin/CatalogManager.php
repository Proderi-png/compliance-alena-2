<?php

namespace App\Livewire\Support\Admin;

use App\Livewire\Support\Admin\Concerns\GuardsSettings;
use Illuminate\Contracts\View\View;
use Livewire\Component;

/** Contenedor con pestañas: categorías y respuestas rápidas. Requiere support.settings. */
class CatalogManager extends Component
{
    use GuardsSettings;

    public string $tab = 'categories';

    public function mount(): void
    {
        $this->guardSettings();
    }

    public function setTab(string $tab): void
    {
        $this->guardSettings();
        $this->tab = $tab === 'responses' ? 'responses' : 'categories';
    }

    public function render(): View
    {
        $this->guardSettings();

        return view('livewire.support.admin.catalog-manager');
    }
}
