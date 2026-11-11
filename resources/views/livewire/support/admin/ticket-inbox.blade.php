<div class="space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h3 class="text-lg font-medium text-gray-800">
            @switch($mode)
                @case('unassigned') {{ __('Tickets sin asignar') }} @break
                @case('mine') {{ __('Mis tickets') }} @break
                @default {{ __('Todos los tickets') }}
            @endswitch
        </h3>

        @if ($quickLabel)
            <span class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-sm text-indigo-700">
                {{ __('Filtro') }}: {{ $quickLabel }}
                <button type="button" wire:click="clearQuick" class="text-indigo-500 hover:text-indigo-800"
                        aria-label="{{ __('Quitar filtro') }}">&times;</button>
            </span>
        @endif
    </div>

    {{ $this->table }}
</div>
