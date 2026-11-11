<?php

namespace App\Livewire\Support\Admin;

use App\Livewire\Support\Admin\Concerns\GuardsSettings;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Pantalla de configuración de soporte: navegación por secciones y render SOLO de la activa.
 * La sección vive en la URL (?seccion=) y se valida contra una lista blanca.
 */
class SettingsHub extends Component
{
    use GuardsSettings;

    public const DEFAULT_SECTION = 'times';

    /** Secciones: etiqueta, descripción corta e icono (path heroicons outline 24). */
    public const SECTIONS = [
        'times' => [
            'label' => 'Tiempos de atención',
            'description' => 'Reaperturas, recordatorios y escalamiento',
            'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        'sla' => [
            'label' => 'SLA y horario',
            'description' => 'Plazos por prioridad y horas hábiles',
            'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
        ],
        'attachments' => [
            'label' => 'Adjuntos',
            'description' => 'Tamaño y cantidad de archivos',
            'icon' => 'M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13',
        ],
        'categories' => [
            'label' => 'Categorías',
            'description' => 'Tipos de solicitud y campos extra',
            'icon' => 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z M6 6h.008v.008H6V6z',
        ],
        'responses' => [
            'label' => 'Respuestas rápidas',
            'description' => 'Plantillas de texto para el equipo',
            'icon' => 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 1.6.51 3.09 1.39 4.35L3.75 20.25l4.05-.78A9.4 9.4 0 0012 20.25z',
        ],
    ];

    #[Url(as: 'seccion')]
    public string $section = self::DEFAULT_SECTION;

    public function mount(): void
    {
        $this->guardSettings();
        $this->section = $this->normalize($this->section);
    }

    public function select(string $section): void
    {
        $this->guardSettings();
        $this->section = $this->normalize($section);
    }

    public function render(): View
    {
        $this->guardSettings();
        $this->section = $this->normalize($this->section);

        return view('livewire.support.admin.settings-hub', [
            'sections' => self::SECTIONS,
            'active' => $this->section,
        ]);
    }

    private function normalize(string $section): string
    {
        return array_key_exists($section, self::SECTIONS) ? $section : self::DEFAULT_SECTION;
    }
}
