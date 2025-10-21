<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Header Card --}}
        <div class="card bg-gradient-to-r from-success to-accent text-success-content shadow-xl">
            <div class="card-body">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-4 flex-1">
                        <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="card-title text-3xl font-bold mb-2">
                                {{ __('Crear Nuevo Usuario') }}
                            </h2>
                            <p class="text-base-content text-opacity-90">
                                Completa el formulario para crear un nuevo usuario para este cliente.
                                Se enviará un correo con las credenciales de acceso.
                            </p>
                        </div>
                    </div>
                    <div>
                        <x-button-href class="btn btn-ghost bg-white bg-opacity-20 gap-2" :href="route('oficial.clients.show', $id)">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Volver
                        </x-button-href>
                    </div>
                </div>
            </div>
        </div>

        <livewire:Oficial.Clients.OficialClientUsersCreateLivewire :id="$id" lazy />

    </x-content.section>

</x-app-layout>
