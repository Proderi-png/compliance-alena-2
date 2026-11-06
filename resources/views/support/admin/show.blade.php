<x-app-layout>
    <x-message-success class="mb-4" />
    <x-message-error class="mb-4" />
    <x-content.section class="space-y-6">
        {{-- Contenedor provisional: el bloque que construye esta pantalla lo reemplaza por su componente. --}}
        <div class="rounded-lg bg-white p-6 shadow">
            <h2 class="text-xl font-semibold">{{ __('Ticket de soporte') }} {{ $ticket->code }}</h2>
            <p class="mt-2 text-sm text-gray-600">Esta pantalla estará disponible pronto.</p>
        </div>
    </x-content.section>
</x-app-layout>
