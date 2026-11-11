<div class="space-y-4">
    <div class="flex gap-2 border-b border-gray-200">
        @foreach (['categories' => 'Categorías', 'responses' => 'Respuestas rápidas'] as $key => $label)
            <button type="button" wire:click="setTab('{{ $key }}')"
                    class="-mb-px border-b-2 px-4 py-2 text-sm font-medium {{ $tab === $key ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    @if ($tab === 'categories')
        <livewire:support.admin.categories wire:key="tab-categories" />
    @else
        <livewire:support.admin.canned-responses wire:key="tab-responses" />
    @endif
</div>
