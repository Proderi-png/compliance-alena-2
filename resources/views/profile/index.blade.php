<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- Validation Errors -->
                    <x-message-error class="" :errors="$errors" />
                    <!-- Success message -->
                    <x-message-success class="mb-4" />

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Sección informativa -->
                        <div class="md:col-span-1 bg-gray-50 p-6 rounded-lg shadow-sm">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Guía de Usuario</h3>
                            <p class="text-sm text-gray-600 mb-4">
                                En esta sección puedes actualizar tu información personal y cambiar tu contraseña.
                            </p>
                            <ul class="text-sm text-gray-600 space-y-2">
                                <li>📝 <strong>Nombre y Apellido:</strong> Actualiza tu nombre y apellido.</li>
                                <li>📧 <strong>Correo Electrónico:</strong> Tu correo electrónico no puede ser modificado.</li>
                                <li>🔒 <strong>Contraseña:</strong> Si deseas cambiar tu contraseña, ingresa una nueva y confírmala.</li>
                            </ul>
                        </div>

                        <!-- Formulario de actualización -->
                        <div class="md:col-span-2">
                            <form action="{{ route('profile.update') }}" method="post" enctype="multipart/form-data">
                                {{-- Metodo oculto para hacer update --}}
                                @method('PUT')
                                @csrf

                                <div class="grid grid-cols-1 gap-6">
                                    <!-- Información Personal -->
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Información Personal</h3>
                                        <div class="space-y-4">
                                            <div>
                                                <x-label for="name" :value="__('Nombre')"></x-label>
                                                <x-input id="name" class="block mt-1 w-full" type="text" name="name"
                                                    value="{{ Auth::user()->name }}" autofocus></x-input>
                                                <p class="text-sm text-gray-500 mt-1">Ingresa tu nombre.</p>
                                            </div>
                                            <div>
                                                <x-label for="lastname" :value="__('Apellido')"></x-label>
                                                <x-input id="lastname" class="block mt-1 w-full" type="text" name="lastname"
                                                    value="{{ Auth::user()->lastname }}"></x-input>
                                                <p class="text-sm text-gray-500 mt-1">Ingresa tu apellido.</p>
                                            </div>
                                            <div>
                                                <x-label for="email" :value="__('Correo Electrónico')"></x-label>
                                                <x-input id="email" class="block mt-1 w-full disabled:opacity-25" type="email"
                                                    name="email" disabled value="{{ Auth::user()->email }}"></x-input>
                                                <p class="text-sm text-gray-500 mt-1">Tu correo electrónico no puede ser modificado.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Cambio de Contraseña -->
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Cambio de Contraseña</h3>
                                        <div class="space-y-4">
                                            <div>
                                                <x-label for="password" :value="__('Contraseña')"></x-label>
                                                <x-input id="password" class="block mt-1 w-full" type="password" name="password"
                                                    aria-autocomplete="new-password"></x-input>
                                                <p class="text-sm text-gray-500 mt-1">Ingresa una nueva contraseña.</p>
                                            </div>
                                            <div>
                                                <x-label for="password_confirmation" :value="__('Confirmar Contraseña')"></x-label>
                                                <x-input id="password_confirmation" class="block mt-1 w-full" type="password"
                                                    name="password_confirmation"></x-input>
                                                <p class="text-sm text-gray-500 mt-1">Confirma tu nueva contraseña.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Firma Digital -->
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Firma Digital</h3>
                                        <div class="space-y-4">
                                            @php use Illuminate\Support\Facades\Storage; @endphp
                                            @if(Auth::user()->profile?->signature_path)
                                                <div>
                                                    <p class="text-sm text-gray-600 mb-2">Firma actual:</p>
                                                    <img src="{{ Storage::url(Auth::user()->profile->signature_path) }}"
                                                         alt="Firma actual"
                                                         class="max-h-20 border border-gray-200 rounded p-2 bg-white">
                                                </div>
                                                <div>
                                                    <input type="hidden" name="remove_signature" value="0" id="remove_signature_input">
                                                    <button type="button"
                                                            onclick="document.getElementById('remove_signature_input').value='1'; this.closest('form').submit();"
                                                            class="text-sm text-red-600 hover:underline">
                                                        Eliminar firma actual
                                                    </button>
                                                </div>
                                            @endif
                                            <div>
                                                <x-label for="signature" value="Subir firma (PNG o JPG, máx. 2MB)" />
                                                <input id="signature" type="file" name="signature" accept=".png,.jpg,.jpeg"
                                                       class="block mt-1 w-full text-sm text-gray-500
                                                              file:mr-4 file:py-2 file:px-4 file:rounded file:border-0
                                                              file:text-sm file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                                                <p class="text-sm text-gray-500 mt-1">
                                                    Sube tu imagen de firma. Si ya tienes una, será reemplazada.
                                                </p>
                                                @error('signature')
                                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end mt-6">
                                    <x-button class="ml-3">
                                        Actualizar
                                    </x-button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
