<x-app-layout>
    <x-message-success class="mb-4" />
    <x-message-error class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Card header con gradiente --}}
        <div class="card bg-base-100 text-base-content shadow-xl">
            <div class="card-body">
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
                    {{-- Título y estadística destacada --}}
                    <div class="flex items-center gap-6">
                        <div class="bg-base-100/20 backdrop-blur-sm rounded-2xl p-4">
                            <x-heroicon-o-document-text class="h-12 w-12" />
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold mb-2">Solicitudes de Servicio</h2>
                            <p class="opacity-80 text-sm">Crea, gestiona y da seguimiento a tus solicitudes de Debida Diligencia para verificación de candidatos</p>
                            <div class="flex items-center gap-3 mt-3">
                                <div class="badge badge-lg bg-base-100/30 backdrop-blur-sm border-base-100/50 font-semibold p-4">
                                    <x-heroicon-o-information-circle class="h-4 w-4 mr-1" />
                                    Total: {{ $totalRequests }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Botones de acción --}}
                    <div class="flex flex-wrap items-center gap-3">
                        <x-button-href
                            class="btn btn-lg btn-outline gap-2 font-bold"
                            :href="route('help.guide.index')">
                            <x-heroicon-o-question-mark-circle class="h-6 w-6" />
                            Ver instructivo
                        </x-button-href>
                    @cannot('audit.request')
                        <x-button-href
                            class="btn btn-lg btn-accent shadow-lg hover:shadow-xl transition-all duration-300 gap-2 font-bold"
                            :href="route('ope.service-request.create')">
                            <x-heroicon-o-plus-circle class="h-6 w-6" />
                            Nueva Solicitud
                        </x-button-href>
                    @endcannot
                    </div>
                </div>
            </div>
        </div>


        <div class="rounded-box relative overflow-x-auto">
            <div class="stats shadow">

                <div class="stat">
                    <div class="stat-figure text-secondary">
                        <x-heroicon-o-clipboard class="h-8 w-8 text-gray-500" />
                    </div>
                    <div class="stat-title">Solicitudes pendientes</div>
                    <div class="stat-value text-3xl">{{ $awaitingRequests }}</div>

                </div>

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
                    <div class="stat-title">Solicitudes Rechazadas</div>
                    <div class="stat-value text-3xl">{{ $requestsRech }}</div>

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

        <livewire:Module.ServiceRequest.ListServiceRequestLivewire lazy />

    </x-content.section>

</x-app-layout>
