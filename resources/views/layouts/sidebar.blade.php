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
        @canany(['service.requests','audit.request'])
            <li class="menu-title">
                <span>{{ __('Servicios') }}</span>
            </li>
            <li>
                <x-nav-link :href="route('ope.service-request.index')" :active="request()->routeIs('ope.service-request.*')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Solicitud de Debidas Diligencias') }}</span>
                </x-nav-link>
            </li>

        {{-- @canany(['service.requests'])
            <li class="menu-title mt-4">
                <span>{{ __('Reportes') }}</span>
            </li>

            <li>
                <x-nav-link :href="route('ope.statistics.duediligences')" :active="request()->routeIs('ope.statistics.duediligences')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Estadísticas') }}</span>
                </x-nav-link>
            </li>

            <li>
                <x-nav-link :href="route('ope.reports.generar')" :active="request()->routeIs('ope.reports.generar')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Generar Informes') }}</span>
                </x-nav-link>
            </li>
            @endcanany
            --}}
        @endcanany

        @can('admin')
            <li class="menu-title mt-4">
                <span>{{ __('Reportes') }}</span>
            </li>
            <li>
                <x-nav-link :href="route('ope.reports.generar')" :active="request()->routeIs('ope.reports.generar')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Generar Informes') }}</span>
                </x-nav-link>
            </li>
        @endcan

        @can('Oficial de Cumplimiento')
            <li class="menu-title">
                <span>{{ __('Operaciones') }}</span>
            </li>

            <li>
                <x-nav-link :href="route('ope.service-request.index')" :active="request()->routeIs('ope.service-request.*')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Debidas Diligencias') }}</span>
                </x-nav-link>
            </li>

            <li class="menu-title mt-4">
                <span>{{ __('Gestión') }}</span>
            </li>

            <li>
                <x-nav-link :href="route('oficial.clients.index')" :active="request()->routeIs('oficial.clients.*')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Mis Clientes') }}</span>
                </x-nav-link>
            </li>

            {{-- <li class="menu-title mt-4">
                <span>{{ __('Segmentacion') }}</span>
            </li> --}}

            {{-- <li>
                <x-nav-link :href="route('oficial.clients.segmentations')" :active="request()->routeIs('oficial.clients.segmentations*')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Mis Segmentaciones') }}</span>
                </x-nav-link>
            </li> --}}

        @endcan

        {{-- Ayuda: instructivo de Debidas Diligencias para clientes --}}
        @canany(['service.requests', 'audit.request', 'Oficial de Cumplimiento', 'admin'])
            <li class="menu-title mt-4">
                <span>{{ __('Ayuda') }}</span>
            </li>
            <li>
                <x-nav-link :href="route('help.guide.index')" :active="request()->routeIs('help.guide.*')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Instructivo') }}</span>
                </x-nav-link>
            </li>
        @endcanany

        {{-- Menú específico para rol Empleados --}}
        @can('empleados.actas.index')
                <li class="menu-title">
                    <span>{{ __('Actas') }}</span>
                </li>

                <li>
                    <x-nav-link :href="route('metting-documents.index')" :active="request()->routeIs('metting-documents.*')" class="flex gap-4">
                        <span class="flex-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                        <span class="flex-1">{{ __('Actas de Reunión') }}</span>
                    </x-nav-link>
                </li>
        @endcan

        @can('operador.service')
            <li class="menu-title">
                <span>{{ __('Operaciones') }}</span>
            </li>

            <li>
                <x-nav-link :href="route('operador.unattended')" :active="request()->routeIs('operador.unattended')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Solicitudes Pendientes') }}</span>
                </x-nav-link>
            </li>

            <li>
                <x-nav-link :href="route('operador.assigned')" :active="request()->routeIs('operador.assigned')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Solicitudes en Proceso') }}</span>
                </x-nav-link>
            </li>

            <li>
                <x-nav-link :href="route('operador.finished')" :active="request()->routeIs('operador.finished')" class="flex gap-4">
                    <span class="flex-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <span class="flex-1">{{ __('Solicitudes Finalizadas') }}</span>
                </x-nav-link>
            </li>
        @endcan

        @canany(['root', 'operador.service', 'management'])
            <li class="menu-title mt-4">
                <span>{{ __('Reportes') }}</span>
            </li>
            @canany(['root', 'management'])
                <li>
                    <x-nav-link :href="route('ope.statistics.general')" :active="request()->routeIs('ope.statistics.general')" class="flex gap-4">
                        <span class="flex-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                            </svg>
                        </span>
                        <span class="flex-1">{{ __('Estadísticas Generales') }}</span>
                    </x-nav-link>
                </li>
            @endcanany

            @can('operador.service')
                <li>
                    <x-nav-link :href="route('ope.statistics.duediligences')" :active="request()->routeIs('ope.statistics.duediligences')" class="flex gap-4">
                        <span class="flex-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </span>
                        <span class="flex-1">{{ __('Estadísticas DD') }}</span>
                    </x-nav-link>
                </li>
            @endcan

            @canany(['root', 'operador.service', 'contador', 'administrativo', 'management'])
                <li>
                    <x-nav-link :href="route('ope.reports.generar')" :active="request()->routeIs('ope.reports.generar')" class="flex gap-4">
                        <span class="flex-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                        <span class="flex-1">{{ __('Generar Informes') }}</span>
                    </x-nav-link>
                </li>
            @endcanany
        @endcanany

        @canany(['root', 'root.user.index'])
            <li class="menu-title mt-4">
                <span>{{ __('Configuración') }}</span>
            </li>

            @can('root.user.index')
                <li>
                    <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="flex gap-4">
                        <span class="flex-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </span>
                        <span class="flex-1">{{ __('Usuarios') }}</span>
                    </x-nav-link>
                </li>
            @endcan

          @can('operador.client.index')
                <li>
                    <x-nav-link :href="route('admin.clients.index')" :active="request()->routeIs('admin.clients.*')" class="flex gap-4">
                        <span class="flex-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </span>
                        <span class="flex-1">{{ __('Clientes') }}</span>
                    </x-nav-link>
                </li>
            @endcan

            {{-- @can('operador.provider.index')
                <li>
                    <x-nav-link :href="route('admin.suppliers.index')" :active="request()->routeIs('admin.suppliers.*')" class="flex gap-4">
                        <span class="flex-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </span>
                        <span class="flex-1">{{ __('Proveedores') }}</span>
                    </x-nav-link>
                </li>
            @endcan --}}

            @can('root')
                <li>
                    <x-nav-link :href="route('admin.roles.permissions')" :active="request()->routeIs('admin.roles.permissions')" class="flex gap-4">
                        <span class="flex-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        <span class="flex-1">{{ __('Roles y Permisos') }}</span>
                    </x-nav-link>
                </li>
            @endcan

            @can('root.counterparty_types.index')
                <li>
                    <x-nav-link :href="route('admin.counterparty-types.index')" :active="request()->routeIs('admin.counterparty-types.*')" class="flex gap-4">
                        <span class="flex-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                        <span class="flex-1">{{ __('Tipos de Contraparte') }}</span>
                    </x-nav-link>
                </li>
            @endcan
        @endcanany

        {{-- Soporte (tickets): módulo administrativo, al final del menú y compacto.
             Cliente: cualquier usuario autenticado. Equipo: según permisos support.* --}}
        <li class="mt-4 border-t border-gray-100 pt-3"
            x-data="{ open: {{ request()->routeIs('support.*') ? 'true' : 'false' }} }">
            <button type="button" x-on:click="open = !open" x-bind:aria-expanded="open.toString()"
                    class="flex w-full items-center justify-between px-3 py-1 text-xs font-semibold uppercase tracking-wide text-gray-400 hover:text-gray-600">
                <span>{{ __('Soporte') }}</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 transition-transform" x-bind:class="open ? 'rotate-180' : ''"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="open" x-cloak class="mt-1 space-y-0.5">
            <x-nav-link :href="route('support.client.index')" :active="request()->routeIs('support.client.*')" class="flex w-full gap-3 py-1 text-sm">
                <span class="flex-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </span>
                <span class="flex-1">{{ __('Mis tickets') }}</span>
            </x-nav-link>
            @canany(['support.agent', 'support.manage'])
            <x-nav-link :href="route('support.admin.dashboard')" :active="request()->routeIs('support.admin.dashboard', 'support.admin.unassigned', 'support.admin.mine', 'support.admin.all', 'support.admin.show')" class="flex w-full gap-3 py-1 text-sm">
                <span class="flex-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </span>
                <span class="flex-1">{{ __('Atención de tickets') }}</span>
            </x-nav-link>
            @endcanany
            @can('support.reports')
            <x-nav-link :href="route('support.admin.reports')" :active="request()->routeIs('support.admin.reports')" class="flex w-full gap-3 py-1 text-sm">
                <span class="flex-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </span>
                <span class="flex-1">{{ __('Reportes') }}</span>
            </x-nav-link>
            @endcan
            @can('support.settings')
            <x-nav-link :href="route('support.admin.settings')" :active="request()->routeIs('support.admin.settings')" class="flex w-full gap-3 py-1 text-sm">
                <span class="flex-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
                <span class="flex-1">{{ __('Configuración') }}</span>
            </x-nav-link>
            @endcan
            </div>
        </li>
    </ul>
</aside>
