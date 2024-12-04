<x-content.card-body>
    <div {{ $attributes->merge(['class' => 'grid gap-6 grid-cols-1']) }}>
        {{ $slot }}
    </div>
</x-content.card-body>
