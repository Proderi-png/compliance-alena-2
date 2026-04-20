<x-app-layout>
    <!-- Success message -->
    <x-message-success />

    <div class="grid grid-cols-1 gap-6">
        <!-- Sección de Bienvenida - Pequeña -->
        <div class="col-span-full grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="card bg-base-100 shadow">
                <div class="card-body">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="avatar online placeholder">
                                <div class="bg-base-content text-neutral-content w-12 rounded-full">
                                    <span class="text-lg">
                                        {{ Str::substr(Auth::user()->name, 0, 1) . Str::substr(Auth::user()->lastname, 0, 1) }}
                                    </span>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-semibold">Bienvenido, {{ Auth::user()->name . ' ' . Auth::user()->lastname }}</h3>
                                <p class="text-sm text-base-content/70">
                                    <b>Empresa:</b> {{ Auth::user()->company->name ?? 'Sin empresa' }}
                                </p>
                                <p class="text-sm text-base-content/70">
                                    <b>Roles:</b>
                                    @foreach (Auth::user()->roles as $role)
                                        <span class="badge badge-sm badge-neutral">{{ $role->name }}</span>
                                    @endforeach
                                </p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                    this.closest('form').submit();"
                                class="link link-hover text-sm">Cerrar sesión</a>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Total de Solicitudes -->
            <div class="card bg-base-100 shadow">
                <div class="card-body">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-base-content/70 text-sm">Total de Solicitudes</p>
                            <h3 class="text-3xl font-bold">{{ $totalRequests }}</h3>
                        </div>
                        <x-heroicon-o-document-text class="h-8 w-8 text-gray-400" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjetas de Solicitudes Pendientes y En Proceso -->
        <div class="col-span-full grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Tarjeta: Solicitudes Pendientes -->
            <div class="card bg-base-100 shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="card-body">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-base-content/70 text-sm font-semibold">Solicitudes Pendientes</p>
                            <h2 class="card-title text-5xl font-bold text-orange-600">{{ $pendingRequests }}</h2>
                        </div>
                        <div class="bg-orange-100 p-4 rounded-full">
                            <x-heroicon-o-inbox-stack class="h-10 w-10 text-orange-500" />
                        </div>
                    </div>
                    <div class="divider my-2"></div>
                    <div class="card-actions justify-end">
                        @if($isOperador)
                            <a href="{{ route('operador.unattended') }}" class="btn btn-sm btn-warning gap-2">
                                <x-heroicon-o-arrow-right class="h-4 w-4" />
                                Ver
                            </a>
                        @else
                            <a href="{{ route('ope.service-request.index') }}" class="btn btn-sm btn-warning gap-2">
                                <x-heroicon-o-arrow-right class="h-4 w-4" />
                                Ver
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tarjeta: Solicitudes En Proceso -->
            <div class="card bg-base-100 shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="card-body">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-base-content/70 text-sm font-semibold">Solicitudes en Proceso</p>
                            <h2 class="card-title text-5xl font-bold text-blue-600">{{ $inProcessRequests }}</h2>
                        </div>
                        <div class="bg-blue-100 p-4 rounded-full">
                            <x-heroicon-o-clock class="h-10 w-10 text-blue-500" />
                        </div>
                    </div>
                    <div class="divider my-2"></div>
                    <div class="card-actions justify-end">
                        @if($isOperador)
                            <a href="{{ route('operador.assigned') }}" class="btn btn-sm btn-info gap-2">
                                <x-heroicon-o-arrow-right class="h-4 w-4" />
                                Ver
                            </a>
                        @else
                            <a href="{{ route('ope.service-request.index') }}" class="btn btn-sm btn-info gap-2">
                                <x-heroicon-o-arrow-right class="h-4 w-4" />
                                Ver
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjetas Adicionales de Estadísticas -->
        <div class="col-span-full">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Solicitudes Completadas -->
                <div class="card bg-base-100 shadow">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-base-content/70 text-sm">Solicitudes Completadas</p>
                                <h3 class="text-3xl font-bold text-green-600">{{ $completedRequests }}</h3>
                            </div>
                            <x-heroicon-o-check-circle class="h-8 w-8 text-green-400" />
                        </div>
                    </div>
                </div>

                <!-- Intensificadas -->
                <div class="card bg-base-100 shadow">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-base-content/70 text-sm">DD Intensificadas</p>
                                <h3 class="text-3xl font-bold text-yellow-600">{{ $intensifiedRequests }}</h3>
                            </div>
                            <x-heroicon-o-exclamation-triangle class="h-8 w-8 text-yellow-400" />
                        </div>
                    </div>
                </div>

                <!-- Rechazadas -->
                <div class="card bg-base-100 shadow">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-base-content/70 text-sm">Solicitudes Rechazadas</p>
                                <h3 class="text-3xl font-bold text-red-600">{{ $rejectedRequests }}</h3>
                            </div>
                            <x-heroicon-o-x-circle class="h-8 w-8 text-red-400" />
                        </div>
                    </div>
                </div>
                <!-- Canceladas -->
                 <div class="card bg-base-100 shadow">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-base-content/70 text-sm">Solicitudes Canceladas</p>
                                <h3 class="text-3xl font-bold text-red-600">{{ $canceledRequests }}</h3>
                            </div>
                            <x-heroicon-o-x-circle class="h-8 w-8 text-red-400" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
