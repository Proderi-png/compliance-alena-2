<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section>

        {{-- Card header --}}
        <x-content.card-header title="{{ __('Actas de Reuniones') }}">
            <x-button-href class="btn btn-sm btn-primary" :href="route('metting-documents.create')">
                Nueva acta de reunión
            </x-button-href>
        </x-content.card-header>

        <livewire:metting-document.list-metting-documents />

    </x-content.section>

</x-app-layout>
