<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h3 class="text-lg font-medium text-gray-800">{{ __('Panel de soporte') }}</h3>
        <span class="text-xs text-gray-500">
            {{ $isManager ? __('Vista global (supervisor)') : __('Tus tickets y los sin asignar') }}
        </span>
    </div>

    <div wire:poll.30s class="space-y-6">
        <div class="grid gap-4 lg:grid-cols-3">
            @foreach ($cardGroups as $group => $cards)
                <section wire:key="group-{{ $loop->index }}" aria-label="{{ __($group) }}">
                    <h4 class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-400">{{ __($group) }}</h4>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach ($cards as $card)
                            <a href="{{ $card['url'] }}"
                               class="group rounded-lg bg-white p-4 shadow transition hover:shadow-md hover:ring-1 hover:ring-indigo-200 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <p class="text-sm text-gray-500 group-hover:text-gray-700">{{ $card['label'] }}</p>
                                <p class="mt-1 text-3xl font-semibold {{ $card['color'] }}">{{ $card['value'] }}</p>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            @foreach ($lists as $list)
                <section class="rounded-lg bg-white p-4 shadow" wire:key="list-{{ $loop->index }}">
                    <div class="mb-2 flex items-center justify-between gap-2">
                        <h3 class="font-medium">{{ $list['title'] }}</h3>
                        <a href="{{ $list['url'] }}" class="shrink-0 text-xs text-indigo-600 hover:underline">
                            {{ __('Ver todos') }} &rarr;
                        </a>
                    </div>

                    @forelse ($list['tickets'] as $ticket)
                        <a href="{{ route('support.admin.show', $ticket) }}"
                           class="flex items-center justify-between gap-3 border-t border-gray-100 py-2 text-sm hover:bg-gray-50">
                            <span class="min-w-0">
                                <span class="block truncate font-medium text-gray-800">
                                    <span class="text-gray-400">{{ $ticket->code ?? '#'.$ticket->id }}</span> {{ $ticket->subject }}
                                </span>
                                <span class="block truncate text-xs text-gray-500">
                                    {{ $ticket->requester?->full_name }}
                                    @if ($ticket->category) · {{ $ticket->category->name }} @endif
                                    · {{ $ticket->created_at->diffForHumans(null, \Carbon\CarbonInterface::DIFF_ABSOLUTE, true) }}
                                </span>
                            </span>
                            @if (! empty($list['sla']) && $ticket->sla_due)
                                <span class="shrink-0 rounded px-2 py-0.5 text-xs {{ $ticket->sla_overdue ? 'bg-red-100 text-red-700' : 'bg-orange-100 text-orange-700' }}">
                                    {{ $ticket->sla_overdue ? __('Vencido') : __('Vence') }} {{ $ticket->sla_due->diffForHumans() }}
                                </span>
                            @else
                                <span class="shrink-0 rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-600">{{ $ticket->status->label() }}</span>
                            @endif
                        </a>
                    @empty
                        <p class="rounded-md bg-gray-50 px-3 py-4 text-center text-sm text-gray-500">{{ $list['empty'] }}</p>
                    @endforelse
                </section>
            @endforeach
        </div>
    </div>
</div>
