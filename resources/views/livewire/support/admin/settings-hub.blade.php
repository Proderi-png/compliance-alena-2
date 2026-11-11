<div class="grid gap-6 lg:grid-cols-[17rem_minmax(0,1fr)]">
    {{-- Navegación: pestañas con scroll en móvil, barra lateral en escritorio --}}
    <nav aria-label="{{ __('Secciones de configuración') }}"
         class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0 lg:flex-col lg:gap-1 lg:self-start lg:overflow-visible lg:rounded-lg lg:bg-white lg:p-2 lg:shadow">
        @foreach ($sections as $key => $item)
            @php($isActive = $key === $active)
            <button type="button" wire:key="nav-{{ $key }}" wire:click="select('{{ $key }}')"
                    @if ($isActive) aria-current="page" @endif
                    class="flex shrink-0 items-center gap-3 rounded-lg px-3 py-2 text-left transition focus:outline-none focus:ring-2 focus:ring-indigo-400
                           {{ $isActive ? 'bg-indigo-50 text-indigo-700' : 'bg-white text-gray-600 shadow hover:bg-gray-50 hover:text-gray-900 lg:bg-transparent lg:shadow-none' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                </svg>
                <span class="min-w-0">
                    <span class="block whitespace-nowrap text-sm font-medium lg:whitespace-normal">{{ $item['label'] }}</span>
                    <span class="hidden truncate text-xs {{ $isActive ? 'text-indigo-500' : 'text-gray-400' }} lg:block">{{ $item['description'] }}</span>
                </span>
            </button>
        @endforeach
    </nav>

    {{-- Contenido: solo se monta la sección activa --}}
    <div class="min-w-0 space-y-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">{{ $sections[$active]['label'] }}</h3>
            <p class="text-sm text-gray-500">{{ $sections[$active]['description'] }}</p>
        </div>

        @switch($active)
            @case('categories')
                <livewire:support.admin.categories wire:key="section-categories" />
                @break
            @case('responses')
                <livewire:support.admin.canned-responses wire:key="section-responses" />
                @break
            @default
                <livewire:support.admin.settings :section="$active" wire:key="section-{{ $active }}" />
        @endswitch
    </div>
</div>
