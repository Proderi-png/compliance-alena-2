<x-app-layout>
    <x-message-success class="mb-4" />
    <x-message-error class="mb-4" />
    <x-content.section class="space-y-6">
        <div class="rounded-box relative overflow-x-auto">
            <div class="stats shadow">
                <div class="stat">
                    <div class="stat-figure text-secondary">
                        <x-heroicon-o-check-circle class="h-8 w-8 text-green-500" />
                    </div>
                    <div class="stat-title">Solicitudes terminadas</div>
                    <div class="stat-value text-3xl">{{ $requestsMade }}</div>

                </div>

                <div class="stat">
                    <div class="stat-figure text-secondary">
                        <x-heroicon-o-x-circle class="h-8 w-8 text-red-500" />
                    </div>
                    <div class="stat-title">Solicitudes canceladas</div>
                    <div class="stat-value text-3xl">{{ $canceledRequests }}</div>

                </div>

            </div>
        </div>
        <livewire:Module.Operador.ListServiceRequestFinishedLivewire lazy>
    </x-content.section>
</x-app-layout>
