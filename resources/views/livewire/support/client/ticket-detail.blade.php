<div class="space-y-6">
    <div class="flex items-start justify-between gap-4">
        <h2 class="text-xl font-semibold break-words">{{ $ticket->subject }}</h2>
        <a href="{{ route('support.client.index') }}" class="shrink-0 text-sm text-indigo-600 hover:underline">
            &larr; {{ __('Mis tickets') }}
        </a>
    </div>

    <div class="rounded-lg bg-white p-4 shadow">
        {{ $this->infolist }}
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            {{-- Conversación --}}
            <div class="space-y-3" wire:poll.5s>
                <div class="rounded-lg bg-white p-4 shadow">
                    <p class="text-xs text-gray-500">{{ __('Solicitud inicial') }} · {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                    <p class="mt-2 whitespace-pre-line break-words text-sm text-gray-800">{{ $ticket->description }}</p>
                </div>

                @foreach ($messages as $message)
                    @php($mine = (string) $message->author_id === (string) auth()->id())
                    <div wire:key="msg-{{ $message->id }}"
                         class="rounded-lg p-4 shadow {{ $mine ? 'bg-indigo-50' : 'bg-white' }}">
                        <p class="text-xs text-gray-500">
                            {{ $mine ? __('Tú') : __('Soporte') }} · {{ $message->created_at->format('d/m/Y H:i') }}
                        </p>
                        <p class="mt-2 whitespace-pre-line break-words text-sm text-gray-800">{{ $message->body }}</p>
                        @if ($message->attachments->isNotEmpty())
                            <ul class="mt-3 space-y-1 text-sm">
                                @foreach ($message->attachments as $file)
                                    <li>
                                        <a href="{{ route('support.attachments.download', $file) }}" class="text-indigo-600 hover:underline">
                                            {{ $file->original_name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Calificación --}}
            @if ($canRate)
                <div class="space-y-3 rounded-lg bg-white p-4 shadow">
                    <h3 class="font-medium">{{ __('Tu ticket fue resuelto. ¿Cómo fue la atención?') }}</h3>
                    <div class="flex gap-2">
                        @foreach (range(1, 5) as $star)
                            <button type="button" wire:click="$set('rating', {{ $star }})"
                                    class="text-2xl {{ $rating >= $star ? 'text-yellow-500' : 'text-gray-300' }}"
                                    aria-label="{{ $star }}">★</button>
                        @endforeach
                    </div>
                    <textarea wire:model="ratingComment" rows="2" maxlength="2000" placeholder="{{ __('Comentario (opcional)') }}"
                              class="w-full rounded-md border-gray-300 text-sm"></textarea>
                    <button type="button" wire:click="rate" @disabled($rating < 1)
                            class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 disabled:opacity-50">
                        {{ __('Enviar calificación') }}
                    </button>
                </div>
            @endif

            {{-- Responder --}}
            @if ($ticket->isClosed())
                <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-700">
                    {{ __('Este ticket está cerrado.') }}
                    <a href="{{ route('support.client.create', ['relacionado' => $ticket->id]) }}" class="text-indigo-600 hover:underline">
                        {{ __('Crear un ticket nuevo relacionado') }}
                    </a>
                </div>
            @elseif ($canReply)
                @if ($ticket->isResolved())
                    <div class="rounded-lg bg-amber-50 p-4 text-sm text-amber-800">
                        {{ __('El ticket está resuelto. Si respondes antes del') }}
                        <strong>{{ $ticket->closes_at->format('d/m/Y H:i') }}</strong>
                        {{ __('se reabrirá automáticamente; después se cerrará.') }}
                    </div>
                @endif
                <form wire:submit="reply" class="space-y-3 rounded-lg bg-white p-4 shadow">
                    {{ $this->form }}
                    <div class="flex justify-end">
                        <button type="submit" wire:loading.attr="disabled"
                                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 disabled:opacity-50">
                            {{ __('Enviar respuesta') }}
                        </button>
                    </div>
                </form>
            @else
                <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-700">
                    {{ __('El plazo para responder venció.') }}
                    <a href="{{ route('support.client.create', ['relacionado' => $ticket->id]) }}" class="text-indigo-600 hover:underline">
                        {{ __('Crea un ticket nuevo') }}
                    </a>
                </div>
            @endif
        </div>

        {{-- Línea de tiempo --}}
        <aside class="rounded-lg bg-white p-4 shadow">
            <h3 class="mb-3 font-medium">{{ __('Historial') }}</h3>
            <ol class="space-y-3 border-l border-gray-200 pl-4 text-sm">
                @foreach ($timeline as $item)
                    <li>
                        <p class="text-gray-800">{{ $item->text }}</p>
                        <p class="text-xs text-gray-500">{{ $item->at->format('d/m/Y H:i') }}</p>
                    </li>
                @endforeach
            </ol>
        </aside>
    </div>
</div>
