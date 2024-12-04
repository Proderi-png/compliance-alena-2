<div class="space-y-8">

    @if ($alreadyCommented == false)
        <form wire:submit.prevent="submit">
            {{ $this->form }}
            <div class="flex flex-wrap mt-6 gap-4 items-center justify-start">
                <x-content.button class="btn-primary" wire:target="submit" >
                    <span wire:loading.remove wire:target="submit">{{ __('Guardar') }}</span>
                    <span wire:loading wire:target="submit">Cargando</span>
                </x-content.button>
            </div>
        </form>
    @else
        <h1 class="text-xl font-bold my-6 text-center">Todo listo, no hay nada pendiente, ya puede cerrar esta página.
        </h1>
    @endif

</div>
