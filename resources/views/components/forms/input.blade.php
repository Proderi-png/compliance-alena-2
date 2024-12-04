<div class="flex items-center space-x-1 rtl:space-x-reverse">
    <div class="flex-1">
        <input
            {{ $attributes->merge([
                'class' => 'input input-bordered w-full',
                'type' => 'text',
                'placeholder' => __('Type here'),
            ]) }}>
    </div>
</div>
