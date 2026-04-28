@props([
    'autoCloseDuration' => 3000,
    'title' => __('Seguridad de tu Cuenta'),
    'subtitle' => __('Información importante'),
    'logoSrc' => asset('img/Logo Alena - 1.svg'),
    'logoAlt' => 'Alena',
    'linkHref' => null,
    'linkText' => __('aquí'),
    'closeLabel' => __('Cerrar'),
    'timerLabel' => __('Se cerrará en'),
    'showOncePerBrowser' => false,
    'browserStorageKey' => 'security_alert_popup_seen',
])

<div x-data="timedPopup(@js($autoCloseDuration), @js($showOncePerBrowser), @js($browserStorageKey))"
     x-init="init()"
     x-show="visible"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 scale-95"
     x-transition:enter-end="opacity-100 scale-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 scale-100"
     x-transition:leave-end="opacity-0 scale-95"
     {{ $attributes->merge(['class' => 'fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center']) }}
     @mouseenter="pauseTimer()"
     @mouseleave="resumeTimer()"
     style="display: none;">

    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full mx-4 overflow-hidden border border-gray-100">
        <!-- Header Background Gradient -->
        <div class="h-1 bg-linear-to-r from-blue-500 via-purple-500 to-blue-600"></div>

        <!-- Content -->
        <div class="p-6 space-y-4">
            <!-- Logo and Header -->
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center space-x-3 flex-1">
                    <div class="flex-shrink-0">
                        <img src="{{ $logoSrc }}" alt="{{ $logoAlt }}" class="h-8 w-auto">
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">
                            {{ $title }}
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $subtitle }}</p>
                    </div>
                </div>
                <button @click="close()"
                        class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 p-1 rounded-lg transition-colors flex-shrink-0"
                        aria-label="{{ $closeLabel }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Content Items -->
            <div class="space-y-3">
                @if ($slot->hasActualContent())
                    {{ $slot }}
                @else
                    <!-- Password Reset Info -->
                    <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-lg border border-blue-100 hover:border-blue-200 transition-colors">
                        <svg class="h-5 w-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                        </svg>
                        <div class="flex-1">
                            <p class="font-semibold text-gray-900 text-sm">{{ __('¿Olvidó su contraseña?') }}</p>
                            <p class="text-gray-600 text-xs mt-1">
                                {{ __('Puede restablecerla') }}
                                @if ($linkHref)
                                    <a href="{{ $linkHref }}" class="text-blue-600 hover:text-blue-700 font-semibold underline inline">{{ $linkText }}</a>.
                                @else
                                    {{ $linkText }}.
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Password Security Recommendation -->
                    <div class="flex items-start space-x-3 p-3 bg-green-50 rounded-lg border border-green-100 hover:border-green-200 transition-colors">
                        <svg class="h-5 w-5 text-green-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 3.062v6.218c0 1.5-.537 2.923-1.425 4.02-.907 1.124-2.243 1.845-3.74 1.845H7.612c-1.497 0-2.833-.721-3.74-1.845C2.805 15.128 2.268 13.706 2.268 12.206V9.517a3.066 3.066 0 012.812-3.062zM9.5 6.5a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"></path>
                        </svg>
                        <div class="flex-1">
                            <p class="font-semibold text-gray-900 text-sm">{{ __('Cambie su contraseña regularmente') }}</p>
                            <p class="text-gray-600 text-xs mt-1">{{ __('Le recomendamos cambiar su contraseña cada 90 días para mantener su cuenta segura.') }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Progress Bar -->
            <div class="pt-2">
                <div class="w-full bg-gray-200 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-linear-to-r from-blue-500 to-purple-500 h-full rounded-full transition-all"
                         :style="`width: ${progress}%`"></div>
                </div>
            </div>

            <!-- Footer -->
            <div class="flex items-center justify-between pt-2 border-t border-gray-200">
                <span class="text-xs font-medium text-gray-500" x-text="`{{ $timerLabel }} ${Math.ceil(remainingTime / 1000)}s`"></span>
                <button @click="close()"
                        class="px-3 py-1.5 text-xs font-semibold text-gray-700 hover:text-gray-900 hover:bg-gray-200 rounded-md transition-all duration-200">
                    {{ $closeLabel }}
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function timedPopup(duration, showOncePerBrowser, browserStorageKey) {
        return {
            visible: false,
            autoCloseDuration: duration,
            remainingTime: duration,
            startTime: null,
            timerInterval: null,
            isPaused: false,
            showOncePerBrowser: showOncePerBrowser,
            browserStorageKey: browserStorageKey,

            init() {
                if (this.showOncePerBrowser && this.hasBeenShownInBrowser()) {
                    return;
                }

                this.show();
            },

            show() {
                this.visible = true;
                this.markAsShownInBrowser();
                this.remainingTime = this.autoCloseDuration;
                this.startTime = Date.now();
                this.startTimer();
            },

            close() {
                this.visible = false;
                this.clearTimer();
            },

            startTimer() {
                this.timerInterval = setInterval(() => {
                    if (!this.isPaused) {
                        const elapsed = Date.now() - this.startTime;
                        this.remainingTime = Math.max(0, this.autoCloseDuration - elapsed);
                        this.progress = 100 - (this.remainingTime / this.autoCloseDuration) * 100;

                        if (this.remainingTime <= 0) {
                            this.close();
                        }
                    }
                }, 100);
            },

            clearTimer() {
                if (this.timerInterval) {
                    clearInterval(this.timerInterval);
                    this.timerInterval = null;
                }
            },

            pauseTimer() {
                this.isPaused = true;
            },

            resumeTimer() {
                if (this.visible) {
                    this.isPaused = false;
                    this.startTime = Date.now() - (this.autoCloseDuration - this.remainingTime);
                }
            },

            hasBeenShownInBrowser() {
                if (! this.showOncePerBrowser) {
                    return false;
                }

                try {
                    return window.localStorage.getItem(this.browserStorageKey) === '1';
                } catch (error) {
                    return false;
                }
            },

            markAsShownInBrowser() {
                if (! this.showOncePerBrowser) {
                    return;
                }

                try {
                    window.localStorage.setItem(this.browserStorageKey, '1');
                } catch (error) {
                    // Ignorar bloqueo de storage por navegador/políticas.
                }
            },

            progress: 0
        };
    }
</script>
