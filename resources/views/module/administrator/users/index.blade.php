<x-app-layout>

    <x-message-success class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Card header --}}
        @can('users.create')
        <x-content.card-header title="{{ __('Nuevo Usuario') }}" class="justify-start">
            <x-button-href class="btn bg-green-500 hover:bg-green-700 focus:bg-green-700 active:bg-green-900 text-white font-bold gap-2" :href="route('administrator.users.create')">
                <x-heroicon-o-plus-circle class="h-6 w-6 text-white" />
                Nuevo Usuario
            </x-button-href>
        </x-content.card-header>
        @endcan


        <livewire:Module.Administrator.ListUserLivewire lazy>

    </x-content.section>

</x-app-layout>
