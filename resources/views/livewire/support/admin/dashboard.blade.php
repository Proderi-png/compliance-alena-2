<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-xl font-semibold">{{ __('Panel de soporte') }}</h2>
        <span class="text-xs text-gray-500">
            {{ $isManager ? __('Vista global (supervisor)') : __('Tus tickets y los sin asignar') }}
        </span>
    </div>

    <div wire:poll.30s class="space-y-6">
        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">
            @foreach ($cards as $card)
                <div class="rounded-lg bg-white p-4 shadow">
                    <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
                    <p class="mt-1 text-3xl font-semibold {{ $card['color'] }}">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            @foreach ($lists as $list)
                <section class="rounded-lg bg-white p-4 shadow" wire:key="list-{{ $loop->index }}">
                    <h3 class="mb-3 font-medium">{{ $list['title'] }}</h3>
                    @forelse ($list['tickets'] as $ticket)
                        <a href="{{ route('support.admin.show', $ticket) }}"
                           class="flex items-center justify-between gap-3 border-t border-gray-100 py-2 text-sm hover:bg-gray-50">
                            <span class="min-w-0">
                                <span class="block truncate font-medium text-gray-800">
                                    {{ $ticket->code ?? '#'.$ticket->id }} · {{ $ticket->subject }}
                                </span>
                                <span class="block truncate text-xs text-gray-500">{{ $ticket->requester?->full_name }}</span>
                            </span>
                            @if (! empty($list['sla']) && $ticket->sla_due)
                                <span class="shrink-0 rounded px-2 py-0.5 text-xs {{ $ticket->sla_overdue ? 'bg-red-100 text-red-700' : 'bg-orange-100 text-orange-700' }}">
                                    {{ $ticket->sla_overdue ? __('Vencido') : __('Vence') }} {{ $ticket->sla_due->diffForHumans() }}
                                </span>
                            @else
                                <span class="shrink-0 text-xs text-gray-500">{{ $ticket->status->label() }}</span>
                            @endif
                        </a>
                    @empty
                        <p class="text-sm text-gray-500">{{ $list['empty'] }}</p>
                    @endforelse
                </section>
            @endforeach
        </div>
    </div>
</div>
