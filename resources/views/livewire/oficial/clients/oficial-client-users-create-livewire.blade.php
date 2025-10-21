<div class="xl:px-10 2xl:px-20">
    <form wire:submit="submit">

        {{ $this->form }}

        <div class="flex gap-3 mt-6 bg-white p-4 rounded-lg shadow">
            <x-content.button class="btn-primary" type="submit" wire:target="submit">
                {{ __('Crear Usuario') }}
            </x-content.button>

            <x-button-href class="btn btn-ghost" :href="route('oficial.clients.show', $companyid)">
                {{ __('Cancelar') }}
            </x-button-href>
        </div>

        <x-action-message class="me-3" on="saved">
            {{ __('Guardado.') }}
        </x-action-message>
    </form>
</div>
