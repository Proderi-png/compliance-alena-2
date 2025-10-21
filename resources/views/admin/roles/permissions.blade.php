<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Card header --}}
        <x-content.card-header title="{{ __('Gestión de Roles y Permisos') }}" class="justify-start">
            <div class="text-sm text-gray-600">
                Asigna permisos a tus roles existentes
            </div>
        </x-content.card-header>

        <livewire:Admin.Roles.RolePermissionsLivewire lazy />

    </x-content.section>

</x-app-layout>
