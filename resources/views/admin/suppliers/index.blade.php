<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Card header --}}
        @can('operador.provider.create')
            <x-content.card-header title="{{ __('Nuevo Proveedor') }}" class="justify-start">
                <x-button-href class="btn bg-green-500 hover:bg-green-700 focus:bg-green-700 active:bg-green-900 text-white font-bold gap-2" :href="route('admin.suppliers.create')">
                    <x-heroicon-o-plus-circle class="h-6 w-6 text-white" />
                    Nuevo Proveedor
                </x-button-href>
            </x-content.card-header>
        @endcan

        <livewire:Admin.Suppliers.SuppliersLivewire lazy/>

    </x-content.section>

</x-app-layout>
