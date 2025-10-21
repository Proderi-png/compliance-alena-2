<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Header Card --}}
        <div class="card bg-gradient-to-r from-indigo-500 to-purple-600 text-primary-content shadow-xl">
            <div class="card-body">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-4 flex-1">
                        <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="card-title text-3xl font-bold mb-2">
                                {{ $companies->name }}
                            </h2>
                            <p class="text-base-content text-opacity-90">
                                Gestiona los usuarios asociados a este cliente. Puedes crear nuevos usuarios y administrar sus accesos al sistema.
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        @can('operador.client.create')
                            <x-button-href class="btn btn-success gap-2" :href="route('admin.clients.user.create',['id' => $companies->id])">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Nuevo Usuario
                            </x-button-href>
                        @endcan
                        <button onclick="window.history.back();" class="btn btn-ghost bg-white bg-opacity-20 gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Volver
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <livewire:Admin.Clients.ClientsUsersLivewire lazy :id="$companies->id"/>
    </x-content.section>
</x-app-layout>
