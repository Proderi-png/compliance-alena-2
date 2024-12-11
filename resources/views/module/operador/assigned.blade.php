<x-app-layout>
    <x-message-success class="mb-4" />
    <x-message-error class="mb-4" />
    <x-content.section class="space-y-6">
        <div class="rounded-box relative overflow-x-auto">
            <div class="stats shadow">

                <div class="stat">
                    <div class="stat-figure text-secondary">
                        <x-heroicon-o-clock class="h-8 w-8 text-yellow-500" />
                    </div>
                    <div class="stat-title">Solicitudes en proceso</div>
                    <div class="stat-value text-3xl">{{ $requestsInProcess }}</div>
                </div>

                <div class="stat">
                    <div class="stat-figure text-secondary">
                        <x-heroicon-o-clock class="h-8 w-8 text-yellow-500" />
                    </div>
                    <div class="stat-title">Debida Diligencia Intensificada</div>
                    <div class="stat-value text-3xl">{{ $requestsdbi }}</div>
                </div>
            </div>
        </div>
        <livewire:Module.Operador.ListServiceRequestAssignedLivewire lazy>
    </x-content.section>
</x-app-layout>
