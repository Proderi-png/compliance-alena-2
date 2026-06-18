<div class="space-y-4">

    {{-- FILTROS --}}
    <div class="grid grid-cols-4 gap-2 sticky top-4 bg-white rounded-lg shadow p-4 z-50">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Desde</label>
            <input type="date" wire:model.live="desde"
                class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Hasta</label>
            <input type="date" wire:model.live="hasta"
                class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Estado</label>
            <select wire:model.live="estado"
                class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Todos</option>
                <option value="Pendiente">Pendiente</option>
                <option value="En proceso">En proceso</option>
                <option value="Realizado">Realizado</option>
                <option value="Cancelada">Cancelada</option>
                <option value="Rechazada">Rechazada</option>
                <option value="Intensificada">Intensificada</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Concepto</label>
            <select wire:model.live="Concepto"
                class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Todos</option>
                <option value="Favorable">Favorable</option>
                <option value="Desfavorable">Desfavorable</option>
                <option value="Favorable con observación">Favorable con observación</option>
                <option value="Sin Definir">Sin Definir</option>
            </select>
        </div>
        <div class="col-span-4 flex items-center gap-2 pt-1">
            <input type="checkbox" wire:model.live="showDataLabels" class="rounded text-indigo-600" />
            <span class="text-xs text-gray-500">Mostrar etiquetas de datos</span>
        </div>
    </div>

    {{-- KPI CARDS --}}
    <div class="grid grid-cols-5 gap-4">
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-indigo-500">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Total DD</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($total) }}</p>
            <p class="text-xs text-gray-400 mt-1">en el período</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-amber-400">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Activas</p>
            <p class="text-3xl font-bold text-amber-500 mt-1">{{ number_format($activas) }}</p>
            <p class="text-xs text-gray-400 mt-1">Pendiente / En proceso / Intensificada</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
            <p class="text-xs text-gray-500 uppercase tracking-wide">% Favorable</p>
            <p class="text-3xl font-bold text-green-600 mt-1">{{ $pctFavorable }}%</p>
            <p class="text-xs text-gray-400 mt-1">de solicitudes realizadas</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-red-400">
            <p class="text-xs text-gray-500 uppercase tracking-wide">% PEP Detectados</p>
            <p class="text-3xl font-bold text-red-500 mt-1">{{ $pctPep }}%</p>
            <p class="text-xs text-gray-400 mt-1">Personas Expuestas Políticamente</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-400">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Promedio Resolución</p>
            <p class="text-3xl font-bold text-blue-500 mt-1">{{ $promedioDias }}</p>
            <p class="text-xs text-gray-400 mt-1">días por solicitud</p>
        </div>
    </div>

    {{-- GRÁFICOS FILA 1: Tendencia + Concepto --}}
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white rounded-lg shadow p-4" style="height: 28rem;">
            <livewire:livewire-column-chart
                key="{{ $columnChartModel->reactiveKey() }}"
                :column-chart-model="$columnChartModel" />
        </div>
        <div class="bg-white rounded-lg shadow p-4" style="height: 28rem;">
            <livewire:livewire-pie-chart
                key="{{ $pieChartModel->reactiveKey() }}"
                :pie-chart-model="$pieChartModel" />
        </div>
    </div>

    {{-- GRÁFICOS FILA 2: Operadores + Tipo Persona --}}
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white rounded-lg shadow p-4" style="height: 28rem;">
            <livewire:livewire-column-chart
                key="{{ $operadorChartModel->reactiveKey() }}"
                :column-chart-model="$operadorChartModel" />
        </div>
        <div class="bg-white rounded-lg shadow p-4" style="height: 28rem;">
            <livewire:livewire-pie-chart
                key="{{ $personaPieModel->reactiveKey() }}"
                :pie-chart-model="$personaPieModel" />
        </div>
    </div>

    {{-- TABLA RESUMEN POR CLIENTE --}}
    <div class="bg-white rounded-lg shadow p-4">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 uppercase tracking-wide">Resumen por Cliente</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 uppercase">
                        <th class="pb-2 pr-4 font-medium">Cliente</th>
                        <th class="pb-2 px-3 font-medium text-center">Total</th>
                        <th class="pb-2 px-3 font-medium text-center">Realizados</th>
                        <th class="pb-2 px-3 font-medium text-center text-green-600">Favorables</th>
                        <th class="pb-2 px-3 font-medium text-center text-yellow-600">Fav. c/ Obs.</th>
                        <th class="pb-2 px-3 font-medium text-center text-red-500">Desfavorables</th>
                        <th class="pb-2 px-3 font-medium text-center">% Favorable</th>
                        <th class="pb-2 px-3 font-medium text-center text-red-400">PEP</th>
                        <th class="pb-2 pl-3 font-medium text-center text-blue-500">Días Prom.</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($tablaClientes as $row)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-2 pr-4 font-medium text-gray-800">{{ $row['cliente'] }}</td>
                            <td class="py-2 px-3 text-center text-gray-700">{{ $row['total'] }}</td>
                            <td class="py-2 px-3 text-center text-gray-700">{{ $row['realizados'] }}</td>
                            <td class="py-2 px-3 text-center text-green-600 font-medium">{{ $row['favorables'] }}</td>
                            <td class="py-2 px-3 text-center text-yellow-600">{{ $row['con_obs'] }}</td>
                            <td class="py-2 px-3 text-center text-red-500">{{ $row['desfavorables'] }}</td>
                            <td class="py-2 px-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    {{ $row['pct_favorable'] >= 80 ? 'bg-green-100 text-green-700' : ($row['pct_favorable'] >= 50 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $row['pct_favorable'] }}%
                                </span>
                            </td>
                            <td class="py-2 px-3 text-center">
                                @if($row['pep'] > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        {{ $row['pep'] }}
                                    </span>
                                @else
                                    <span class="text-gray-400">0</span>
                                @endif
                            </td>
                            <td class="py-2 pl-3 text-center text-blue-600 font-medium">{{ $row['dias_promedio'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-gray-400">Sin datos para el período seleccionado</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
