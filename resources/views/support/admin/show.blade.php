<x-app-layout>
    <x-message-success class="mb-4" />
    <x-message-error class="mb-4" />
    <x-content.section class="space-y-6">
        <x-support.team-nav :ticket="$ticket" />
        <livewire:support.admin.ticket-detail :ticket="$ticket" />
    </x-content.section>
</x-app-layout>
