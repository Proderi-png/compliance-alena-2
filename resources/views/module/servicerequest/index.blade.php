<x-app-layout>
    <x-message-success class="mb-4" />
    <x-message-error class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Card header --}}
        <x-content.card-header title="{{ __('') }}" class="justify-start">
            <div class="rounded-box relative overflow-x-auto">
                <div class="stats shadow">
                    <div class="stat">
                        <div class="stat-figure text-secondary">
                            <x-heroicon-o-information-circle class="h-8 w-8" />
                        </div>
                        <div class="stat-title">Total solicitudes</div>
                        <div class="stat-value text-3xl">{{ $totalRequests }}</div>
                    </div>
                </div>
            </div>
            <x-button-href
                class="btn bg-green-500 hover:bg-green-700 focus:bg-green-700 active:bg-green-900 text-white font-bold gap-2"
                :href="route('ope.service-request.create')">
                <x-heroicon-o-plus-circle class="h-6 w-6 text-white" />
                Nueva solicitud de servicio
            </x-button-href>
        </x-content.card-header>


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
