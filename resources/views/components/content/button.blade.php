<button wire:loading.attr="disabled" wire:loading.class="loading"
    {{ $attributes->merge(['type' => 'submit', 'class' => 'btn']) }}>
    {{ $slot }}
</button>
