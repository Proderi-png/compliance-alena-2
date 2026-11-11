<x-app-layout>
    <x-message-success class="mb-4" />
    <x-message-error class="mb-4" />
    <x-content.section class="space-y-6">
        <h2 class="text-xl font-semibold">{{ __('Ajustes de soporte') }}</h2>
        <livewire:support.admin.settings />
        <livewire:support.admin.catalog-manager />
    </x-content.section>
</x-app-layout>
