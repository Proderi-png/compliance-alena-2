<x-app-layout>
    <x-message-success class="mb-4" />
    <x-message-error class="mb-4" />
    <x-content.section class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">{{ __('Mis tickets de soporte') }}</h2>
            <a href="{{ route('support.client.create') }}"
               class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                {{ __('Nuevo ticket') }}
            </a>
        </div>
        <livewire:support.client.ticket-list />
    </x-content.section>
</x-app-layout>
