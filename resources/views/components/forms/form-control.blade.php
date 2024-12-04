<div {{ $attributes->merge(['class' => 'col-span-1']) }}>
    {{-- <div class="space-y-2"> --}}
    <div class="">
        {{ $slot }}
    </div>
</div>
