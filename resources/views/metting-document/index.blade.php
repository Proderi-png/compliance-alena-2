<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Header Card --}}
        <div class="card bg-gradient-to-r from-purple-500 to-pink-500 text-primary-content shadow-xl">
            <div class="card-body">
                <div class="flex items-center gap-4">
                    <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h2 class="card-title text-3xl font-bold mb-2">
                            {{ __('Actas de Reuniones') }}
                        </h2>
                        <p class="text-base-content text-opacity-90">
                            Gestiona y crea actas de reuniones. Envía documentos para firma digital y mantén un registro completo de todas las reuniones.
                        </p>
                    </div>
                    <div>
                        <x-button-href class="btn btn-success btn-lg gap-2" :href="route('metting-documents.create')">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Nueva Acta de Reunión
                        </x-button-href>
                    </div>
                </div>
            </div>
        </div>

        <livewire:metting-document.list-metting-documents />

    </x-content.section>

</x-app-layout>
