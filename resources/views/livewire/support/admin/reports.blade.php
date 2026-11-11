@php
    $min = fn ($v) => $v === null ? '—' : (floor($v / 60) > 0 ? floor($v / 60).' h '.($v % 60).' min' : $v.' min');
    $pct = fn ($v) => $v === null ? '—' : $v.' %';
    $yn = fn ($v) => $v === null ? '—' : ($v ? 'Sí' : 'No');
@endphp
<div class="space-y-6">
    {{-- Filtros --}}
    <div class="grid gap-3 rounded-lg bg-white p-4 shadow sm:grid-cols-2 lg:grid-cols-5">
        <label class="text-sm">{{ __('Desde') }}
            <input type="date" wire:model.live="from" class="mt-1 w-full rounded-md border-gray-300 text-sm">
        </label>
        <label class="text-sm">{{ __('Hasta') }}
            <input type="date" wire:model.live="to" class="mt-1 w-full rounded-md border-gray-300 text-sm">
        </label>
        <label class="text-sm">{{ __('Agente') }}
            <select wire:model.live="agent_id" class="mt-1 w-full rounded-md border-gray-300 text-sm">
                <option value="">{{ __('Todos') }}</option>
                @foreach ($options['agents'] as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm">{{ __('Categoría') }}
            <select wire:model.live="category_id" class="mt-1 w-full rounded-md border-gray-300 text-sm">
                <option value="">{{ __('Todas') }}</option>
                @foreach ($options['categories'] as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm">{{ __('Empresa') }}
            <select wire:model.live="company_id" class="mt-1 w-full rounded-md border-gray-300 text-sm">
                <option value="">{{ __('Todas') }}</option>
                @foreach ($options['companies'] as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex gap-3 sm:col-span-2 lg:col-span-5">
            <button type="button" wire:click="clearFilters" class="rounded-md border px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                {{ __('Limpiar filtros') }}
            </button>
            <a href="{{ $exportUrl }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                {{ __('Exportar a Excel') }}
            </a>
        </div>
    </div>

    {{-- Indicadores --}}
    <div class="grid grid-cols-2 gap-3 md:grid-cols-4 lg:grid-cols-5">
        @foreach ([
            'Creados' => $indicators['created'],
            'Activos' => $indicators['active'],
            'Sin asignar' => $indicators['unassigned'],
            'Resueltos' => $indicators['resolved'],
            'Reaperturas' => $indicators['reopened'],
            'Prom. 1ª respuesta' => $min($indicators['avg_first_response_min']),
            'Prom. resolución' => $min($indicators['avg_resolution_min']),
            'SLA 1ª respuesta' => $pct($indicators['first_response_sla_pct']),
            'SLA resolución' => $pct($indicators['resolution_sla_pct']),
            'Calificación prom.' => $indicators['avg_rating'] ?? '—',
        ] as $label => $value)
            <div class="rounded-lg bg-white p-4 shadow">
                <p class="text-xs text-gray-500">{{ $label }}</p>
                <p class="mt-1 text-xl font-semibold">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    {{-- Resúmenes --}}
    @foreach ([['Por agente', $byAgent, 'Asignados', 'assigned'], ['Por categoría', $byCategory, 'Creados', 'created']] as [$title, $rows, $extra, $key])
        <div class="overflow-x-auto rounded-lg bg-white p-4 shadow">
            <h3 class="mb-2 font-medium">{{ $title }}</h3>
            <table class="w-full text-left text-sm">
                <thead class="text-xs uppercase text-gray-500">
                    <tr>
                        <th class="py-1 pr-3">{{ __('Nombre') }}</th><th class="pr-3">{{ $extra }}</th><th class="pr-3">{{ __('Resueltos') }}</th>
                        <th class="pr-3">{{ __('1ª respuesta') }}</th><th class="pr-3">{{ __('Resolución') }}</th>
                        <th class="pr-3">{{ __('SLA 1ª') }}</th><th class="pr-3">{{ __('SLA resol.') }}</th><th>{{ __('Calif.') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $r)
                        <tr class="border-t">
                            <td class="py-1 pr-3">{{ $r['name'] }}</td><td class="pr-3">{{ $r[$key] }}</td><td class="pr-3">{{ $r['resolved'] }}</td>
                            <td class="pr-3">{{ $min($r['avg_first_response_min']) }}</td><td class="pr-3">{{ $min($r['avg_resolution_min']) }}</td>
                            <td class="pr-3">{{ $pct($r['first_response_sla_pct']) }}</td><td class="pr-3">{{ $pct($r['resolution_sla_pct']) }}</td>
                            <td>{{ $r['avg_rating'] ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-3 text-gray-500">{{ __('Sin datos en el período.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endforeach

    <div class="overflow-x-auto rounded-lg bg-white p-4 shadow">
        <h3 class="mb-2 font-medium">{{ __('Por empresa') }}</h3>
        <table class="w-full text-left text-sm">
            <thead class="text-xs uppercase text-gray-500">
                <tr><th class="py-1 pr-3">{{ __('Empresa') }}</th><th class="pr-3">{{ __('Creados') }}</th><th>{{ __('Resueltos o cerrados') }}</th></tr>
            </thead>
            <tbody>
                @forelse ($byCompany as $r)
                    <tr class="border-t"><td class="py-1 pr-3">{{ $r['name'] }}</td><td class="pr-3">{{ $r['created'] }}</td><td>{{ $r['resolved'] }}</td></tr>
                @empty
                    <tr><td colspan="3" class="py-3 text-gray-500">{{ __('Sin datos en el período.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Tabla de control --}}
    <div class="overflow-x-auto rounded-lg bg-white p-4 shadow">
        <h3 class="mb-2 font-medium">{{ __('Control de atención') }} <span class="text-xs text-gray-500">({{ __('últimos 100; la exportación incluye todos') }})</span></h3>
        <table class="w-full text-left text-sm">
            <thead class="text-xs uppercase text-gray-500">
                <tr>
                    <th class="py-1 pr-3">{{ __('Ticket') }}</th><th class="pr-3">{{ __('Agente') }}</th><th class="pr-3">{{ __('Categoría') }}</th>
                    <th class="pr-3">{{ __('Prioridad') }}</th><th class="pr-3">{{ __('1ª respuesta') }}</th><th class="pr-3">{{ __('Resolución') }}</th>
                    <th class="pr-3">{{ __('SLA 1ª') }}</th><th class="pr-3">{{ __('SLA resol.') }}</th><th class="pr-3">{{ __('Reap.') }}</th>
                    <th class="pr-3">{{ __('Calif.') }}</th><th>{{ __('Resuelto') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($control as $r)
                    <tr class="border-t">
                        <td class="py-1 pr-3">{{ $r['ticket'] }}</td><td class="pr-3">{{ $r['agent'] }}</td><td class="pr-3">{{ $r['category'] }}</td>
                        <td class="pr-3">{{ $r['priority'] }}</td><td class="pr-3">{{ $min($r['first_response_min']) }}</td><td class="pr-3">{{ $min($r['resolution_min']) }}</td>
                        <td class="pr-3">{{ $yn($r['first_response_sla']) }}</td><td class="pr-3">{{ $yn($r['resolution_sla']) }}</td>
                        <td class="pr-3">{{ $r['reopened'] }}</td><td class="pr-3">{{ $r['rating'] ?? '—' }}</td><td>{{ $r['resolved_at'] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="11" class="py-3 text-gray-500">{{ __('Sin datos en el período.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
