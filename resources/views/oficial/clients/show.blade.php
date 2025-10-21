<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Header Card --}}
        <div class="card bg-gradient-to-r from-info to-primary text-primary-content shadow-xl">
            <div class="card-body">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-4 flex-1">
                        <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="card-title text-3xl font-bold mb-2">
                                {{ __('Usuarios del Cliente') }}
                            </h2>
                            <p class="text-base-content text-opacity-90">
                                Gestiona los usuarios asociados a este cliente. Puedes crear nuevos usuarios y administrar sus accesos.
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <x-button-href class="btn btn-success gap-2" :href="route('oficial.clients.user.create', $id)">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Crear Usuario
                        </x-button-href>
                        <x-button-href class="btn btn-ghost bg-white bg-opacity-20 gap-2" :href="route('oficial.clients.index')">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Volver
                        </x-button-href>
                    </div>
                </div>
            </div>
        </div>

        <livewire:Oficial.Clients.OficialClientUsersLivewire :id="$id" lazy />

    </x-content.section>

</x-app-layout>
