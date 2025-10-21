<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section class="space-y-6">

        {{-- Header Card --}}
        <div class="card bg-gradient-to-r from-emerald-500 to-teal-600 text-primary-content shadow-xl">
            <div class="card-body">
                <div class="flex items-center gap-4">
                    <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h2 class="card-title text-3xl font-bold mb-2">
                            {{ __('Gestión de Usuarios') }}
                        </h2>
                        <p class="text-base-content text-opacity-90">
                            Administra todos los usuarios del sistema. Crea nuevos usuarios, asigna roles y gestiona permisos de acceso.
                        </p>
                    </div>
                    @can('root.user.create')
                        <div>
                            <x-button-href class="btn btn-success btn-lg gap-2" :href="route('admin.users.create')">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                </svg>
                                Nuevo Usuario
                            </x-button-href>
                        </div>
                    @endcan
                </div>
            </div>
        </div>

        <livewire:Admin.Users.UsersLivewire lazy />

    </x-content.section>

</x-app-layout>
