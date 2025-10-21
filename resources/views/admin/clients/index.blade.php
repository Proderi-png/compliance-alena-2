<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Header Card --}}
        <div class="card bg-gradient-to-r from-cyan-500 to-blue-600 text-primary-content shadow-xl">
            <div class="card-body">
                <div class="flex items-center gap-4">
                    <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h2 class="card-title text-3xl font-bold mb-2">
                            {{ __('Gestión de Clientes') }}
                        </h2>
                        <p class="text-base-content text-opacity-90">
                            Administra todos los clientes del sistema. Crea nuevos clientes y gestiona sus usuarios y configuraciones.
                        </p>
                    </div>
                    @can('operador.client.create')
                        <div>
                            <x-button-href class="btn btn-success btn-lg gap-2" :href="route('admin.clients.create')">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Nuevo Cliente
                            </x-button-href>
                        </div>
                    @endcan
                </div>
            </div>
        </div>

        <livewire:Admin.Clients.ClientsLivewire lazy/>
    </x-content.section>

</x-app-layout>
