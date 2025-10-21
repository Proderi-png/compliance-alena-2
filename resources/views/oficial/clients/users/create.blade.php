<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Card header --}}
        <x-content.card-header title="{{ __('Crear Usuario para Cliente') }}" class="justify-start">
            <x-button-href class="btn btn-info gap-2" :href="route('oficial.clients.show', $id)">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver a Usuarios
            </x-button-href>
        </x-content.card-header>

        <livewire:Oficial.Clients.OficialClientUsersCreateLivewire :id="$id" lazy />

    </x-content.section>

</x-app-layout>
