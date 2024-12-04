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
        @endcan

        @can('Oficial de Cumplimiento')
            <li>
                <x-nav-link :href="route('metting-documents.index')" :active="request()->routeIs('metting-documents.*')" class="flex gap-4">
                    <span class="flex-1">{{ __('Actas de Reunion') }}</span>
                </x-nav-link>
            </li>
        @endcan

        @can('operador.service')
            <x-nav-collapsible :title="'Operaciones'" :active="request()->routeIs('operador.*')">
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

        @can('contador')
            <x-nav-collapsible :title="'Contable'" :active="request()->routeIs('accountant.*')">
                <li>
                    <x-nav-link :href="route('accountant.unbilled')" :active="request()->routeIs('accountant.unbilled')" class="flex gap-4">
                        <span class="flex-1">{{ __('Sin Facturar') }}</span>
                    </x-nav-link>
                </li>
                <li>
                    <x-nav-link :href="route('accountant.billed')" :active="request()->routeIs('accountant.billed')" class="flex gap-4">
                        <span class="flex-1">{{ __('Facturados') }}</span>
                    </x-nav-link>
                </li>
            </x-nav-collapsible>
        @endcan

        @can('administrativo')
            <x-nav-collapsible :title="'Administrativo'" :active="request()->routeIs('administrative.*')">
                <li>
                    <x-nav-link :href="route('administrative.unbilled')" :active="request()->routeIs('administrative.unbilled')" class="flex gap-4">
                        <span class="flex-1">{{ __('Sin pagar') }}</span>
                    </x-nav-link>
                </li>
                <li>
                    <x-nav-link :href="route('administrative.accounted')" :active="request()->routeIs('administrative.accounted')" class="flex gap-4">
                        <span class="flex-1">{{ __('Contabilizado') }}</span>
                    </x-nav-link>
                </li>
                <li>
                    <x-nav-link :href="route('administrative.billed')" :active="request()->routeIs('administrative.billed')" class="flex gap-4">
                        <span class="flex-1">{{ __('Pagados') }}</span>
                    </x-nav-link>
                </li>
            </x-nav-collapsible>
        @endcan

        @canany(['root', 'operador.service', 'admin', 'management'])
            <x-nav-collapsible :title="'Estadisticas'" :active="request()->routeIs('ope.statistics.*')">
                @canany(['root', 'management'])
                    <li>
                        <x-nav-link :href="route('ope.statistics.general')" :active="request()->routeIs('ope.statistics.general')" class="flex gap-4">
                            <span class="flex-1">{{ __('General') }}</span>
                        </x-nav-link>
                    </li>
                @endcanany

                @can('operador.service')
                    <li>
                        <x-nav-link :href="route('ope.statistics.vetting')" :active="request()->routeIs('ope.statistics.vetting')" class="flex gap-4">
                            <span class="flex-1">{{ __('Vetting') }}</span>
                        </x-nav-link>
                    </li>
                    <li>
                        <x-nav-link :href="route('ope.statistics.duediligences')" :active="request()->routeIs('ope.statistics.duediligences')" class="flex gap-4">
                            <span class="flex-1">{{ __('Debida Diligencias') }}</span>
                        </x-nav-link>
                    </li>
                    <li>
                        <x-nav-link :href="route('ope.statistics.visit')" :active="request()->routeIs('ope.statistics.visit')" class="flex gap-4">
                            <span class="flex-1">{{ __('visitas domiciliarias') }}</span>
                        </x-nav-link>
                    </li>
                    <li>
                        <x-nav-link :href="route('ope.statistics.polygraphy')" :active="request()->routeIs('ope.statistics.polygraphy')" class="flex gap-4">
                            <span class="flex-1">{{ __('poligrafias') }}</span>
                        </x-nav-link>
                    </li>
                    <li>
                        <x-nav-link :href="route('ope.statistics.study')" :active="request()->routeIs('ope.statistics.study')" class="flex gap-4">
                            <span class="flex-1">{{ __('estudio de confiabilidad') }}</span>
                        </x-nav-link>
                    </li>
                    <li>
                        <x-nav-link :href="route('ope.statistics.analisis')" :active="request()->routeIs('ope.statistics.analisis')" class="flex gap-4">
                            <span class="flex-1">{{ __('analsis financiero') }}</span>
                        </x-nav-link>
                    </li>
                    <li>
                        <x-nav-link :href="route('ope.statistics.investigations')" :active="request()->routeIs('ope.statistics.investigations')" class="flex gap-4">
                            <span class="flex-1">{{ __('investigaciones') }}</span>
                        </x-nav-link>
                    </li>
                @endcan

                @can('admin')
                    <li>
                        <x-nav-link :href="route('ope.statistics.admin')" :active="request()->routeIs('ope.statistics.admin')" class="flex gap-4">
                            <span class="flex-1">{{ __('Cliente') }}</span>
                        </x-nav-link>
                    </li>
                @endcan
            </x-nav-collapsible>
        @endcanany

        @can('Oficial de Cumplimiento')
        <x-nav-collapsible :title="'Estadisticas'" :active="request()->routeIs('ope.statistics.*')">
            <li>
                <x-nav-link :href="route('ope.statistics.duediligences')" :active="request()->routeIs('ope.statistics.duediligences')" class="flex gap-4">
                    <span class="flex-1">{{ __('Debida Diligencias') }}</span>
                </x-nav-link>
            </li>
        </x-nav-collapsible>
        @endcan

        @canany(['root', 'operador.service', 'contador', 'administrativo', 'admin', 'management'])
            <x-nav-collapsible :title="'Informes'" :active="request()->routeIs('ope.reports.*')">
                <li>
                    @canany(['root', 'management'])
                        <x-nav-link :href="route('ope.reports.general')" :active="request()->routeIs('ope.reports.general')" class="flex gap-4">
                            <span class="flex-1">{{ __('General') }}</span>
                        </x-nav-link>
                    @endcanany

                    @can('operador.service')
                        <x-nav-link :href="route('ope.reports.generar')" :active="request()->routeIs('ope.reports.generar')" class="flex gap-4">
                            <span class="flex-1">{{ __('Generar') }}</span>
                        </x-nav-link>
                    @endcan

                    @can('contador')
                        <x-nav-link :href="route('ope.reports.accountant')" :active="request()->routeIs('ope.reports.accountant')" class="flex gap-4">
                            <span class="flex-1">{{ __('Generar') }}</span>
                        </x-nav-link>
                    @endcan

                    @can('administrativo')
                        <x-nav-link :href="route('ope.reports.administrative')" :active="request()->routeIs('ope.reports.administrative')" class="flex gap-4">
                            <span class="flex-1">{{ __('Generar') }}</span>
                        </x-nav-link>
                    @endcan

                    @can('admin')
                        <x-nav-link :href="route('ope.reports.generar')" :active="request()->routeIs('ope.reports.generar')" class="flex gap-4">
                            <span class="flex-1">{{ __('Generar') }}</span>
                        </x-nav-link>
                    @endcan
                </li>
            </x-nav-collapsible>
        @endcanany

        @can('admin')
            <x-nav-collapsible :title="'Configuración'" :active="request()->routeIs('administrator.*')">
                @can('users.index')
                    <li>
                        <x-nav-link :href="route('administrator.users.index')" :active="request()->routeIs('administrator.users.*')" class="flex gap-4">
                            <span class="flex-1">{{ __('Usuarios') }}</span>
                        </x-nav-link>
                    </li>
                @endcan
            </x-nav-collapsible>
        @endcan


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
            </x-nav-collapsible>
        @endcanany
    </ul>
</aside>
