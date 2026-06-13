@php use Illuminate\Support\Facades\Storage; @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Perfil</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-5">

            <x-message-error :errors="$errors" />
            <x-message-success />

            {{-- Tarjeta de encabezado --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-indigo-100 flex items-center justify-center
                            text-indigo-700 font-bold text-xl flex-shrink-0 select-none">
                    {{ strtoupper(substr(Auth::user()->name ?? '', 0, 1)) }}{{ strtoupper(substr(Auth::user()->lastname ?? '', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-900 truncate">
                        {{ Auth::user()->name }} {{ Auth::user()->lastname }}
                    </p>
                    <p class="text-sm text-gray-500 truncate">{{ Auth::user()->email }}</p>
                    @if(Auth::user()->profile?->workstation || Auth::user()->profile?->department)
                        <p class="text-xs text-indigo-600 mt-0.5">
                            {{ Auth::user()->profile?->workstation }}
                            @if(Auth::user()->profile?->workstation && Auth::user()->profile?->department) · @endif
                            {{ Auth::user()->profile?->department }}
                        </p>
                    @endif
                </div>
                @if(Auth::user()->profile?->signature_path)
                    <span class="flex-shrink-0 inline-flex items-center gap-1.5 text-xs text-green-700
                                 bg-green-50 border border-green-200 px-2.5 py-1 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                        Firma activa
                    </span>
                @endif
            </div>

            {{-- Formulario con tabs --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <form action="{{ route('profile.update') }}" method="post" enctype="multipart/form-data">
                    @method('PUT')
                    @csrf

                    <div class="flex">

                        {{-- Sidebar de pestañas --}}
                        <div class="w-52 flex-shrink-0 border-r border-gray-100 bg-gray-50/60 p-3">
                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider px-3 mb-2">Secciones</p>
                            <nav class="space-y-0.5">

                                <button type="button" data-tab="personal"
                                        class="tab-btn active-tab w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl
                                               text-sm font-medium text-left transition-all duration-150">
                                    <span class="tab-icon w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 transition-colors duration-150">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                        </svg>
                                    </span>
                                    Personal
                                </button>

                                <button type="button" data-tab="profesional"
                                        class="tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl
                                               text-sm font-medium text-left transition-all duration-150 text-gray-600 hover:bg-white hover:shadow-sm">
                                    <span class="tab-icon w-7 h-7 rounded-lg bg-gray-200/60 flex items-center justify-center flex-shrink-0 transition-colors duration-150">
                                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
                                        </svg>
                                    </span>
                                    Profesional
                                </button>

                                <button type="button" data-tab="seguridad"
                                        class="tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl
                                               text-sm font-medium text-left transition-all duration-150 text-gray-600 hover:bg-white hover:shadow-sm">
                                    <span class="tab-icon w-7 h-7 rounded-lg bg-gray-200/60 flex items-center justify-center flex-shrink-0 transition-colors duration-150">
                                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                        </svg>
                                    </span>
                                    Seguridad
                                </button>

                                <button type="button" data-tab="firma"
                                        class="tab-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl
                                               text-sm font-medium text-left transition-all duration-150 text-gray-600 hover:bg-white hover:shadow-sm">
                                    <span class="tab-icon w-7 h-7 rounded-lg bg-gray-200/60 flex items-center justify-center flex-shrink-0 transition-colors duration-150">
                                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/>
                                        </svg>
                                    </span>
                                    Firma Digital
                                </button>

                            </nav>
                        </div>

                        {{-- Contenido de pestañas --}}
                        <div class="flex-1 flex flex-col min-h-[480px]">

                            {{-- Personal --}}
                            <div id="tab-personal" class="tab-panel flex-1 p-7 space-y-5">
                                <div class="border-b border-gray-100 pb-4">
                                    <h3 class="text-base font-semibold text-gray-900">Información Personal</h3>
                                    <p class="text-sm text-gray-500 mt-0.5">Nombre y datos básicos de tu cuenta.</p>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-label for="name" :value="__('Nombre')" />
                                        <x-input id="name" class="block mt-1 w-full" type="text" name="name"
                                                 value="{{ Auth::user()->name }}" autofocus />
                                        @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <x-label for="lastname" :value="__('Apellido')" />
                                        <x-input id="lastname" class="block mt-1 w-full" type="text" name="lastname"
                                                 value="{{ Auth::user()->lastname }}" />
                                    </div>
                                </div>
                                <div>
                                    <x-label for="email" :value="__('Correo Electrónico')" />
                                    <x-input id="email" class="block mt-1 w-full bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                                             type="email" disabled value="{{ Auth::user()->email }}" />
                                    <p class="text-xs text-gray-400 mt-1">El correo no puede modificarse.</p>
                                </div>
                            </div>

                            {{-- Profesional --}}
                            <div id="tab-profesional" class="tab-panel hidden flex-1 p-7 space-y-5">
                                <div class="border-b border-gray-100 pb-4">
                                    <h3 class="text-base font-semibold text-gray-900">Información Profesional</h3>
                                    <p class="text-sm text-gray-500 mt-0.5">Datos que aparecen en los documentos y PDFs generados.</p>
                                </div>
                                <div>
                                    <x-label for="workstation" :value="__('Cargo')" />
                                    <x-input id="workstation" class="block mt-1 w-full" type="text" name="workstation"
                                             value="{{ Auth::user()->profile?->workstation }}"
                                             placeholder="Ej. Coordinador de Datos" />
                                    @error('workstation')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <x-label for="department" :value="__('Departamento')" />
                                    <x-input id="department" class="block mt-1 w-full" type="text" name="department"
                                             value="{{ Auth::user()->profile?->department }}"
                                             placeholder="Ej. Tecnología y Cumplimiento" />
                                    @error('department')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <x-label for="mobile" :value="__('Teléfono Móvil')" />
                                    <x-input id="mobile" class="block mt-1 w-full" type="text" name="mobile"
                                             value="{{ Auth::user()->profile?->mobile }}"
                                             placeholder="Ej. +57 300 000 0000" />
                                    @error('mobile')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            {{-- Seguridad --}}
                            <div id="tab-seguridad" class="tab-panel hidden flex-1 p-7 space-y-5">
                                <div class="border-b border-gray-100 pb-4">
                                    <h3 class="text-base font-semibold text-gray-900">Cambio de Contraseña</h3>
                                    <p class="text-sm text-gray-500 mt-0.5">Deja en blanco si no deseas cambiarla.</p>
                                </div>
                                <div>
                                    <x-label for="password" :value="__('Nueva Contraseña')" />
                                    <x-input id="password" class="block mt-1 w-full" type="password" name="password"
                                             aria-autocomplete="new-password" />
                                    <p class="text-xs text-gray-400 mt-1">Mínimo 5 caracteres.</p>
                                    @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <x-label for="password_confirmation" :value="__('Confirmar Contraseña')" />
                                    <x-input id="password_confirmation" class="block mt-1 w-full" type="password"
                                             name="password_confirmation" />
                                </div>
                            </div>

                            {{-- Firma Digital --}}
                            <div id="tab-firma" class="tab-panel hidden flex-1 p-7 space-y-5">
                                <div class="border-b border-gray-100 pb-4">
                                    <h3 class="text-base font-semibold text-gray-900">Firma Digital</h3>
                                    <p class="text-sm text-gray-500 mt-0.5">Se imprime automáticamente al final del PDF de concepto.</p>
                                </div>

                                @if(Auth::user()->profile?->signature_path)
                                    <div class="flex items-center justify-between gap-4 p-4 bg-gray-50 border border-gray-200 rounded-xl">
                                        <div class="flex items-center gap-4">
                                            <div class="bg-white border border-gray-200 rounded-lg p-2 shadow-sm flex-shrink-0">
                                                <img src="{{ Storage::url(Auth::user()->profile->signature_path) }}"
                                                     alt="Firma actual" class="h-10 w-auto object-contain max-w-[120px]">
                                            </div>
                                            <div>
                                                <p class="text-sm font-medium text-gray-700 leading-tight">Firma registrada</p>
                                                <span class="inline-flex items-center gap-1 mt-1 text-xs text-green-700
                                                             bg-green-50 border border-green-200 px-2 py-0.5 rounded-full">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span>
                                                    Activa en PDFs
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <input type="hidden" name="remove_signature" value="0" id="remove_signature_input">
                                            <button type="button"
                                                    onclick="document.getElementById('remove_signature_input').value='1'; this.closest('form').submit();"
                                                    title="Eliminar firma"
                                                    class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                @endif

                                <div id="sig-drop-zone"
                                     class="relative rounded-xl border-2 border-dashed border-gray-200 bg-gray-50/50
                                            hover:border-indigo-300 hover:bg-indigo-50/20 transition-all duration-200
                                            cursor-pointer group overflow-hidden"
                                     ondragover="event.preventDefault(); this.classList.add('border-indigo-400','bg-indigo-50/40')"
                                     ondragleave="this.classList.remove('border-indigo-400','bg-indigo-50/40')"
                                     ondrop="handleSignatureDrop(event)">

                                    <div id="sig-prompt" class="p-8 text-center">
                                        <div class="mx-auto w-12 h-12 rounded-full bg-white border border-gray-200 shadow-sm
                                                    flex items-center justify-center mb-3
                                                    group-hover:border-indigo-200 group-hover:shadow-indigo-100 transition-all duration-200">
                                            <svg class="w-5 h-5 text-gray-400 group-hover:text-indigo-400 transition-colors duration-200"
                                                 fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                            </svg>
                                        </div>
                                        <p class="text-sm text-gray-600 font-medium">
                                            Arrastra tu firma aquí o
                                            <span class="text-indigo-600 group-hover:text-indigo-700 transition-colors">selecciona un archivo</span>
                                        </p>
                                        <p class="text-xs text-gray-400 mt-1">PNG o JPG · máx. 2MB</p>
                                    </div>

                                    <div id="sig-preview" class="hidden p-6 text-center">
                                        <div class="inline-block bg-white border border-gray-200 rounded-lg p-3 shadow-sm mb-3">
                                            <img id="sig-preview-img" class="max-h-20 max-w-xs object-contain" alt="Preview">
                                        </div>
                                        <p class="text-xs font-medium text-gray-600" id="sig-preview-name"></p>
                                        <button type="button" onclick="clearSignaturePreview()"
                                                class="text-xs text-gray-400 hover:text-red-500 mt-1 transition-colors">
                                            Cambiar archivo
                                        </button>
                                    </div>

                                    <input id="signature" type="file" name="signature" accept=".png,.jpg,.jpeg"
                                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                           onchange="previewSignature(this)">
                                </div>

                                @error('signature')
                                    <div class="flex items-center gap-1.5 text-sm text-red-600">
                                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                                        </svg>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Botón guardar --}}
                            <div class="px-7 py-4 border-t border-gray-100 flex justify-end bg-gray-50/40">
                                <x-button>Guardar cambios</x-button>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <style>
        .tab-btn.active-tab {
            color: #4338ca;
            background-color: #fff;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.07);
        }
        .tab-btn.active-tab .tab-icon {
            background-color: #e0e7ff;
        }
        .tab-btn.active-tab .tab-icon svg {
            color: #4f46e5;
        }
    </style>

    <script>
        const tabBtns  = document.querySelectorAll('.tab-btn');
        const tabPanels = document.querySelectorAll('.tab-panel');

        function activateTab(name) {
            tabBtns.forEach(btn => {
                const active = btn.dataset.tab === name;
                btn.classList.toggle('active-tab', active);
                btn.classList.toggle('text-gray-600', !active);
                btn.classList.toggle('hover:bg-white', !active);
                btn.classList.toggle('hover:shadow-sm', !active);
            });
            tabPanels.forEach(p => p.classList.toggle('hidden', p.id !== 'tab-' + name));
            history.replaceState(null, '', '#' + name);
        }

        tabBtns.forEach(btn => btn.addEventListener('click', () => activateTab(btn.dataset.tab)));

        // Restore from hash
        const hash = window.location.hash.slice(1);
        if (['personal','profesional','seguridad','firma'].includes(hash)) {
            activateTab(hash);
        }

        // Jump to tab that has validation errors
        @if($errors->any())
        (function() {
            const errorKeys = {!! json_encode($errors->keys()) !!};
            const tabMap = {
                personal:    ['name','lastname'],
                profesional: ['workstation','department','mobile'],
                seguridad:   ['password','password_confirmation'],
                firma:       ['signature'],
            };
            for (const [tab, fields] of Object.entries(tabMap)) {
                if (fields.some(f => errorKeys.includes(f))) { activateTab(tab); break; }
            }
        })();
        @endif

        // Signature preview
        function previewSignature(input) {
            if (!input.files || !input.files[0]) return;
            const file = input.files[0];
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('sig-preview-img').src = e.target.result;
                document.getElementById('sig-preview-name').textContent = file.name;
                document.getElementById('sig-prompt').classList.add('hidden');
                document.getElementById('sig-preview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }

        function clearSignaturePreview() {
            document.getElementById('signature').value = '';
            document.getElementById('sig-preview').classList.add('hidden');
            document.getElementById('sig-prompt').classList.remove('hidden');
        }

        function handleSignatureDrop(event) {
            event.preventDefault();
            document.getElementById('sig-drop-zone').classList.remove('border-indigo-400','bg-indigo-50/40');
            const file = event.dataTransfer.files[0];
            if (!file) return;
            const input = document.getElementById('signature');
            const dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
            previewSignature(input);
        }
    </script>
</x-app-layout>
