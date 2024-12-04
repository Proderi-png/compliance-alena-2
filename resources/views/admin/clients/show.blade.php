<x-app-layout>
    <div class="text-center text-xl">{{$companies->name}}</div>
    <x-content.section class="space-y-6">
            <div class="grid grid-cols-2 items-center p-4 bg-gray-100">

                @can('operador.client.create')
                    <x-content.card-header title="{{ __('Nuevo usuario') }}" class="justify-start">
                        <x-button-href class="btn bg-green-500 hover:bg-green-700 focus:bg-green-700 active:bg-green-900 text-white font-bold gap-2" :href="route('admin.clients.user.create',['id' => $companies->id])">
                            <x-heroicon-o-plus-circle class="h-6 w-6 text-white" />
                            Nuevo usuario
                        </x-button-href>
                    </x-content.card-header>
                @endcan

                <div class="text-right">
                    <button onclick="window.history.back();" class="btn">Devolver</button>
                </div>
            </div>

        <livewire:Admin.Clients.ClientsUsersLivewire lazy :id="$companies->id"/>
    </x-content.section>
</x-app-layout>
