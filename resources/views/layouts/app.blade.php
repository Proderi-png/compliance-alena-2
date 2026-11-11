<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="emerald">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Styles -->
        @livewireStyles
        @filamentStyles
        @vite(['resources/css/app.css'])

    </head>

        <body class="font-sans antialiased bg-gray-100">

            <div class="drawer drawer-mobile lg:drawer-open">
                <input id="my-drawer-3" type="checkbox" class="drawer-toggle">
                <div class="drawer-content flex flex-col">
                    <!-- Navbar -->
                    @auth
                        @can('Oficial de Cumplimiento')
                            @php
                                if (!session('active_company_id')) {
                                    $assignedCompanies = Auth::user()->companies;
                                    $defaultCompany = $assignedCompanies->firstWhere('id', Auth::user()->company_id)
                                                    ?? $assignedCompanies->first();
                                    session(['active_company_id' => $defaultCompany?->id ?? Auth::user()->company_id]);
                                }
                            @endphp
                        @endcan
                    @endauth
                    @include('layouts.navbar-app')
                    <!-- Content main -->
                    <main class="px-4 md:px-6 lg:px-8 py-4 md:py-6 lg:py-8">
                        <!-- Breadcrumbs in device -->
                        <div class="w-full max-w-sm lg:hidden pb-4">
                            {{-- {{ Breadcrumbs::render() }} --}}
                        </div>
                        <!-- Slot main -->
                        {{ $slot }}
                    </main>
                </div>
                <div class="drawer-side">
                    <label for="my-drawer-3" aria-label="close sidebar" class="drawer-overlay"></label>
                    <!-- Sidebar -->
                    @include('layouts.sidebar')
                </div>
            </div>


        @stack('modals')
        @stack('script')

        <!-- Toast Notifications Component -->
        <x-toast-notification />

        {{-- Contenedor de notificaciones de Filament (Notification::make()->send()) --}}
        @livewire('notifications')

        {{-- Botón flotante de soporte (todo usuario autenticado) --}}
        <x-support.floating-button />

        @filamentScripts
        @livewireScripts

        @livewireChartsScripts
        <!-- Scripts -->
        @vite(['resources/js/app.js'])
        <script>
            function handleCompanyChange(select) {
                const companyId = select.value;
                window.location.href = `/operaciones/set-company/${companyId}`; // Redirige al usuario
            }
        </script>
        <script src="https://kit.fontawesome.com/049e213d27.js" crossorigin="anonymous"></script>
    </body>
</html>
