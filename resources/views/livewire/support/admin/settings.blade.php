<form wire:submit="save" class="space-y-6">
    {{ $this->form }}

    <div class="flex justify-end">
        <button type="submit" wire:loading.attr="disabled"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 disabled:opacity-50">
            {{ __('Guardar ajustes') }}
        </button>
    </div>
</form>
