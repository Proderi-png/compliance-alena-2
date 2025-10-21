<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Card header --}}
        <x-content.card-header title="{{ __('Usuarios del Cliente') }}" class="justify-start">
            <div class="flex gap-2">
                <x-button-href class="btn btn-success gap-2" :href="route('oficial.clients.user.create', $id)">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Crear Usuario
                </x-button-href>
                <x-button-href class="btn btn-info gap-2" :href="route('oficial.clients.index')">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Volver a Clientes
                </x-button-href>
            </div>
        </x-content.card-header>

        <livewire:Oficial.Clients.OficialClientUsersLivewire :id="$id" lazy />

    </x-content.section>

</x-app-layout>
