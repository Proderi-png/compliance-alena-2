@props(['title'])

<div {{ $attributes->merge(['class' => 'py-4 flex justify-start gap-4 items-center']) }}>
    <h1 class="font-bold text-gray-800 leading-tight">
        {{ $title }}
    </h1>

    {{ $slot }}
</div>
