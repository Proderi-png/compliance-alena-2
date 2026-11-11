<form wire:submit="save" class="rounded-lg bg-white shadow">
    <div class="space-y-6 p-5 sm:p-6">
        {{ $this->form }}
    </div>

    <div class="flex items-center justify-end gap-3 rounded-b-lg border-t border-gray-100 bg-gray-50 px-5 py-3 sm:px-6">
        <span wire:loading wire:target="save" class="text-sm text-gray-500">{{ __('Guardando…') }}</span>
        <button type="submit" wire:loading.attr="disabled" wire:target="save"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 disabled:opacity-50">
            {{ __('Guardar cambios') }}
        </button>
    </div>
</form>
