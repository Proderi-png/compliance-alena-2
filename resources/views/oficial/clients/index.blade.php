<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Header Card --}}
        <div class="card bg-gradient-to-r from-primary to-secondary text-primary-content shadow-xl">
            <div class="card-body">
                <div class="flex items-center gap-4">
                    <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h2 class="card-title text-3xl font-bold mb-2">
                            {{ __('Mis Clientes Asignados') }}
                        </h2>
                        <p class="text-base-content text-opacity-90">
                            Gestiona los clientes bajo tu supervisión como Oficial de Cumplimiento.
                            Puedes crear y administrar usuarios para cada uno de ellos.
                        </p>
                    </div>
                    <div class="stats shadow bg-white bg-opacity-20">
                        <div class="stat place-items-center">
                            <div class="stat-title text-black">Total Clientes</div>
                            <div class="stat-value text-black text-center">{{ Auth::user()->companies->count() }}</div>
                            <div class="stat-desc text-black text-opacity-80">Asignados a mí</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <livewire:Oficial.Clients.OficialClientsLivewire lazy />

    </x-content.section>

</x-app-layout>
