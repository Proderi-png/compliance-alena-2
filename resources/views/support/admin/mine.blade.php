<x-app-layout>
    <x-message-success class="mb-4" />
    <x-message-error class="mb-4" />
    <x-content.section class="space-y-6">
        <h2 class="text-xl font-semibold">{{ __('Mis tickets') }}</h2>
        <livewire:support.admin.ticket-inbox mode="mine" />
    </x-content.section>
</x-app-layout>
