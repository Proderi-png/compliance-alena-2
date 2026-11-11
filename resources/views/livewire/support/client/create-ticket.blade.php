<form wire:submit="submit" class="space-y-6">
    {{ $this->form }}

    <x-support.attachment-zone :files="$captures" />

    <div class="flex justify-end gap-3">
        @unless ($embedded)
            <a href="{{ route('support.client.index') }}" class="rounded-md border px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                {{ __('Cancelar') }}
            </a>
        @endunless
        <button type="submit" wire:loading.attr="disabled"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 disabled:opacity-50">
            {{ __('Crear ticket') }}
        </button>
    </div>
</form>
