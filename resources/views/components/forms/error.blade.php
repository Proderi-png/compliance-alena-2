@props(['input'])

@error($input)
    <span class="label-text-alt text-red-600">{{ $message }}</span>
@enderror
