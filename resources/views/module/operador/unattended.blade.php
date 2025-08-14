<x-app-layout>
    <x-message-success class="mb-4" />
    <x-message-error class="mb-4" />
    <x-content.section class="space-y-6">
        <div class="rounded-box relative overflow-x-auto">
            <div class="stats shadow">
                <div class="stat">
                    <div class="stat-figure text-secondary">
                        <x-heroicon-o-clipboard class="h-8 w-8 text-blue-500" />
                    </div>
                    <div class="stat-title">Solicitudes Pendientes</div>
                    <div class="stat-value text-3xl">{{ $awaitingRequests }}</div>
                </div>

                <div class="stat">
                    <div class="stat-figure text-secondary">
                        <x-heroicon-o-clock class="h-8 w-8 text-red-500" />
                    </div>
                    <div class="stat-title">Solicitudes Rechazadas</div>
                    <div class="stat-value text-3xl">{{ $requestsRech }}</div>
                </div>

                <div class="stat">
                    <div class="stat-figure text-secondary">
                        <x-heroicon-o-clock class="h-8 w-8 text-red-500" />
                    </div>
                    <div class="stat-title">Solicitudes Canceladas</div>
                    <div class="stat-value text-3xl">{{ $canceledRequests }}</div>
                </div>
            </div>
        </div>
        <livewire:Module.Operador.ListServiceRequestUnattendedLivewire lazy>
    </x-content.section>


</x-app-layout>
