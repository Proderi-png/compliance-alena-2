<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <img class="w-64 m-auto" src="{{ asset('img/Logo Alena - 1.svg') }}" alt="">
        </x-slot>

        <!-- Mensaje informativo -->
        <div class="mb-6 text-sm text-gray-600">
            <p class="font-semibold">{{ __('¿Olvidaste tu contraseña?') }}</p>
            <p class="mt-2">
                {{ __('No hay problema. Solo indícanos tu dirección de correo electrónico y te enviaremos un enlace para restablecer tu contraseña. Este enlace te permitirá elegir una nueva contraseña.') }}
            </p>
        </div>

        <!-- Mensaje de estado (éxito) -->
        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ $value }}
            </div>
        @endsession

        <!-- Errores de validación -->
        <x-validation-errors class="mb-4" />

        <!-- Formulario -->
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Campo de correo electrónico -->
            <div class="block">
                <x-label for="email" value="{{ __('Correo Electrónico') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="email" />
                <p class="text-sm text-gray-500 mt-1">{{ __('Ingresa la dirección de correo electrónico asociada a tu cuenta.') }}</p>
            </div>

            <!-- Botón de envío -->
            <div class="flex items-center justify-end mt-6">
                <x-button class="btn bg-green-600 hover:bg-green-700 focus:bg-green-700 active:bg-green-900 text-white font-bold gap-2">
                    {{ __('Enviar Enlace de Restablecimiento') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
