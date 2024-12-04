<div>
    <div class="grid grid-cols-3 gap-2 mb-4 sticky rounded-md top-4 bg-white p-4 shadow z-50">
        <div class="">
            <label for="filtrado" class="block text-sm font-medium text-gray-700">Estado</label>
            <select id="filtrado" wire:model.live="filtrado"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="" selected>Seleccionar</option>
                <option value="Pendiente">Pendiente</option>
                <option value="En proceso">En proceso</option>
                <option value="Realizado">Realizado</option>
                <option value="Cancelado">Cancelado</option>
            </select>
        </div>
        <div class="">
            <label for="Concepto" class="block text-sm font-medium text-gray-700">Concepto</label>
            <select id="Concepto" wire:model.live="Concepto"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="" selected>Seleccionar</option>
                <option value="Favorable">Favorable</option>
                <option value="Desfavorable">Desfavorable</option>
                <option value="Sin Definir">Sin Definir</option>
            </select>
        </div>
            <div class="">
            <label for="desde" class="block text-sm font-medium text-gray-700">Mes</label>
            <input type="month" id="desde" wire:model.live="desde"
                class="mt-1 block w-full pl-3 pr-3 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md" />
        </div>

        <div>
            <input type="checkbox" value="other" wire:model.live="showDataLabels" />
            <span>Mostrar etiquetas de datos</span>
        </div>
    </div>
    <div class="flex gap-2">
        <div class="shadow rounded p-4 mb-4 border  bg-white flex-1 w-1/2" style="height: 32rem;">
            <livewire:livewire-column-chart key="{{ $columnChartModel->reactiveKey() }}" :column-chart-model="$columnChartModel" />
        </div>
        <div class="shadow rounded p-4 border bg-white flex-1 w-1/2" style="height: 32rem;">
            <livewire:livewire-column-chart key="{{ $columnChartModel3->reactiveKey() }}" :column-chart-model="$columnChartModel3" />
        </div>
    </div>
    <div class="flex gap-2">
        <div class="shadow rounded p-4 mb-4 border  bg-white flex-1 w-1/2" style="height: 32rem;">
            <livewire:livewire-pie-chart key="{{ $pieChartModel->reactiveKey() }}" :pie-chart-model="$pieChartModel" />
        </div>
        <div class="shadow rounded p-4 border bg-white flex-1 w-1/2" style="height: 32rem;">
            <livewire:livewire-column-chart key="{{ $columnChartModel2->reactiveKey() }}" :column-chart-model="$columnChartModel2" />
        </div>
    </div>
    <div class="flex gap-2">
        <div class="shadow rounded p-4 mb-4 border  bg-white flex-1 w-1/2" style="height: 32rem;">
            <livewire:livewire-column-chart key="{{ $columnChartModel4->reactiveKey() }}" :column-chart-model="$columnChartModel4" />
        </div>
        <div class="shadow rounded p-4 border bg-white flex-1 w-1/2" style="height: 32rem;">
            <livewire:livewire-line-chart key="{{ $lineChartModel2->reactiveKey() }}" :line-chart-model="$lineChartModel2" />
        </div>
    </div>
    <div class="shadow rounded p-4 border bg-white flex-1" style="height: 32rem;">
        <livewire:livewire-line-chart key="{{ $lineChartModel->reactiveKey() }}" :line-chart-model="$lineChartModel" />
    </div>
</div>
