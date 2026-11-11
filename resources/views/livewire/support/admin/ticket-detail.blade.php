<div class="space-y-6">
    <div class="flex items-start justify-between gap-4">
        <h2 class="break-words text-xl font-semibold">{{ $ticket->code }} · {{ $ticket->subject }}</h2>
        <a href="{{ route('support.admin.dashboard') }}" class="shrink-0 text-sm text-indigo-600 hover:underline">
            &larr; {{ __('Volver') }}
        </a>
    </div>

    {{ $this->infolist }}

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            {{-- Conversación (se refresca sola; el formulario queda fuera para no perder lo escrito) --}}
            <div wire:poll.5s class="space-y-3" id="conversation">
                <div class="rounded-lg bg-white p-4 shadow">
                    <p class="text-xs text-gray-500">{{ __('Solicitud inicial') }} · {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                    <p class="mt-2 whitespace-pre-line break-words text-sm text-gray-800">{{ $ticket->description }}</p>
                    @if (! empty($ticket->extra_data))
                        <dl class="mt-3 grid gap-1 text-xs text-gray-600 sm:grid-cols-2">
                            @foreach ($ticket->extra_data as $key => $value)
                                <div><dt class="inline font-medium">{{ $key }}:</dt> <dd class="inline">{{ $value }}</dd></div>
                            @endforeach
                        </dl>
                    @endif
                </div>

                @foreach ($messages as $message)
                    <div wire:key="msg-{{ $message->id }}"
                         class="rounded-lg p-4 shadow {{ $message->is_internal ? 'border border-amber-300 bg-amber-50' : ((string) $message->author_id === (string) $ticket->requester_id ? 'bg-white' : 'bg-indigo-50') }}">
                        <p class="text-xs text-gray-500">
                            @if ($message->is_internal)
                                <span class="rounded bg-amber-200 px-1.5 py-0.5 font-medium text-amber-900">{{ __('Nota interna') }}</span>
                            @endif
                            {{ $message->author?->full_name ?? __('Sistema') }}
                            @if ((string) $message->author_id === (string) $ticket->requester_id) ({{ __('solicitante') }}) @endif
                            · {{ $message->created_at->format('d/m/Y H:i') }}
                        </p>
                        <p class="mt-2 whitespace-pre-line break-words text-sm text-gray-800">{{ $message->body }}</p>
                        @if ($message->attachments->isNotEmpty())
                            <ul class="mt-3 space-y-1 text-sm">
                                @foreach ($message->attachments as $file)
                                    <li>
                                        <a href="{{ route('support.attachments.download', $file) }}" class="text-indigo-600 hover:underline">{{ $file->original_name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Responder --}}
            @if ($can['reply'] || $can['note'])
                <div class="space-y-3 rounded-lg bg-white p-4 shadow">
                    {{ $this->form }}
                    <div class="flex flex-wrap justify-end gap-2">
                        @if ($can['note'])
                            <button type="button" wire:click="sendNote" wire:loading.attr="disabled"
                                    class="rounded-md border border-amber-400 bg-amber-50 px-4 py-2 text-sm font-medium text-amber-900 hover:bg-amber-100">
                                {{ __('Agregar nota interna') }}
                            </button>
                        @endif
                        @if ($can['reply'])
                            <button type="button" wire:click="sendReply" wire:loading.attr="disabled"
                                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 disabled:opacity-50">
                                {{ __('Responder al solicitante') }}
                            </button>
                        @endif
                    </div>
                </div>
            @elseif ($ticket->isClosed())
                <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-700">{{ __('Este ticket está cerrado.') }}</div>
            @endif
        </div>

        <aside class="space-y-4">
            {{-- Acciones --}}
            <div class="space-y-4 rounded-lg bg-white p-4 shadow">
                <h3 class="font-medium">{{ __('Acciones') }}</h3>

                @if ($can['selfAssign'])
                    <button type="button" wire:click="selfAssign" wire:confirm="¿Asignarte este ticket?"
                            class="w-full rounded-md bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                        {{ __('Asignarme') }}
                    </button>
                @endif

                @if ($can['assign'])
                    <div class="space-y-2">
                        <label class="text-xs font-medium text-gray-600">{{ __('Reasignar a') }}</label>
                        <select wire:model="agentId" class="w-full rounded-md border-gray-300 text-sm">
                            <option value="">{{ __('Elegir agente…') }}</option>
                            @foreach ($agents as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                        <button type="button" wire:click="reassign" class="w-full rounded-md border px-3 py-2 text-sm hover:bg-gray-50">{{ __('Reasignar') }}</button>
                    </div>
                @endif

                @if ($can['work'])
                    <div class="space-y-2">
                        <label class="text-xs font-medium text-gray-600">{{ __('Cambiar estado') }}</label>
                        <select wire:model="newStatus" class="w-full rounded-md border-gray-300 text-sm">
                            <option value="">{{ __('Elegir…') }}</option>
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="button" wire:click="changeStatus" class="w-full rounded-md border px-3 py-2 text-sm hover:bg-gray-50">{{ __('Aplicar estado') }}</button>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-medium text-gray-600">{{ __('Prioridad') }}</label>
                        <select wire:model="newPriority" class="w-full rounded-md border-gray-300 text-sm">
                            <option value="">{{ __('Elegir…') }}</option>
                            @foreach ($priorities as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="button" wire:click="changePriority" class="w-full rounded-md border px-3 py-2 text-sm hover:bg-gray-50">{{ __('Aplicar prioridad') }}</button>
                    </div>

                    @unless ($ticket->isResolved())
                        <div class="space-y-2">
                            <label class="text-xs font-medium text-gray-600">{{ __('Resolver (describe la solución)') }}</label>
                            <textarea wire:model="resolveNote" rows="3" maxlength="5000" class="w-full rounded-md border-gray-300 text-sm"></textarea>
                            <button type="button" wire:click="resolve" wire:confirm="¿Marcar el ticket como resuelto?"
                                    class="w-full rounded-md bg-green-600 px-3 py-2 text-sm font-medium text-white hover:bg-green-500">{{ __('Resolver ticket') }}</button>
                        </div>
                    @endunless
                @endif

                @if ($can['close'])
                    <div class="space-y-2 border-t pt-3">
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
                            class="w-full rounded-md border border-indigo-300 px-3 py-2 text-sm text-indigo-700 hover:bg-indigo-50">{{ __('Reabrir ticket') }}</button>
                @endif
            </div>

            {{-- Bitácora --}}
            <div wire:poll.5s class="rounded-lg bg-white p-4 shadow">
                <h3 class="mb-3 font-medium">{{ __('Bitácora') }}</h3>
                <ol class="space-y-3 border-l border-gray-200 pl-4 text-sm">
                    @foreach ($events as $event)
                        <li wire:key="ev-{{ $event->id }}">
                            <p class="text-gray-800">
                                <span class="font-medium">{{ $event->type }}</span>
                                @if ($event->from_value || $event->to_value)
                                    <span class="text-gray-600">({{ $event->from_value ?? '—' }} → {{ $event->to_value ?? '—' }})</span>
                                @endif
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $event->actor?->full_name ?? __('Sistema') }} · {{ $event->created_at->format('d/m/Y H:i') }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </aside>
    </div>
</div>
