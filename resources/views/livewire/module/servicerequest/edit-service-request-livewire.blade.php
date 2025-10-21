<div>
    <div class="xl:px-10 2xl:px-20">

        {{-- Card header con gradiente --}}
        <div class="card bg-gradient-to-r from-info to-primary text-info-content shadow-xl mb-6">
            <div class="card-body">
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
                    {{-- Título y descripción --}}
                    <div class="flex items-center gap-6">
                        <div class="bg-base-100/20 backdrop-blur-sm rounded-2xl p-4">
                            <x-heroicon-o-pencil-square class="h-12 w-12" />
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold mb-2">{{ __('Editar Solicitud de Servicio') }}</h2>
                            <p class="opacity-80 text-sm">Modifique los datos necesarios del candidato y guarde los cambios</p>
                        </div>
                    </div>

                    {{-- Badge informativo --}}
                    <div class="flex flex-col gap-2">
                        <div class="badge badge-lg bg-base-100/30 backdrop-blur-sm border-base-100/50 font-semibold gap-2">
                            <x-heroicon-o-information-circle class="h-4 w-4" />
                            Modo edición
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <form wire:submit.prevent="submit">
            {{ $this->form }}

            <div class="flex flex-wrap mt-6 gap-4 items-center justify-start">
                <x-content.button class="btn-primary" wire:target="submit" >
                    <span wire:loading.remove wire:target="submit">{{ __('Guardar') }}</span>
                    <span wire:loading wire:target="submit">Cargando</span>
                </x-content.button>
                <a class="btn-ghost btn inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150"
                 href="{{route('ope.service-request.index')}}">
                 {{ __('Cancelar') }}
                </a>
            </div>
        </form>
    </div>
</div>
