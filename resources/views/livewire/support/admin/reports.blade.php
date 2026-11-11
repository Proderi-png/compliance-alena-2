@php
    $dur = fn ($v) => \App\Services\Support\TicketReportService::formatMinutes($v);
    $pct = fn ($v) => $v === null ? '—' : rtrim(rtrim(number_format($v, 1, ',', '.'), '0'), ',').' %';
    // Verde >= 90, ámbar 70-89, rojo < 70.
    $pctColor = fn ($v) => $v === null ? 'text-gray-400' : ($v >= 90 ? 'text-green-600' : ($v >= 70 ? 'text-amber-600' : 'text-red-600'));
    $pctBg = fn ($v) => $v === null ? 'bg-gray-50 ring-gray-200' : ($v >= 90 ? 'bg-green-50 ring-green-200' : ($v >= 70 ? 'bg-amber-50 ring-amber-200' : 'bg-red-50 ring-red-200'));
    $stars = fn ($v) => $v === null ? 0 : max(0, min(5, (int) round($v)));

    $summaryColumns = [
        ['name', 'Nombre', 'text'],
        ['assigned', 'Asignados', 'int'],
        ['created', 'Creados', 'int'],
        ['resolved', 'Resueltos', 'int'],
        ['avg_first_response_min', '1ª respuesta', 'dur'],
        ['avg_resolution_min', 'Resolución', 'dur'],
        ['first_response_sla_pct', 'SLA 1ª resp.', 'pct'],
        ['resolution_sla_pct', 'SLA resol.', 'pct'],
        ['avg_rating', 'Calificación', 'rating'],
    ];
    $tableColumns = match ($section) {
        'agente' => ['name', 'assigned', 'resolved', 'avg_first_response_min', 'avg_resolution_min', 'first_response_sla_pct', 'resolution_sla_pct', 'avg_rating'],
        'categoria' => ['name', 'created', 'resolved', 'avg_first_response_min', 'avg_resolution_min', 'first_response_sla_pct', 'resolution_sla_pct', 'avg_rating'],
        'empresa' => ['name', 'created', 'resolved'],
        default => [],
    };
    $columns = collect($summaryColumns)->filter(fn ($c) => in_array($c[0], $tableColumns, true));
    if ($section === 'empresa') {
        $columns = $columns->map(fn ($c) => $c[0] === 'name' ? ['name', 'Empresa', 'text'] : ($c[0] === 'resolved' ? ['resolved', 'Resueltos o cerrados', 'int'] : $c));
    }
    $tableTitles = [
        'agente' => ['Desempeño por agente', 'Tickets resueltos en el período y sus tiempos de atención.'],
        'categoria' => ['Desempeño por categoría', 'Volumen creado y tiempos de atención por tipo de solicitud.'],
        'empresa' => ['Tickets por empresa', 'Empresa del solicitante: cuántos creó y cuántos ya están resueltos o cerrados.'],
    ];
    $i = $indicators ?? [];
    $barColors = ['open' => 'bg-amber-400', 'assigned' => 'bg-sky-400', 'in_progress' => 'bg-blue-500', 'waiting_customer' => 'bg-gray-400', 'resolved' => 'bg-green-500', 'closed' => 'bg-gray-300'];
    $totalStatus = array_sum($statusBreakdown);
    $emptyText = 'Sin datos en el período seleccionado. Prueba ampliando el rango de fechas.';
    $inputClass = 'mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500';
@endphp

<div class="space-y-5">
    {{-- Filtros --}}
    <div class="rounded-lg bg-white p-4 shadow">
        <div class="flex flex-wrap items-end gap-3">
            <label class="min-w-[9rem] flex-1 text-xs font-medium text-gray-600 sm:flex-none">{{ __('Desde') }}
                <input type="date" wire:model.live="from" class="{{ $inputClass }}">
            </label>
            <label class="min-w-[9rem] flex-1 text-xs font-medium text-gray-600 sm:flex-none">{{ __('Hasta') }}
                <input type="date" wire:model.live="to" class="{{ $inputClass }}">
            </label>

            <div class="flex flex-wrap items-center gap-1" role="group" aria-label="{{ __('Atajos de fechas') }}">
                @foreach (['today' => 'Hoy', '7d' => '7 días', '30d' => '30 días', 'month' => 'Este mes'] as $key => $label)
                    <button type="button" wire:click="preset('{{ $key }}')"
                            class="rounded-full border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700">
                        {{ __($label) }}
                    </button>
                @endforeach
            </div>

            <label class="min-w-[10rem] flex-1 text-xs font-medium text-gray-600">{{ __('Agente') }}
                <select wire:model.live="agent_id" class="{{ $inputClass }}">
                    <option value="">{{ __('Todos') }}</option>
                    @foreach ($options['agents'] as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="min-w-[10rem] flex-1 text-xs font-medium text-gray-600">{{ __('Categoría') }}
                <select wire:model.live="category_id" class="{{ $inputClass }}">
                    <option value="">{{ __('Todas') }}</option>
                    @foreach ($options['categories'] as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="min-w-[10rem] flex-1 text-xs font-medium text-gray-600">{{ __('Empresa') }}
                <select wire:model.live="company_id" class="{{ $inputClass }}">
                    <option value="">{{ __('Todas') }}</option>
                    @foreach ($options['companies'] as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </label>

            <div class="ml-auto flex items-center gap-2">
                <button type="button" wire:click="clearFilters"
                        class="rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    {{ __('Limpiar') }}
                </button>
                <a href="{{ $exportUrl }}"
                   class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                    </svg>
                    {{ __('Exportar a Excel') }}
                </a>
            </div>
        </div>

        @if ($chips)
            <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-gray-100 pt-3">
                <span class="text-xs text-gray-500">{{ __('Filtros activos:') }}</span>
                @foreach ($chips as $chip)
                    <span wire:key="chip-{{ $chip['key'] }}" class="inline-flex items-center gap-1 rounded-full bg-indigo-50 py-1 pl-3 pr-1 text-xs font-medium text-indigo-700">
                        {{ $chip['label'] }}
                        <button type="button" wire:click="clearFilter('{{ $chip['key'] }}')"
                                class="flex h-4 w-4 items-center justify-center rounded-full text-indigo-500 hover:bg-indigo-100"
                                aria-label="{{ __('Quitar filtro') }}">&times;</button>
                    </span>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Pestañas --}}
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex gap-1 overflow-x-auto" aria-label="{{ __('Secciones del reporte') }}">
            @foreach ($sections as $slug => $label)
                <button type="button" wire:click="setSection('{{ $slug }}')" wire:key="tab-{{ $slug }}"
                        @if ($section === $slug) aria-current="page" @endif
                        class="whitespace-nowrap border-b-2 px-4 py-2.5 text-sm font-medium transition
                               {{ $section === $slug ? 'border-indigo-600 text-indigo-700' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                    {{ __($label) }}
                </button>
            @endforeach
        </nav>
    </div>

    <div wire:loading.class="opacity-60" class="space-y-5 transition-opacity">
        @if ($section === 'resumen')
            @if ($i['created'] === 0 && $i['resolved'] === 0)
                <div class="rounded-lg border border-dashed border-gray-300 bg-white p-6 text-center text-sm text-gray-500">
                    {{ $emptyText }}
                </div>
            @endif

            <section aria-labelledby="grp-volumen">
                <h3 id="grp-volumen" class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Volumen') }}</h3>
                <div class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-5">
                    @foreach ([
                        ['Creados', $i['created'], 'En el período'],
                        ['Activos', $i['active'], 'Abiertos o en curso'],
                        ['Sin asignar', $i['unassigned'], 'Esperando a un agente'],
                        ['Resueltos', $i['resolved'], 'Resueltos en el período'],
                        ['Reaperturas', $i['reopened'], 'Tickets reabiertos'],
                    ] as [$label, $value, $hint])
                        <div class="rounded-lg bg-white p-4 shadow">
                            <p class="text-xs text-gray-500">{{ __($label) }}</p>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $value }}</p>
                            <p class="mt-1 text-xs text-gray-400">{{ __($hint) }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section aria-labelledby="grp-tiempos">
                <h3 id="grp-tiempos" class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Tiempos') }}</h3>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="rounded-lg bg-white p-4 shadow">
                        <p class="text-xs text-gray-500">{{ __('Promedio de primera respuesta') }}</p>
                        <p class="mt-1 text-2xl font-semibold {{ $i['avg_first_response_min'] === null ? 'text-gray-400' : 'text-gray-900' }}">{{ $dur($i['avg_first_response_min']) }}</p>
                        <p class="mt-1 text-xs text-gray-400">{{ $i['avg_first_response_min'] === null ? __('Aún sin tickets resueltos') : __('Desde que se crea hasta que el equipo responde') }}</p>
                    </div>
                    <div class="rounded-lg bg-white p-4 shadow">
                        <p class="text-xs text-gray-500">{{ __('Promedio de resolución') }}</p>
                        <p class="mt-1 text-2xl font-semibold {{ $i['avg_resolution_min'] === null ? 'text-gray-400' : 'text-gray-900' }}">{{ $dur($i['avg_resolution_min']) }}</p>
                        <p class="mt-1 text-xs text-gray-400">{{ $i['avg_resolution_min'] === null ? __('Aún sin tickets resueltos') : __('Desde que se crea hasta que se resuelve') }}</p>
                    </div>
                </div>
            </section>

            <section aria-labelledby="grp-cumplimiento">
                <h3 id="grp-cumplimiento" class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Cumplimiento y satisfacción') }}</h3>
                <div class="grid gap-3 sm:grid-cols-3">
                    @foreach ([
                        ['SLA de primera respuesta', $i['first_response_sla_pct']],
                        ['SLA de resolución', $i['resolution_sla_pct']],
                    ] as [$label, $value])
                        <div class="rounded-lg p-4 shadow ring-1 {{ $pctBg($value) }}">
                            <p class="text-xs text-gray-600">{{ __($label) }}</p>
                            <p class="mt-1 text-2xl font-semibold {{ $pctColor($value) }}">{{ $pct($value) }}</p>
                            <p class="mt-1 text-xs text-gray-500">{{ $value === null ? __('Sin datos para calcular') : __('Resueltos dentro del plazo') }}</p>
                        </div>
                    @endforeach
                    <div class="rounded-lg bg-white p-4 shadow">
                        <p class="text-xs text-gray-500">{{ __('Calificación promedio') }}</p>
                        @if ($i['avg_rating'] === null)
                            <p class="mt-1 text-2xl font-semibold text-gray-400">—</p>
                            <p class="mt-1 text-xs text-gray-400">{{ __('Aún sin calificaciones') }}</p>
                        @else
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ number_format($i['avg_rating'], 1, ',', '.') }}<span class="text-sm font-normal text-gray-400"> / 5</span></p>
                            <p class="mt-1 text-lg leading-none" aria-hidden="true">
                                @foreach (range(1, 5) as $n)
                                    <span class="{{ $n <= $stars($i['avg_rating']) ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                                @endforeach
                            </p>
                        @endif
                    </div>
                </div>
            </section>

            <section aria-labelledby="grp-estados">
                <h3 id="grp-estados" class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Tickets creados por estado') }}</h3>
                <div class="rounded-lg bg-white p-4 shadow">
                    @forelse ($statusBreakdown as $status => $count)
                        @php $p = $totalStatus > 0 ? round($count * 100 / $totalStatus) : 0; @endphp
                        <div class="mb-3 last:mb-0" wire:key="st-{{ $status }}">
                            <div class="mb-1 flex justify-between text-xs">
                                <span class="font-medium text-gray-700">{{ \App\Enums\Support\TicketStatus::from($status)->label() }}</span>
                                <span class="text-gray-500">{{ $count }} · {{ $p }} %</span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                <div class="h-2 rounded-full {{ $barColors[$status] ?? 'bg-indigo-400' }}" style="width: {{ max($p, 2) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">{{ $emptyText }}</p>
                    @endforelse
                </div>
            </section>

        @elseif (in_array($section, ['agente', 'categoria', 'empresa'], true))
            <div class="rounded-lg bg-white shadow">
                <div class="border-b border-gray-100 px-4 py-3">
                    <h3 class="font-medium text-gray-900">{{ $tableTitles[$section][0] }}</h3>
                    <p class="text-xs text-gray-500">{{ $tableTitles[$section][1] }}</p>
                </div>

                @if ($rows->isEmpty())
                    <div class="px-4 py-10 text-center text-sm text-gray-500">{{ $emptyText }}</div>
                @else
                    <div class="max-h-[34rem] overflow-auto">
                        <table class="w-full min-w-[40rem] text-sm">
                            <thead class="sticky top-0 z-10 bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                                <tr>
                                    @foreach ($columns as [$key, $label, $type])
                                        <th scope="col" class="px-4 py-2.5 {{ $type === 'text' ? 'text-left' : 'text-right' }}"
                                            @if ($sortBy === $key) aria-sort="{{ $sortDir === 'asc' ? 'ascending' : 'descending' }}" @endif>
                                            <button type="button" wire:click="sort('{{ $key }}')"
                                                    class="inline-flex items-center gap-1 font-semibold uppercase hover:text-indigo-600 {{ $sortBy === $key ? 'text-indigo-700' : '' }}">
                                                {{ __($label) }}
                                                <span aria-hidden="true" class="text-[10px]">{{ $sortBy === $key ? ($sortDir === 'asc' ? '▲' : '▼') : '' }}</span>
                                            </button>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($rows as $r)
                                    <tr class="hover:bg-indigo-50/40" wire:key="row-{{ $section }}-{{ $loop->index }}">
                                        @foreach ($columns as [$key, $label, $type])
                                            @if ($type === 'text')
                                                <td class="px-4 py-2.5 font-medium text-gray-900">{{ $r[$key] }}</td>
                                            @elseif ($type === 'int')
                                                <td class="px-4 py-2.5 text-right tabular-nums text-gray-700">{{ $r[$key] }}</td>
                                            @elseif ($type === 'dur')
                                                <td class="px-4 py-2.5 text-right tabular-nums {{ $r[$key] === null ? 'text-gray-400' : 'text-gray-700' }}">{{ $dur($r[$key]) }}</td>
                                            @elseif ($type === 'pct')
                                                <td class="px-4 py-2.5 text-right tabular-nums font-medium {{ $pctColor($r[$key]) }}">{{ $pct($r[$key]) }}</td>
                                            @else
                                                <td class="px-4 py-2.5 text-right tabular-nums {{ $r[$key] === null ? 'text-gray-400' : 'text-gray-700' }}">
                                                    @if ($r[$key] === null) — @else <span class="text-yellow-400" aria-hidden="true">★</span> {{ number_format($r[$key], 1, ',', '.') }} @endif
                                                </td>
                                            @endif
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        @else
            {{-- Control de atención --}}
            <div class="rounded-lg bg-white shadow">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-4 py-3">
                    <div>
                        <h3 class="font-medium text-gray-900">{{ __('Control de atención') }}</h3>
                        <p class="text-xs text-gray-500">{{ __('Un registro por ticket resuelto. La exportación a Excel incluye todos los registros del período.') }}</p>
                    </div>
                    <div class="relative w-full sm:w-72">
                        <input type="search" wire:model.live.debounce.400ms="search" maxlength="100"
                               placeholder="{{ __('Buscar por código o asunto') }}"
                               class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                @if ($control->isEmpty())
                    <div class="px-4 py-10 text-center text-sm text-gray-500">
                        {{ $search !== '' ? __('Ningún ticket coincide con tu búsqueda.') : $emptyText }}
                    </div>
                @else
                    <div class="max-h-[34rem] overflow-auto">
                        <table class="w-full min-w-[60rem] text-sm">
                            <thead class="sticky top-0 z-10 bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                                <tr>
                                    <th scope="col" class="px-4 py-2.5 text-left font-semibold">{{ __('Ticket') }}</th>
                                    <th scope="col" class="px-4 py-2.5 text-left font-semibold">{{ __('Agente') }}</th>
                                    <th scope="col" class="px-4 py-2.5 text-left font-semibold">{{ __('Categoría') }}</th>
                                    <th scope="col" class="px-4 py-2.5 text-left font-semibold">{{ __('Prioridad') }}</th>
                                    <th scope="col" class="px-4 py-2.5 text-right font-semibold">{{ __('1ª respuesta') }}</th>
                                    <th scope="col" class="px-4 py-2.5 text-right font-semibold">{{ __('Resolución') }}</th>
                                    <th scope="col" class="px-4 py-2.5 text-center font-semibold">{{ __('SLA 1ª') }}</th>
                                    <th scope="col" class="px-4 py-2.5 text-center font-semibold">{{ __('SLA resol.') }}</th>
                                    <th scope="col" class="px-4 py-2.5 text-right font-semibold">{{ __('Reap.') }}</th>
                                    <th scope="col" class="px-4 py-2.5 text-right font-semibold">{{ __('Calif.') }}</th>
                                    <th scope="col" class="px-4 py-2.5 text-left font-semibold">{{ __('Resuelto') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($control as $r)
                                    <tr class="hover:bg-indigo-50/40" wire:key="ctl-{{ $r['ticket_id'] }}">
                                        <td class="px-4 py-2.5">
                                            @if ($r['can_open'])
                                                <a href="{{ route('support.admin.show', $r['ticket_id']) }}" class="font-medium text-indigo-600 hover:underline">{{ $r['ticket'] }}</a>
                                            @else
                                                <span class="font-medium text-gray-900">{{ $r['ticket'] }}</span>
                                            @endif
                                            @if ($r['subject'])
                                                <p class="max-w-[16rem] truncate text-xs text-gray-400" title="{{ $r['subject'] }}">{{ $r['subject'] }}</p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2.5 text-gray-700">{{ $r['agent'] }}</td>
                                        <td class="px-4 py-2.5 text-gray-700">{{ $r['category'] }}</td>
                                        <td class="px-4 py-2.5 text-gray-700">{{ $r['priority'] }}</td>
                                        <td class="px-4 py-2.5 text-right tabular-nums text-gray-700">{{ $dur($r['first_response_min']) }}</td>
                                        <td class="px-4 py-2.5 text-right tabular-nums text-gray-700">{{ $dur($r['resolution_min']) }}</td>
                                        @foreach (['first_response_sla', 'resolution_sla'] as $slaKey)
                                            <td class="px-4 py-2.5 text-center">
                                                @if ($r[$slaKey] === null)
                                                    <span class="text-gray-400">—</span>
                                                @elseif ($r[$slaKey])
                                                    <span class="rounded-full bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700">{{ __('Cumplido') }}</span>
                                                @else
                                                    <span class="rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700">{{ __('Incumplido') }}</span>
                                                @endif
                                            </td>
                                        @endforeach
                                        <td class="px-4 py-2.5 text-right tabular-nums text-gray-700">{{ $r['reopened'] }}</td>
                                        <td class="px-4 py-2.5 text-right tabular-nums">
                                            @if ($r['rating'] === null)
                                                <span class="text-gray-400">—</span>
                                            @else
                                                <span class="text-yellow-400" aria-hidden="true">★</span> {{ $r['rating'] }}
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-gray-600">{{ $r['resolved_at'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 px-4 py-3 text-sm text-gray-600">
                        <p>
                            {{ __('Mostrando') }} <span class="font-medium">{{ $control->firstItem() }}–{{ $control->lastItem() }}</span>
                            {{ __('de') }} <span class="font-medium">{{ $control->total() }}</span>
                        </p>
                        <div class="flex items-center gap-2">
                            <button type="button" wire:click="previousPage" @disabled($control->onFirstPage())
                                    class="rounded-md border border-gray-300 px-3 py-1.5 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40">
                                &larr; {{ __('Anterior') }}
                            </button>
                            <span class="text-xs text-gray-500">{{ __('Página') }} {{ $control->currentPage() }} / {{ $control->lastPage() }}</span>
                            <button type="button" wire:click="nextPage" @disabled(! $control->hasMorePages())
                                    class="rounded-md border border-gray-300 px-3 py-1.5 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40">
                                {{ __('Siguiente') }} &rarr;
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
