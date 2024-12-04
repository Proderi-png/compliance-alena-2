@props(['title', 'for', 'required'])

<label class="label" for="{{ $for }}">
    <span class="label-text">
        {{ $title }}
        @isset($sup)
            {{ $sup }}
        @endisset
        @isset($required)
            <sup class="font-medium text-danger-700">*</sup>
        @endisset
    </span>

    {{ $slot }}
</label>
