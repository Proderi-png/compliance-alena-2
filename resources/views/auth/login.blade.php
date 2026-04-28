<x-guest-layout>
   <!-- Security Alert Popup -->
    <x-security-alert-popup
        :auto-close-duration="4000"
        :link-href="route('password.request')"
        :show-once-per-browser="true"
        browser-storage-key="login_security_alert_popup_seen"
    />

    <div class="2xl:container h-screen m-auto">
        <div hidden class="fixed inset-0 w-7/12 lg:block">
            <span class="absolute left-6 bottom-6 text-sm">Video by Proderi</span>
            <img class="w-full h-full object-cover" src="{{ asset('img/bg-5-min.jpg') }}" alt="Poster">
        </div>

        <div hidden role="hidden" class="fixed inset-0 w-6/12 ml-auto bg-white bg-opacity-70 backdrop-blur-xl lg:block">
        </div>

        <div class="relative h-full ml-auto lg:w-6/12">
            <div class="m-auto py-12 px-6 sm:p-20 xl:w-10/12">
                <div class="space-y-4 text-center">
                    <a href="#" aria-current="page" aria-label="Login" class="text-center">
                        <img class="w-64 m-auto" src="{{ asset('img/Logo Alena - 1.svg') }}" alt="">
                    </a>
                    <p class="font-medium text-lg text-gray-600">¡Bienvenido! Inicie sesión para continuar.
                    </p>
                </div>

                {{-- <div role="hidden" class="mt-12 border-t">
                    <span class="block w-max mx-auto -mt-3 px-4 text-center text-gray-500 bg-white">O</span>
                </div> --}}

                <form method="POST" action="{{ route('login') }}" class="space-y-6 py-6">
                    @csrf

                    <!-- Session Status -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <!-- Validation Errors -->
                    <x-auth-validation-errors class="mb-4" :errors="$errors" />

                    <!-- Email Address -->
                    <div>
                        <x-label for="email" :value="__('Correo electrónico')" />

                        <x-input id="email" class="block mt-1 w-full" type="email" name="email" required
                            autofocus />
                    </div>

                    <!-- Password -->
                    <div class="mt-4">
                        <x-label for="password" :value="__('Contraseña')" />

                        <x-input id="password" class="block mt-1 w-full" type="password" name="password" required
                            autocomplete="current-password" />

                        @if (Route::has('password.request'))
                            <div class="flex flex-col items-end">
                                <a class="underline text-sm text-gray-600 hover:text-gray-900 w-max p-3 -mr-3"
                                    href="{{ route('password.request') }}">
                                    <span class="text-sm tracking-wide text-blue-600">
                                        {{ __('¿Olvidó su contraseña?') }}</span>
                                </a>
                            </div>
                        @endif

                    </div>

                    <!-- Remember Me -->
                    <div class="block">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                name="remember">
                            <span class="ml-2 text-sm text-gray-600">{{ __('Mantener sesión activa') }}</span>
                        </label>
                    </div>

                    <div class="flex items-center">
                        <x-button class="btn btn-block btn-neutral font-semibold">
                            {{ __('Iniciar Sesión') }}
                        </x-button>
                    </div>
                </form>

                <div class="border-t pt-12">
                    <div class="space-y-2 text-center">
                        <img src="{{ asset('img/logo-oscuro.svg') }}" class="w-40 m-auto grayscale" alt="">
                        <span class="block text-sm tracking-wide text-gray-500">¡Nuestro equipo hace parte del
                            tuyo!</span>
                        <span class="block text-sm tracking-wide text-gray-500">© Alena Compliance, Powered by <a
                                href="https://proderi.com" class="link" target="_blank">Proderi</a>.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
