<div>
    <div class="grid grid-cols-4 gap-4 mb-4 rounded-md top-0 bg-white p-4 shadow z-50">
        <div class="" >
            <label for="desde" class="block text-sm font-medium text-gray-700">Fecha Inicial</label>
            <input type="date" id="desde" wire:model="filters.desde" class="mt-1 block w-full pl-3 pr-3 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md" />
        </div>
        <div class="" >
            <label for="desde" class="block text-sm font-medium text-gray-700">Fecha final</label>
            <input type="date" id="hasta" wire:model="filters.hasta" class="mt-1 block w-full pl-3 pr-3 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md" />
        </div>
        <div class="" >
            <label for="type_service" class="block text-sm font-medium text-gray-700">Tipo Servicio</label>
            <select id="type_service" wire:model="filters.type_service"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="" selected>Seleccionar</option>
                @foreach ($optionsTypeService as $item)
                    <option value="{{$item}}">{{$item}}</option>
                @endforeach
            </select>
        </div>
        <div class="" >
            <label for="status" class="block text-sm font-medium text-gray-700">Estado</label>
            <select id="status" wire:model="filters.status"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="" selected>Seleccionar</option>
                @foreach ($optionsStatusService as $item)
                    <option value="{{$item}}">{{$item}}</option>
                @endforeach
            </select>
        </div>
        <div class="" >
            <label for="result" class="block text-sm font-medium text-gray-700">Concepto</label>
            <select id="result" wire:model="filters.result"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                <option value="" selected>Seleccionar</option>
                @foreach ($optionsResult as $item)
                    <option value="{{$item}}">{{$item}}</option>
                @endforeach
            </select>
        </div>
        @if(Auth::user()->operador != 1)
            <div class="" >
                <label for="Concepto" class="block text-sm font-medium text-gray-700">empresa</label>
                <select id="Concepto" wire:model="filters.company"
                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="" selected>Seleccionar</option>
                    @foreach ($companies as $key => $value)
                    <option value="{{$key}}">{{$value}}</option>
                    @endforeach
                </select>
            </div>
            <div class="" >
                <label for="operador" class="block text-sm font-medium text-gray-700">Operador</label>
                <select id="operador" wire:model="filters.operador"
                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="" disabled selected>Seleccionar</option>
                    @foreach ($optionsOperador as $key => $value )
                        <option value="{{$key}}">{{$value}}</option>
                    @endforeach
                </select>
            </div>
            <div class="" >
                <label for="status_accounting" class="block text-sm font-medium text-gray-700">estado financiero</label>
                <select id="status_accounting" wire:model="filters.status_accounting"
                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="" selected>Seleccionar</option>
                    @foreach ($optionsStatusAccounting as $value)
                    <option value="{{$value}}">{{$value}}</option>
                    @endforeach
                </select>
            </div>
            <div class="" >
                <label for="payment_supplier" class="block text-sm font-medium text-gray-700">estado proveedor</label>
                <select id="payment_supplier" wire:model="filters.payment_supplier"
                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="" selected>Seleccionar</option>
                    @foreach ($optionsPaymentSupplier as $value)
                    <option value="{{$value}}">{{$value}}</option>
                    @endforeach
                </select>
            </div>
            <div class="" >
                <label for="provider_polygraphy" class="block text-sm font-medium text-gray-700">proveedor de poligrafia</label>
                <select id="provider_polygraphy" wire:model="filters.provider_polygraphy"
                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="" selected>Seleccionar</option>
                    @foreach ($provider_polygraphy as $key => $value )
                        <option value="{{$key}}">{{$value}}</option>
                    @endforeach
                </select>
            </div>
            <div class="" >
                <label for="provider_visit" class="block text-sm font-medium text-gray-700">proveedor de visita</label>
                <select id="provider_visit" wire:model="filters.provider_visit"
                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="" selected>Seleccionar</option>
                    @foreach ($provider_visit as $key => $value )
                        <option value="{{$key}}">{{$value}}</option>
                    @endforeach
                </select>
            </div>
        @endif

    </div>
    <div class="text-center">
        <button wire:click='reload'  wire:loading.remove class="btn btn-success text-white">Generar Informe</button>
        <button wire:click='reload' wire:loading class="btn btn-success text-white">Cargando Informe</button>
        <button wire:click='generateReports' wire:loading.remove class="btn btn-info text-white">Descargar Informe</button>
        <button wire:click='generateReports' wire:loading class="btn btn-info text-white">Descargando Informe</button>
    </div>

    <div class="overflow-x-auto  mt-4">
        <table class="table w-full border bg-white border-base-300 rounded-lg">
            <thead>
              <tr class="bg-base-200">
                <th class="rounded-tl-lg">Code</th>
                <th>Tipo de servicio</th>
                <th>Evaluado</th>
                <th>identificación</th>
                <th>estado</th>
                <th>concepto</th>
                @if (Auth::user()->operador == 2)
                    <th>empresa</th>
                    <th>proveedor de visita</th>
                    <th>proveedor de poligrafia</th>
                @endif

                <th>creado</th>
              </tr>
            </thead>
            <tbody>
                @if($db->items())
                    @foreach ($db as $item)
                        <tr class="hover:bg-base-100">
                            <td>{{$item->code}}</td>
                            <td>{{$item->type_service}}</td>
                            <td>{{$item->name_of_the_evaluated}}</td>
                            <td>{{$item->identification_number}}</td>
                            <td>{{$item->status}}</td>
                            <td>{{$item->result}}</td>
                            @if (Auth::user()->operador == 2)
                                <td>{{$item->companies}}</td>
                                <td>{{$item->provider_visit_name}}</td>
                                <td>{{$item->provider_polygraphy_name}}</td>
                            @endif

                            <td>{{$item->created_at}}</td>
                        </tr>
                    @endforeach
                @else
                <tr class="hover:bg-base-100">
                    <td colspan="9" class="text-center">Sin registros</td>

                </tr>
                @endif
            </tbody>
          </table>
          @if ($db)
            {{$db->links() }}
          @endif
    </div>

</div>
