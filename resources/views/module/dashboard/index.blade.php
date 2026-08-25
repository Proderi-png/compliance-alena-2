<x-app-layout>
    {{-- @if ($showSecurityPopup)
        <x-security-alert-popup
            :auto-close-duration="5000"
            title="Consejo de seguridad"
            subtitle="Protege tu cuenta con hábitos simples"
            :link-href="route('profile.index')"
            link-text="Ir al perfil"
            timer-label="El mensaje se cerrará en"
        >
            <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-lg border border-blue-100 hover:border-blue-200 transition-colors">
                <svg class="h-5 w-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                </svg>
                <div class="flex-1">
                    <p class="font-semibold text-gray-900 text-sm">Revisa tu contraseña con regularidad</p>
                    <p class="text-gray-600 text-xs mt-1">
                        Si no la has cambiado recientemente, hazlo desde tu perfil para mantener tu cuenta protegida.
                    </p>
                </div>
            </div>

            <div class="flex items-start space-x-3 p-3 bg-green-50 rounded-lg border border-green-100 hover:border-green-200 transition-colors">
                <svg class="h-5 w-5 text-green-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707a1 1 0 00-1.414-1.414L9 11.172 7.707 9.879a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <div class="flex-1">
                    <p class="font-semibold text-gray-900 text-sm">Actualiza tus datos desde el perfil</p>
                    <p class="text-gray-600 text-xs mt-1">
                        <a href="{{ route('profile.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold underline">Abre tu perfil</a>
                        para revisar y actualizar tu información de acceso.
                    </p>
                </div>
            </div>
        </x-security-alert-popup>
    @endif --}}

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
                                {{-- <p class="text-sm text-base-content/90">
                                    <b>Empresa:</b> {{ Auth::user()->company->name ?? 'Sin empresa' }}
                                </p> --}}
                                <p class="text-sm text-base-content/90">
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
                            <p class="text-base-content/90 text-sm">Total de Solicitudes</p>
                            <h3 class="text-3xl font-bold">{{ $totalRequests }}</h3>
                        </div>
                        <x-heroicon-o-document-text class="h-8 w-8 text-gray-600" />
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
                            <p class="text-base-content/90 text-sm font-semibold">Solicitudes Pendientes</p>
                            <h2 class="card-title text-5xl font-bold">{{ $pendingRequests }}</h2>
                        </div>
                        <div class="p-4 rounded-full">
                            <x-heroicon-o-inbox-stack class="h-10 w-10 text-gray-600" />
                        </div>
                    </div>
                    <div class="divider my-2"></div>
                    <div class="card-actions justify-end">
                        @if($isOperador)
                            <a href="{{ route('operador.unattended') }}" class="btn btn-sm btn-success gap-2">
                                <x-heroicon-o-arrow-right class="h-4 w-4" />
                                Ver
                            </a>
                        @else
                            <a href="{{ route('ope.service-request.index') }}" class="btn btn-sm btn-success gap-2">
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
                            <p class="text-base-content/90 text-sm font-semibold">Solicitudes en Proceso</p>
                            <h2 class="card-title text-5xl font-bold">{{ $inProcessRequests }}</h2>
                        </div>
                        <div class="p-4 rounded-full">
                            <x-heroicon-o-clock class="h-10 w-10 text-gray-600" />
                        </div>
                    </div>
                    <div class="divider my-2"></div>
                    <div class="card-actions justify-end">
                        @if($isOperador)
                            <a href="{{ route('operador.assigned') }}" class="btn btn-sm btn-success gap-2">
                                <x-heroicon-o-arrow-right class="h-4 w-4" />
                                Ver
                            </a>
                        @else
                            <a href="{{ route('ope.service-request.index') }}" class="btn btn-sm btn-success gap-2">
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
                                <p class="text-base-content/90 text-sm">Solicitudes Completadas</p>
                                <h3 class="text-3xl font-bold">{{ $completedRequests }}</h3>
                            </div>
                            <x-heroicon-o-check-circle class="h-8 w-8 text-gray-600" />
                        </div>
                    </div>
                </div>

                <!-- Intensificadas -->
                <div class="card bg-base-100 shadow">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-base-content/90 text-sm">DD Intensificadas</p>
                                <h3 class="text-3xl font-bold">{{ $intensifiedRequests }}</h3>
                            </div>
                            <x-heroicon-o-exclamation-triangle class="h-8 w-8 text-gray-600" />
                        </div>
                    </div>
                </div>

                <!-- Rechazadas -->
                <div class="card bg-base-100 shadow">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-base-content/90 text-sm">Solicitudes Rechazadas</p>
                                <h3 class="text-3xl font-bold">{{ $rejectedRequests }}</h3>
                            </div>
                            <x-heroicon-o-x-circle class="h-8 w-8 text-gray-600" />
                        </div>
                    </div>
                </div>
                <!-- Canceladas -->
                 <div class="card bg-base-100 shadow">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-base-content/90 text-sm">Solicitudes Canceladas</p>
                                <h3 class="text-3xl font-bold">{{ $canceledRequests }}</h3>
                            </div>
                            <x-heroicon-o-x-circle class="h-8 w-8 text-gray-600" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
