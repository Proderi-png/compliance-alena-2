@auth
    @unless (request()->routeIs('support.client.create'))
        <div x-data="{ open: false }"
             x-on:support-ticket-created.window="open = false"
             x-on:keydown.escape.window="open = false">
            <button type="button" x-on:click="open = true"
                    class="fixed bottom-5 right-5 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-indigo-600 text-white shadow-lg transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2"
                    aria-label="{{ __('Solicitar soporte') }}" title="{{ __('Solicitar soporte') }}"
                    aria-haspopup="dialog" x-bind:aria-expanded="open.toString()">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </button>

            <div x-show="open" x-cloak x-transition.opacity
                 class="fixed inset-0 z-50 flex items-end justify-center bg-black/50 p-0 sm:items-center sm:p-4"
                 role="dialog" aria-modal="true" aria-labelledby="support-modal-title"
                 x-on:click.self="open = false">
                <div class="max-h-[92vh] w-full overflow-y-auto rounded-t-xl bg-white p-5 shadow-xl sm:max-w-2xl sm:rounded-xl">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 id="support-modal-title" class="text-lg font-semibold">{{ __('Solicitar soporte') }}</h2>
                        <button type="button" x-on:click="open = false" class="rounded p-1 text-gray-500 hover:bg-gray-100"
                                aria-label="{{ __('Cerrar') }}">&times;</button>
                    </div>
                    <livewire:support.client.create-ticket :embedded="true" lazy />
                </div>
            </div>
        </div>
    @endunless
@endauth
