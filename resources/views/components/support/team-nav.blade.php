@props(['ticket' => null])

@php
    $user = auth()->user();
    $isManager = \App\Policies\Support\TicketPolicy::isManager($user);
    $counts = app(\App\Services\Support\TeamInboxCounts::class)->for($user);

    $tabs = [
        ['route' => 'support.admin.dashboard', 'label' => 'Panel', 'count' => null],
        ['route' => 'support.admin.unassigned', 'label' => 'Sin asignar', 'count' => $counts['unassigned']],
        ['route' => 'support.admin.mine', 'label' => 'Mis tickets', 'count' => $counts['mine']],
    ];
    if ($isManager) {
        $tabs[] = ['route' => 'support.admin.all', 'label' => 'Todos', 'count' => null];
    }

    // En el detalle no se resalta ninguna pestaña: se ofrece volver a la bandeja de origen.
    $backRoute = null;
    if ($ticket) {
        $backRoute = (string) $ticket->assigned_to === (string) $user->getKey()
            ? 'support.admin.mine'
            : ($ticket->assigned_to === null ? 'support.admin.unassigned' : ($isManager ? 'support.admin.all' : 'support.admin.mine'));
    }
@endphp

<div class="space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-xl font-semibold">{{ __('Atención de tickets') }}</h2>
        @if ($backRoute)
            <a href="{{ route($backRoute) }}" class="text-sm text-indigo-600 hover:underline">
                &larr; {{ __('Volver a la bandeja') }}
            </a>
        @endif
    </div>

    <nav class="-mb-px flex gap-1 overflow-x-auto border-b border-gray-200" aria-label="{{ __('Secciones de atención de tickets') }}">
        @foreach ($tabs as $tab)
            @php($active = ! $ticket && request()->routeIs($tab['route']))
            <a href="{{ route($tab['route']) }}"
               @if ($active) aria-current="page" data-team-tab-active @endif
               class="inline-flex shrink-0 items-center gap-2 border-b-2 px-4 py-2 text-sm font-medium transition
                      {{ $active ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }}">
                {{ __($tab['label']) }}
                @if (($tab['count'] ?? 0) > 0)
                    <span class="rounded-full px-2 py-0.5 text-xs {{ $active ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600' }}"
                          title="{{ __('Pendientes') }}">{{ $tab['count'] }}</span>
                @endif
            </a>
        @endforeach
    </nav>
</div>
