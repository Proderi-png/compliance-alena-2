<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Card header --}}
        <x-content.card-header title="{{ __('Mis Clientes Asignados') }}" class="justify-start">
            <div class="text-sm text-gray-600">
                Aquí encontrarás todos los clientes que tienes asignados como Oficial de Cumplimiento.
                Puedes crear usuarios para cada uno de ellos.
            </div>
        </x-content.card-header>

        <livewire:Oficial.Clients.OficialClientsLivewire lazy />

    </x-content.section>

</x-app-layout>
