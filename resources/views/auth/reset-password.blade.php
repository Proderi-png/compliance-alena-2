<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <img class="w-64 m-auto" src="{{ asset('img/Logo Alena - 1.svg') }}" alt="">
        </x-slot>

        <!-- Mensaje informativo -->
        <div class="mb-6 text-sm text-gray-600">
            <p class="font-semibold">{{ __('Restablecer Contraseña') }}</p>
            <p class="mt-2">
                {{ __('Por favor, ingresa tu dirección de correo electrónico y una nueva contraseña para tu cuenta. Asegúrate de que la contraseña sea segura y fácil de recordar.') }}
            </p>
        </div>

        <!-- Errores de validación -->
        <x-validation-errors class="mb-4" />

        <!-- Formulario -->
        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <!-- Token oculto -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Campo de correo electrónico -->
            <div class="block">
                <x-label for="email" value="{{ __('Correo Electrónico') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
                <p class="text-sm text-gray-500 mt-1">{{ __('Ingresa la dirección de correo electrónico asociada a tu cuenta.') }}</p>
            </div>

            <!-- Campo de nueva contraseña -->
            <div class="mt-4">
                <x-label for="password" value="{{ __('Nueva Contraseña') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                <p class="text-sm text-gray-500 mt-1">{{ __('Ingresa una nueva contraseña segura. Recomendamos usar al menos 8 caracteres, incluyendo letras, números y símbolos.') }}</p>
            </div>

            <!-- Campo de confirmación de contraseña -->
            <div class="mt-4">
                <x-label for="password_confirmation" value="{{ __('Confirmar Contraseña') }}" />
                <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                <p class="text-sm text-gray-500 mt-1">{{ __('Confirma tu nueva contraseña para asegurarte de que coincida.') }}</p>
            </div>

            <!-- Botón de restablecimiento -->
            <div class="flex items-center justify-end mt-6">
                <x-button class="btn bg-green-600 hover:bg-green-700 focus:bg-green-700 active:bg-green-900 text-white font-bold gap-2">
                    {{ __('Restablecer Contraseña') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
