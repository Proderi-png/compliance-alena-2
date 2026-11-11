@php
    // Clases completas (no se arman con variables) para que Tailwind las detecte al compilar.
    $badge = [
        'gray' => 'bg-gray-100 text-gray-700 ring-gray-200',
        'indigo' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        'amber' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'warning' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'blue' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'info' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'green' => 'bg-green-50 text-green-700 ring-green-200',
        'success' => 'bg-green-50 text-green-700 ring-green-200',
        'red' => 'bg-red-50 text-red-700 ring-red-200',
        'danger' => 'bg-red-50 text-red-700 ring-red-200',
    ];
    $dot = [
        'gray' => 'bg-gray-100 text-gray-600',
        'indigo' => 'bg-indigo-100 text-indigo-600',
        'amber' => 'bg-amber-100 text-amber-700',
        'blue' => 'bg-blue-100 text-blue-600',
        'green' => 'bg-green-100 text-green-600',
        'red' => 'bg-red-100 text-red-600',
    ];
    $icons = [
        'plus' => 'M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z',
        'user' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z',
        'refresh' => 'M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99',
        'flag' => 'M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5',
        'chat' => 'M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z',
        'lock' => 'M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z',
        'check' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'undo' => 'M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3',
        'x' => 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'star' => 'M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z',
        'info' => 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z',
    ];
    $fmt = fn ($date) => $date ? $date->format('d/m/Y H:i') : '—';
    $isRequester = fn ($authorId) => (string) $authorId === (string) $ticket->requester_id;
    $hasActions = $can['selfAssign'] || $can['assign'] || $can['work'] || $can['close'] || $can['reopen'];
@endphp

<div class="space-y-5">
    {{-- ───────── Cabecera ───────── --}}
    <div class="rounded-xl bg-white p-5 shadow">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">{{ $ticket->code ?? '#'.$ticket->id }}</p>
                <h2 class="mt-1 break-words text-xl font-semibold text-gray-900">{{ $ticket->subject }}</h2>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $badge[$ticket->status->color()] ?? $badge['gray'] }}">
                {{ $ticket->status->label() }}
            </span>
            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $badge[$ticket->priority?->color() ?? 'gray'] }}">
                {{ __('Prioridad') }}: {{ $ticket->priority?->label() ?? __('Sin definir') }}
            </span>
            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $badge[$sla['tone']] }}"
                  title="{{ $sla['detail'] }}">
                SLA: {{ $sla['label'] }}
            </span>
            <span class="text-xs text-gray-500">{{ $sla['detail'] }}</span>
        </div>

        <dl class="mt-4 grid gap-x-6 gap-y-2 border-t border-gray-100 pt-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <dt class="text-xs text-gray-500">{{ __('Solicitante') }}</dt>
                <dd class="truncate font-medium text-gray-800">{{ $ticket->requester?->full_name ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500">{{ __('Categoría') }}</dt>
                <dd class="truncate font-medium text-gray-800">{{ $ticket->category?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500">{{ __('Agente') }}</dt>
                <dd class="truncate font-medium {{ $ticket->agent ? 'text-gray-800' : 'text-gray-400' }}">{{ $ticket->agent?->full_name ?? __('Sin asignar') }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500">{{ __('Creado') }} · {{ __('Actividad') }}</dt>
                <dd class="font-medium text-gray-800">
                    <span title="{{ $fmt($ticket->created_at) }}">{{ $ticket->created_at->diffForHumans() }}</span>
                    <span class="text-gray-400">·</span>
                    <span title="{{ $fmt($ticket->last_activity_at) }}">{{ $ticket->last_activity_at?->diffForHumans() ?? '—' }}</span>
                </dd>
            </div>
        </dl>
    </div>

    <div class="grid gap-5 lg:grid-cols-3">
        {{-- ───────── Columna principal ───────── --}}
        <div class="min-w-0 lg:col-span-2" x-data="{ tab: 'conversation' }">
            {{-- Pestañas --}}
            <div class="mb-4 flex gap-1 overflow-x-auto border-b border-gray-200" role="tablist">
                @foreach ([
                    'conversation' => __('Conversación').' ('.($messages->count() + 1).')',
                    'history' => __('Historial').' ('.count($timeline).')',
                    'details' => __('Detalles'),
                ] as $key => $label)
                    <button type="button" role="tab" x-on:click="tab = '{{ $key }}'"
                            x-bind:aria-selected="(tab === '{{ $key }}').toString()"
                            x-bind:class="tab === '{{ $key }}' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                            class="-mb-px whitespace-nowrap border-b-2 px-4 py-2 text-sm font-medium transition">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            {{-- ── Conversación ── --}}
            <div x-show="tab === 'conversation'" role="tabpanel" class="space-y-4">
                {{-- Se refresca sola; el composer queda fuera para no perder lo escrito --}}
                <div wire:poll.5s class="space-y-3" id="conversation">
                    <div class="mr-auto max-w-[90%] rounded-2xl rounded-tl-sm border border-gray-200 bg-white p-4 shadow-sm">
                        <p class="text-xs text-gray-500">
                            <span class="font-medium text-gray-700">{{ $ticket->requester?->full_name ?? __('Solicitante') }}</span>
                            · {{ __('Solicitud inicial') }} · {{ $fmt($ticket->created_at) }}
                        </p>
                        <p class="mt-2 whitespace-pre-line break-words text-sm text-gray-800">{{ $ticket->description }}</p>
                    </div>

                    @foreach ($messages as $message)
                        @php
                            $fromRequester = $isRequester($message->author_id);
                        @endphp
                        <div wire:key="msg-{{ $message->id }}"
                             class="max-w-[90%] rounded-2xl p-4 shadow-sm
                                {{ $message->is_internal
                                    ? 'ml-auto rounded-tr-sm border border-dashed border-amber-300 bg-amber-50'
                                    : ($fromRequester
                                        ? 'mr-auto rounded-tl-sm border border-gray-200 bg-white'
                                        : 'ml-auto rounded-tr-sm border border-indigo-100 bg-indigo-50') }}">
                            <p class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-gray-500">
                                @if ($message->is_internal)
                                    <span class="inline-flex items-center gap-1 rounded bg-amber-200 px-1.5 py-0.5 font-medium text-amber-900">
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['lock'] }}" /></svg>
                                        {{ __('Nota interna') }}
                                    </span>
                                @endif
                                <span class="font-medium text-gray-700">{{ $message->author?->full_name ?? __('Sistema') }}</span>
                                @if ($fromRequester)<span>({{ __('solicitante') }})</span>@endif
                                <span>· {{ $fmt($message->created_at) }}</span>
                            </p>
                            <p class="mt-2 whitespace-pre-line break-words text-sm text-gray-800">{{ $message->body }}</p>
                            @if ($message->attachments->isNotEmpty())
                                <div class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($message->attachments as $file)
                                        <a href="{{ route('support.attachments.download', $file) }}"
                                           class="inline-flex max-w-full items-center gap-1.5 rounded-full border border-gray-200 bg-white px-3 py-1 text-xs text-indigo-700 hover:bg-indigo-50">
                                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13" /></svg>
                                            <span class="truncate">{{ $file->original_name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- Composer --}}
                @if ($can['reply'] || $can['note'])
                    <div x-data="{ mode: $wire.entangle('mode') }"
                         x-bind:class="mode === 'note' ? 'border-amber-300 bg-amber-50' : 'border-gray-200 bg-white'"
                         class="space-y-3 rounded-xl border p-4 shadow-sm lg:sticky lg:bottom-0">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="inline-flex rounded-lg bg-gray-100 p-0.5 text-sm" role="group" aria-label="{{ __('Tipo de mensaje') }}">
                                @if ($can['reply'])
                                    <button type="button" x-on:click="mode = 'reply'"
                                            x-bind:class="mode === 'reply' ? 'bg-white text-indigo-700 shadow-sm' : 'text-gray-600 hover:text-gray-800'"
                                            class="rounded-md px-3 py-1.5 font-medium transition">{{ __('Responder al cliente') }}</button>
                                @endif
                                @if ($can['note'])
                                    <button type="button" x-on:click="mode = 'note'"
                                            x-bind:class="mode === 'note' ? 'bg-white text-amber-800 shadow-sm' : 'text-gray-600 hover:text-gray-800'"
                                            class="rounded-md px-3 py-1.5 font-medium transition">{{ __('Nota interna') }}</button>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500">
                                <span x-show="mode === 'reply'">{{ __('Se envía al solicitante y le llega un correo.') }}</span>
                                <span x-show="mode === 'note'" x-cloak>{{ __('Solo la ve el equipo; el solicitante no la recibe.') }}</span>
                            </p>
                        </div>

                        {{ $this->form }}

                        <div class="flex justify-end">
                            <button type="button" wire:click="submit" wire:loading.attr="disabled" wire:target="submit"
                                    x-bind:class="mode === 'note' ? 'bg-amber-600 hover:bg-amber-500' : 'bg-indigo-600 hover:bg-indigo-500'"
                                    class="rounded-md px-4 py-2 text-sm font-medium text-white disabled:opacity-50">
                                <span x-text="mode === 'note' ? '{{ __('Guardar nota interna') }}' : '{{ __('Enviar respuesta') }}'"></span>
                            </button>
                        </div>
                    </div>
                @elseif ($ticket->isClosed())
                    <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-700">{{ __('Este ticket está cerrado.') }}</div>
                @endif
            </div>

            {{-- ── Historial ── --}}
            <div x-show="tab === 'history'" x-cloak role="tabpanel">
                <div wire:poll.5s class="rounded-xl bg-white p-5 shadow-sm">
                    @if (count($timeline) === 0)
                        <p class="text-sm text-gray-500">{{ __('Aún no hay eventos.') }}</p>
                    @else
                        <ol class="relative space-y-5 border-l border-gray-200 pl-6">
                            @foreach ($timeline as $i => $item)
                                <li wire:key="ev-{{ $i }}" class="relative">
                                    <span class="absolute -left-[2.15rem] flex h-7 w-7 items-center justify-center rounded-full ring-4 ring-white {{ $dot[$item['tone']] ?? $dot['gray'] }}">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$item['icon']] ?? $icons['info'] }}" /></svg>
                                    </span>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $item['label'] }}
                                        @if ($item['detail'])
                                            <span class="font-normal text-gray-600">· {{ $item['detail'] }}</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-500">{{ $item['actor'] }} · {{ $fmt($item['at']) }}</p>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            </div>

            {{-- ── Detalles ── --}}
            <div x-show="tab === 'details'" x-cloak role="tabpanel" class="space-y-4">
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-gray-700">{{ __('Descripción inicial') }}</h3>
                    <p class="mt-2 whitespace-pre-line break-words text-sm text-gray-800">{{ $ticket->description }}</p>
                </div>

                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-gray-700">{{ __('Información adicional') }}</h3>
                    @if (! empty($ticket->extra_data))
                        <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                            @foreach ($ticket->extra_data as $key => $value)
                                <div>
                                    <dt class="text-xs text-gray-500">{{ $fieldLabels[$key] ?? $key }}</dt>
                                    <dd class="break-words font-medium text-gray-800">{{ is_scalar($value) ? $value : json_encode($value) }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @else
                        <p class="mt-2 text-sm text-gray-500">{{ __('Esta categoría no pidió campos adicionales.') }}</p>
                    @endif
                </div>

                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-gray-700">{{ __('Ticket relacionado') }}</h3>
                    @if ($ticket->related_ticket_id)
                        <a href="{{ route('support.admin.show', $ticket->related_ticket_id) }}" class="mt-2 inline-block text-sm text-indigo-600 hover:underline">
                            {{ $ticket->related?->code ?? '#'.$ticket->related_ticket_id }}
                        </a>
                    @else
                        <p class="mt-2 text-sm text-gray-500">{{ __('Sin ticket relacionado.') }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ───────── Lateral ───────── --}}
        <aside class="space-y-4">
            {{-- Acciones --}}
            <div class="space-y-4 rounded-xl bg-white p-4 shadow-sm">
                <h3 class="text-sm font-semibold text-gray-700">{{ __('Acciones') }}</h3>

                @unless ($hasActions)
                    <p class="text-sm text-gray-500">{{ __('No tienes acciones disponibles en este ticket.') }}</p>
                @endunless

                {{-- Asignación --}}
                @if ($can['selfAssign'] || $can['assign'])
                    <div class="space-y-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">{{ __('Asignación') }}</p>
                        @if ($can['selfAssign'])
                            <button type="button" wire:click="selfAssign" wire:confirm="¿Asignarte este ticket?"
                                    class="w-full rounded-md bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                                {{ __('Asignarme') }}
                            </button>
                        @endif
                        @if ($can['assign'])
                            <div class="flex gap-2">
                                <select wire:model="agentId" aria-label="{{ __('Reasignar a') }}" class="min-w-0 flex-1 rounded-md border-gray-300 text-sm">
                                    <option value="">{{ __('Reasignar a…') }}</option>
                                    @foreach ($agents as $id => $name)
                                        <option value="{{ $id }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                                <button type="button" wire:click="reassign" class="shrink-0 rounded-md border px-3 py-2 text-sm hover:bg-gray-50">{{ __('Reasignar') }}</button>
                            </div>
                        @endif
                    </div>
                @endif

                @if ($can['work'])
                    {{-- Estado y prioridad --}}
                    <div class="space-y-2 border-t border-gray-100 pt-3">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">{{ __('Estado y prioridad') }}</p>
                        <div class="flex gap-2">
                            <select wire:model="newStatus" aria-label="{{ __('Cambiar estado') }}" class="min-w-0 flex-1 rounded-md border-gray-300 text-sm">
                                <option value="">{{ __('Estado…') }}</option>
                                @foreach ($statuses as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            <button type="button" wire:click="changeStatus" class="shrink-0 rounded-md border px-3 py-2 text-sm hover:bg-gray-50">{{ __('Aplicar estado') }}</button>
                        </div>
                        <div class="flex gap-2">
                            <select wire:model="newPriority" aria-label="{{ __('Prioridad') }}" class="min-w-0 flex-1 rounded-md border-gray-300 text-sm">
                                <option value="">{{ __('Prioridad…') }}</option>
                                @foreach ($priorities as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            <button type="button" wire:click="changePriority" class="shrink-0 rounded-md border px-3 py-2 text-sm hover:bg-gray-50">{{ __('Aplicar prioridad') }}</button>
                        </div>
                    </div>

                    {{-- Resolver --}}
                    @unless ($ticket->isResolved())
                        <div class="space-y-2 border-t border-gray-100 pt-3">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">{{ __('Resolver') }}</p>
                            <textarea wire:model="resolveNote" rows="3" maxlength="5000" placeholder="{{ __('Describe la solución…') }}"
                                      aria-label="{{ __('Resolver (describe la solución)') }}" class="w-full rounded-md border-gray-300 text-sm"></textarea>
                            <button type="button" wire:click="resolve" wire:confirm="¿Marcar el ticket como resuelto?"
                                    class="w-full rounded-md bg-green-600 px-3 py-2 text-sm font-medium text-white hover:bg-green-500">{{ __('Resolver ticket') }}</button>
                        </div>
                    @endunless
                @endif

                {{-- Zona de peligro --}}
                @if ($can['close'] || $can['reopen'])
                    <div x-data="{ open: false }" class="border-t border-gray-100 pt-3">
                        <button type="button" x-on:click="open = !open" x-bind:aria-expanded="open.toString()"
                                class="flex w-full items-center justify-between text-xs font-semibold uppercase tracking-wide text-red-500 hover:text-red-600">
                            <span>{{ __('Zona de peligro') }}</span>
                            <svg class="h-3.5 w-3.5 transition-transform" x-bind:class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                        </button>
                        <div x-show="open" x-cloak class="mt-3 space-y-3 rounded-lg border border-red-100 bg-red-50/50 p-3">
                            @if ($can['close'])
                                <div class="space-y-2">
                                    <label class="text-xs font-medium text-gray-600">{{ __('Cierre manual') }}</label>
                                    <select wire:model.live="closeReason" class="w-full rounded-md border-gray-300 text-sm">
                                        <option value="">{{ __('Motivo…') }}</option>
                                        <option value="spam">{{ __('Spam') }}</option>
                                        <option value="duplicate">{{ __('Duplicado') }}</option>
                                    </select>
                                    @if ($closeReason === 'duplicate')
                                        <input type="number" wire:model="duplicateOf" min="1" placeholder="{{ __('ID del ticket original') }}" class="w-full rounded-md border-gray-300 text-sm">
                                    @endif
                                    <button type="button" wire:click="closeManually" wire:confirm="¿Cerrar este ticket? No se puede deshacer sin un supervisor."
                                            class="w-full rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-500">{{ __('Cerrar ticket') }}</button>
                                </div>
                            @endif
                            @if ($can['reopen'])
                                <button type="button" wire:click="reopen" wire:confirm="¿Reabrir este ticket?"
                                        class="w-full rounded-md border border-indigo-300 bg-white px-3 py-2 text-sm text-indigo-700 hover:bg-indigo-50">{{ __('Reabrir ticket') }}</button>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            {{-- Solicitante --}}
            <div class="rounded-xl bg-white p-4 shadow-sm">
                <h3 class="text-sm font-semibold text-gray-700">{{ __('Solicitante') }}</h3>
                <dl class="mt-3 space-y-2 text-sm">
                    <div>
                        <dt class="text-xs text-gray-500">{{ __('Nombre') }}</dt>
                        <dd class="font-medium text-gray-800">{{ $ticket->requester?->full_name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500">{{ __('Correo') }}</dt>
                        <dd class="break-all font-medium text-gray-800">{{ $ticket->requester?->email ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Seguimiento --}}
            <div class="rounded-xl bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-semibold text-gray-700">{{ __('Seguimiento') }}</h3>
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $badge[$sla['tone']] }}">SLA: {{ $sla['label'] }}</span>
                </div>
                <dl class="mt-3 space-y-2 text-sm">
                    @foreach ([
                        __('1ª respuesta límite') => $fmt($ticket->first_response_due_at),
                        __('1ª respuesta') => $ticket->first_response_at ? $fmt($ticket->first_response_at) : __('Pendiente'),
                        __('Resolución límite') => $ticket->resolution_due_at ? $fmt($ticket->resolution_due_at) : __('Sin prioridad'),
                        __('Resuelto') => $fmt($ticket->resolved_at),
                        __('Cierre automático') => $fmt($ticket->closes_at),
                        __('Cerrado') => $fmt($ticket->closed_at),
                        __('Reaperturas') => (string) ($ticket->reopened_count ?? 0),
                    ] as $label => $value)
                        <div class="flex items-baseline justify-between gap-3">
                            <dt class="text-xs text-gray-500">{{ $label }}</dt>
                            <dd class="text-right font-medium text-gray-800">{{ $value }}</dd>
                        </div>
                    @endforeach
                    @if ($ticket->close_reason)
                        <div class="flex items-baseline justify-between gap-3">
                            <dt class="text-xs text-gray-500">{{ __('Motivo de cierre') }}</dt>
                            <dd class="text-right font-medium text-gray-800">{{ \App\Enums\Support\CloseReason::tryFrom((string) $ticket->close_reason)?->label() ?? $ticket->close_reason }}</dd>
                        </div>
                    @endif
                    @if ($ticket->rating)
                        <div class="border-t border-gray-100 pt-2">
                            <dt class="text-xs text-gray-500">{{ __('Calificación del cliente') }}</dt>
                            <dd class="mt-0.5 font-medium text-amber-500" title="{{ $ticket->rating }} / 5">
                                {{ str_repeat('★', (int) $ticket->rating) }}<span class="text-gray-300">{{ str_repeat('★', 5 - (int) $ticket->rating) }}</span>
                            </dd>
                            @if ($ticket->rating_comment)
                                <dd class="mt-1 whitespace-pre-line break-words text-xs text-gray-600">{{ $ticket->rating_comment }}</dd>
                            @endif
                        </div>
                    @endif
                </dl>
            </div>
        </aside>
    </div>
</div>
