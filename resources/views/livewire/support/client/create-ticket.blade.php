<form wire:submit="submit" class="space-y-6">
    {{ $this->form }}

    <div class="space-y-2">
        <x-support.capture-tools />

        @if (count($captures))
            <ul class="space-y-1 text-sm" aria-label="{{ __('Capturas adjuntas') }}">
                @foreach ($captures as $i => $capture)
                    <li wire:key="capture-{{ $i }}" class="flex items-center justify-between rounded border px-3 py-1">
                        <span class="truncate">{{ $capture->getClientOriginalName() }}</span>
                        <button type="button" wire:click="removeCapture({{ $i }})" class="ml-3 text-red-600 hover:underline">
                            {{ __('Quitar') }}
                        </button>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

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
