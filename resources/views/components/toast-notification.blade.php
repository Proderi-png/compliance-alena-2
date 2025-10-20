<div x-data="toastNotification()"
     x-init="init()"
     @notify.window="show($event.detail)"
     @mouseenter="pauseTimer()"
     @mouseleave="resumeTimer()"
     class="toast toast-top toast-end z-50"
     style="display: none;"
     x-show="visible"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 transform translate-x-full"
     x-transition:enter-end="opacity-100 transform translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
    <div class="alert" :class="alertClass">
        <span x-text="message"></span>
    </div>
</div>

<script>
    function toastNotification() {
        return {
            visible: false,
            message: '',
            alertClass: 'alert-info',
            timeout: null,
            remainingTime: 8000,
            startTime: null,

            init() {
                // Escuchar eventos de Livewire
                if (window.Livewire) {
                    Livewire.on('toast', (data) => {
                        this.show({
                            message: data[0].title || data[0].text,
                            type: data[0].icon
                        });
                    });

                    Livewire.on('alert', (data) => {
                        this.show({
                            message: data[0].text || data[0].title,
                            type: data[0].icon
                        });
                    });
                }
            },

            show(data) {
                // Limpiar timeout anterior si existe
                if (this.timeout) {
                    clearTimeout(this.timeout);
                }

                this.message = data.message || data.title || '';

                // Mapear tipos de SweetAlert a clases de DaisyUI
                const typeMap = {
                    'success': 'alert-success',
                    'error': 'alert-error',
                    'warning': 'alert-warning',
                    'info': 'alert-info'
                };

                this.alertClass = typeMap[data.type] || 'alert-info';
                this.visible = true;
                this.remainingTime = 8000;
                this.startTimer();
            },

            startTimer() {
                this.startTime = Date.now();
                this.timeout = setTimeout(() => {
                    this.visible = false;
                }, this.remainingTime);
            },

            pauseTimer() {
                if (this.timeout) {
                    clearTimeout(this.timeout);
                    this.remainingTime -= Date.now() - this.startTime;
                }
            },

            resumeTimer() {
                if (this.remainingTime > 0) {
                    this.startTimer();
                }
            }
        }
    }
</script>
