<div>
    <div class="grid grid-cols-5 gap-2 mb-4 sticky rounded-md top-4 bg-white p-4 shadow z-50">
        <div class="">
            <label for="type_service" class="block text-sm font-medium text-gray-700">Tipo de Servicio</label>
            <select id="type_service" wire:model.live="type_service"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="" selected>Seleccionar</option>
                @foreach ($optionsTypeService as $item)
                    <option value="{{$item}}">{{$item}}</option>
                @endforeach
            </select>
        </div>

        <div class="">
            <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
            <select id="estado" wire:model.live="estado"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="" selected>Seleccionar</option>
                @foreach ($optionsStatusService as $item)
                    <option value="{{$item}}">{{$item}}</option>
                @endforeach
            </select>
        </div>

        <div class="">
            <label for="concepto" class="block text-sm font-medium text-gray-700">Concepto</label>
            <select id="concepto" wire:model.live="concepto"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="" selected>Seleccionar</option>
                @foreach ($optionsResult as $item)
                    <option value="{{$item}}">{{$item}}</option>
                @endforeach
            </select>
        </div>

        <div class="">
            <label for="desde" class="block text-sm font-medium text-gray-700">Desde</label>
            <input type="date" id="desde" wire:model.live="desde"
                class="mt-1 block w-full pl-3 pr-3 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md" />
        </div>

        <div class="">
            <label for="hasta" class="block text-sm font-medium text-gray-700">Hasta</label>
            <input type="date" id="hasta" wire:model.live="hasta"
                class="mt-1 block w-full pl-3 pr-3 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md" />
        </div>

        <div>
            <input type="checkbox" value="other" wire:model.live="showDataLabels" />
            <span>Mostrar etiquetas de datos</span>
        </div>

    </div>

    <div class="grid grid-flow-row-dense grid-cols-3 grid-rows-2 gap-2">
        <div class="shadow rounded p-4 mb-4 border  bg-white " style="height: 32rem;">
            <livewire:livewire-column-chart key="{{ $columnChartModel->reactiveKey() }}" :column-chart-model="$columnChartModel" />
        </div>
        <div class="shadow rounded p-4 border bg-white " style="height: 32rem;">
            <livewire:livewire-pie-chart key="{{ $pieChartModel->reactiveKey() }}" :pie-chart-model="$pieChartModel" />
        </div>
        <div class="shadow rounded p-4 mb-4 border  bg-white " style="height: 32rem;">
            <livewire:livewire-column-chart key="{{ $columnChartModel2->reactiveKey() }}" :column-chart-model="$columnChartModel2" />
        </div>
        <div class="shadow rounded p-4 border bg-white " style="height: 32rem;">
            <livewire:livewire-column-chart key="{{ $columnChartModel3->reactiveKey() }}" :column-chart-model="$columnChartModel3" />
        </div>
        <div class="shadow rounded col-span-2 p-4 border bg-white" style="height: 32rem;">
            <livewire:livewire-line-chart key="{{ $lineChartModel3->reactiveKey() }}" :line-chart-model="$lineChartModel3" />
        </div>
    </div>

    <div class="flex gap-2">

    </div>
    <div class="flex gap-2">

    </div>
    <div class="flex gap-2">
        <div class="shadow rounded p-4 mb-4 border  bg-white flex-1 w-1/2" style="height: 32rem;">
            <livewire:livewire-line-chart key="{{ $lineChartModel2->reactiveKey() }}" :line-chart-model="$lineChartModel2" />
        </div>

    </div>
    <div class="shadow rounded p-4 border bg-white flex-1" style="height: 32rem;">
        <livewire:livewire-line-chart key="{{ $lineChartModel->reactiveKey() }}" :line-chart-model="$lineChartModel" />
    </div>

</div>
