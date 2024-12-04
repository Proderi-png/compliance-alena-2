<div class="flex items-center space-x-1 rtl:space-x-reverse">
  <div class="flex-1">
    <select {{ $attributes->merge(['class' => 'select select-bordered w-full']) }}>
      {{ $slot }}
    </select>
  </div>
</div>