<aside class="bg-white min-h-full w-60 border-r">
    <div class="border-b z-20 backdrop-blur sticky top-0 items-center gap-2 px-4 py-2 hidden lg:flex ">
        <a href="/dashboard" aria-current="page" aria-label="Homepage" class="flex-0 btn btn-ghost px-2">
            <x-application-logo class="block h-10 w-auto fill-current text-gray-600" />
        </a>
        <div class="font-mono font-medium text-xs text-opacity-50">
            Compliance
        </div>
    </div>

    <div class="h-4"></div>

    <ul class="menu menu-compact flex flex-col p-0 px-4">
        <li>
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="flex gap-4 items-center">
                <span class="flex-none">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                </span>
                <span class="flex-1">Dashboard</span>
            </x-nav-link>
        </li>
    </ul>

    <ul class="menu menu-compact flex flex-col p-0 px-4">
        <li></li>

        {{-- Enlaces de micro-servicios --}}
        @can('service.requests')
            <li class="menu-title">
                <span>{{ __('Servicios') }}</span>
            </li>
            {{-- Prevención de riesgos de TH --}}

            <li>
                <x-nav-link :href="route('ope.service-request.index')" :active="request()->routeIs('ope.service-request.*')" class="flex gap-4">
                    <span class="flex-1">{{ __('Solicitud de Debidas Diligencias') }}</span>
                </x-nav-link>
            </li>
            <x-nav-collapsible :title="'Estadisticas'" :active="request()->routeIs('ope.statistics.*')">
                <li>
                    <x-nav-link :href="route('ope.statistics.duediligences')" :active="request()->routeIs('ope.statistics.duediligences')" class="flex gap-4">
                        <span class="flex-1">{{ __('Debida Diligencias') }}</span>
                    </x-nav-link>
                </li>
            </x-nav-collapsible>
            <x-nav-collapsible :title="'Informes'" :active="request()->routeIs('ope.reports.*')">
                <li>
                    <x-nav-link :href="route('ope.reports.generar')" :active="request()->routeIs('ope.reports.generar')" class="flex gap-4">
                        <span class="flex-1">{{ __('Generar') }}</span>
                    </x-nav-link>
                </li>
            </x-nav-collapsible>
        @endcan

        @can('Oficial de Cumplimiento')
            <li class="menu-title">
                <span>{{ __('Operaciones') }}</span>
            </li>
            
            <li>
                <x-nav-link :href="route('ope.service-request.index')" :active="request()->routeIs('ope.service-request.*')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Debidas Diligencias') }}</span>
                </x-nav-link>
            </li>
            
            <li>
                <x-nav-link :href="route('metting-documents.index')" :active="request()->routeIs('metting-documents.*')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Actas de Reunión') }}</span>
                </x-nav-link>
            </li>

            <li class="menu-title mt-4">
                <span>{{ __('Gestión') }}</span>
            </li>

            <li>
                <x-nav-link :href="route('oficial.clients.index')" :active="request()->routeIs('oficial.clients.*')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Mis Clientes') }}</span>
                </x-nav-link>
            </li>

            <li class="menu-title mt-4">
                <span>{{ __('Reportes') }}</span>
            </li>

            <li>
                <x-nav-link :href="route('ope.statistics.duediligences')" :active="request()->routeIs('ope.statistics.duediligences')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Estadísticas') }}</span>
                </x-nav-link>
            </li>

            <li>
                <x-nav-link :href="route('ope.reports.generar')" :active="request()->routeIs('ope.reports.generar')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Generar Informes') }}</span>
                </x-nav-link>
            </li>
        @endcan

            
        @can('operador.service')
            <li class="menu-title">
                <span>{{ __('Operaciones') }}</span>
            </li>
            
            <x-nav-collapsible :title="'Debidas Diligencias'" :active="request()->routeIs('operador.*')">
                <li>
                    <x-nav-link :href="route('operador.unattended')" :active="request()->routeIs('operador.unattended')" class="flex gap-4">
                        <span class="flex-1">{{ __('Solicitudes pendientes') }}</span>
                    </x-nav-link>
                </li>
                <li>
                    <x-nav-link :href="route('operador.assigned')" :active="request()->routeIs('operador.assigned')" class="flex gap-4">
                        <span class="flex-1">{{ __('Solicitudes en proceso') }}</span>
                    </x-nav-link>
                </li>
                <li>
                    <x-nav-link :href="route('operador.finished')" :active="request()->routeIs('operador.finished')" class="flex gap-4">
                        <span class="flex-1">{{ __('Solicitudes finalizadas') }}</span>
                    </x-nav-link>
                </li>
            </x-nav-collapsible>
        @endcan

        @canany(['root', 'operador.service', 'management'])
            <li class="menu-title">
                <span>{{ __('Reportes') }}</span>
            </li>
            
            <x-nav-collapsible :title="'Estadísticas'" :active="request()->routeIs('ope.statistics.*')">
                @canany(['root', 'management'])
                    <li>
                        <x-nav-link :href="route('ope.statistics.general')" :active="request()->routeIs('ope.statistics.general')" class="flex gap-4">
                            <span class="flex-1">{{ __('General') }}</span>
                        </x-nav-link>
                    </li>
                @endcanany

                @can('operador.service')
                    <li>
                        <x-nav-link :href="route('ope.statistics.duediligences')" :active="request()->routeIs('ope.statistics.duediligences')" class="flex gap-4">
                            <span class="flex-1">{{ __('Debidas Diligencias') }}</span>
                        </x-nav-link>
                    </li>
                @endcan
            </x-nav-collapsible>
        @endcanany


        @canany(['root', 'operador.service', 'contador', 'administrativo', 'management'])
            <x-nav-collapsible :title="'Informes'" :active="request()->routeIs('ope.reports.*')">
                <li>

                    @can('operador.service')
                        <x-nav-link :href="route('ope.reports.generar')" :active="request()->routeIs('ope.reports.generar')" class="flex gap-4">
                            <span class="flex-1">{{ __('Generar') }}</span>
                        </x-nav-link>
                    @endcan
                </li>
            </x-nav-collapsible>
        @endcanany

        {{-- @can('admin')
            <x-nav-collapsible :title="'Configuración'" :active="request()->routeIs('administrator.*')">
                @can('users.index')
                    <li>
                        <x-nav-link :href="route('administrator.users.index')" :active="request()->routeIs('administrator.users.*')" class="flex gap-4">
                            <span class="flex-1">{{ __('Usuarios') }}</span>
                        </x-nav-link>
                    </li>
                @endcan
            </x-nav-collapsible>
        @endcan --}}

        @canany(['root', 'root.user.index', 'operador.provider.index', 'operador.client.index'])
            <x-nav-collapsible :title="'Configuración'" :active="request()->routeIs('admin.*')">
                @can('root.user.index')
                    <li>
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="flex gap-4">
                            <span class="flex-1">{{ __('Usuarios') }}</span>
                        </x-nav-link>
                    </li>
                @endcan
                @can('operador.client.index')
                    <li>
                        <x-nav-link :href="route('admin.clients.index')" :active="request()->routeIs('admin.clients.*')" class="flex gap-4">
                            <span class="flex-1">{{ __('Clientes') }}</span>
                        </x-nav-link>
                    </li>
                @endcan

                @can('operador.provider.index')
                    <li>
                        <x-nav-link :href="route('admin.suppliers.index')" :active="request()->routeIs('admin.suppliers.*')" class="flex gap-4">
                            <span class="flex-1">{{ __('proveedores') }}</span>
                        </x-nav-link>
                    </li>
                @endcan

                @can('root')
                    <li>
                        <x-nav-link :href="route('admin.roles.permissions')" :active="request()->routeIs('admin.roles.permissions')" class="flex gap-4">
                            <span class="flex-1">{{ __('Roles y Permisos') }}</span>
                        </x-nav-link>
                    </li>
                @endcan
            </x-nav-collapsible>
        @endcanany
    </ul>
</aside>
