{{--
    Herramientas de captura: pantalla (PNG) y grabación de video (máx. 1 min).
    Debe ir dentro de un componente Livewire con WithFileUploads y `public array $captures`.
    El resultado se sube con $wire.uploadMultiple('captures', [file], ok, err).
    Para que el fallback html2canvas oculte elementos, márcalos con data-capture-hide.
--}}
<div
    x-data="{
        supported: !!(navigator.mediaDevices && navigator.mediaDevices.getDisplayMedia),
        recording: false,
        busy: false,
        seconds: 0,
        error: '',
        info: '',
        recorder: null,
        stream: null,
        timer: null,
        chunks: [],
        maxSeconds: 60,

        stamp() {
            const d = new Date(), p = (n) => String(n).padStart(2, '0');
            return d.getFullYear() + p(d.getMonth() + 1) + p(d.getDate()) + '-' + p(d.getHours()) + p(d.getMinutes()) + p(d.getSeconds());
        },
        clock() {
            const p = (n) => String(n).padStart(2, '0');
            return p(Math.floor(this.seconds / 60)) + ':' + p(this.seconds % 60);
        },
        fail(e) {
            this.busy = false;
            if (e && (e.name === 'NotAllowedError' || e.name === 'AbortError')) {
                this.error = 'No se compartió la pantalla. Si quieres capturar, acepta el permiso del navegador.';
            } else if (e && e.name === 'NotSupportedError') {
                this.error = 'Tu navegador no permite esta función.';
            } else {
                this.error = 'No se pudo completar la acción. Inténtalo de nuevo.';
            }
        },
        send(file) {
            this.busy = true;
            this.info = 'Adjuntando ' + file.name + '…';
            $wire.uploadMultiple('captures', [file],
                () => { this.busy = false; this.info = file.name + ' adjuntado al ticket.'; },
                () => { this.busy = false; this.info = ''; this.error = 'No se pudo adjuntar el archivo. Revisa que no supere el tamaño permitido.'; }
            );
        },
        stopStream() {
            if (this.stream) { this.stream.getTracks().forEach((t) => t.stop()); }
            this.stream = null;
        },
        hidden(on) {
            document.querySelectorAll('[data-capture-hide]').forEach((el) => {
                if (on) { el.dataset.prevDisplay = el.style.display; el.style.display = 'none'; }
                else { el.style.display = el.dataset.prevDisplay || ''; delete el.dataset.prevDisplay; }
            });
        },
        async loadHtml2canvas() {
            if (window.html2canvas) return window.html2canvas;
            await new Promise((ok, ko) => {
                const s = document.createElement('script');
                s.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js';
                s.integrity = 'sha384-ZZ1pncU3bQe8y31yfZdMFdSpttDoPmOZg2wguVK9almUodir1PghgT0eY7Mrty8H'; s.crossOrigin = 'anonymous'; s.onload = ok; s.onerror = ko;
                document.head.appendChild(s);
            });
            return window.html2canvas;
        },
        toFile(canvas) {
            return new Promise((ok, ko) => canvas.toBlob((b) => b ? ok(new File([b], 'captura-' + this.stamp() + '.png', { type: 'image/png' })) : ko(new Error('blob')), 'image/png'));
        },
        async screenshot() {
            this.error = ''; this.info = '';
            if (this.busy || this.recording) return;
            this.busy = true;
            let stream = null;
            try {
                if (navigator.mediaDevices && navigator.mediaDevices.getDisplayMedia) {
                    stream = await navigator.mediaDevices.getDisplayMedia({ video: true, audio: false, preferCurrentTab: true });
                    const video = document.createElement('video');
                    video.srcObject = stream; video.muted = true;
                    await video.play();
                    await new Promise((r) => setTimeout(r, 300));
                    const canvas = document.createElement('canvas');
                    canvas.width = video.videoWidth; canvas.height = video.videoHeight;
                    canvas.getContext('2d').drawImage(video, 0, 0);
                    stream.getTracks().forEach((t) => t.stop()); stream = null;
                    this.send(await this.toFile(canvas));
                } else {
                    this.hidden(true);
                    await new Promise((r) => setTimeout(r, 100));
                    const h2c = await this.loadHtml2canvas();
                    const canvas = await h2c(document.body, { useCORS: true, logging: false });
                    this.hidden(false);
                    this.send(await this.toFile(canvas));
                }
            } catch (e) {
                if (stream) stream.getTracks().forEach((t) => t.stop());
                this.hidden(false);
                this.fail(e);
            }
        },
        async startRecording() {
            this.error = ''; this.info = '';
            if (this.busy || this.recording) return;
            try {
                this.stream = await navigator.mediaDevices.getDisplayMedia({ video: true, audio: false });
                const types = ['video/webm;codecs=vp8', 'video/webm;codecs=vp9', 'video/webm'];
                const mime = types.find((t) => window.MediaRecorder && MediaRecorder.isTypeSupported(t));
                if (!mime) { this.stopStream(); this.error = 'Tu navegador no puede grabar video.'; return; }

                this.chunks = [];
                this.recorder = new MediaRecorder(this.stream, { mimeType: mime, videoBitsPerSecond: 1000000 });
                this.recorder.ondataavailable = (ev) => { if (ev.data && ev.data.size) this.chunks.push(ev.data); };
                this.recorder.onstop = () => {
                    clearInterval(this.timer); this.timer = null;
                    this.recording = false;
                    this.stopStream();
                    if (!this.chunks.length) { this.error = 'La grabación quedó vacía.'; return; }
                    const blob = new Blob(this.chunks, { type: 'video/webm' });
                    this.chunks = [];
                    this.send(new File([blob], 'grabacion-' + this.stamp() + '.webm', { type: 'video/webm' }));
                };
                // Si el usuario detiene el uso compartido desde el navegador.
                this.stream.getVideoTracks()[0].addEventListener('ended', () => this.stopRecording());

                this.seconds = 0;
                this.recording = true;
                this.recorder.start(1000);
                this.timer = setInterval(() => {
                    this.seconds++;
                    if (this.seconds >= this.maxSeconds) this.stopRecording();
                }, 1000);
            } catch (e) {
                this.stopStream();
                this.recording = false;
                this.fail(e);
            }
        },
        stopRecording() {
            if (this.recorder && this.recorder.state !== 'inactive') this.recorder.stop();
        },
    }"
    x-on:beforeunload.window="stopStream()"
    class="space-y-2"
>
    <template x-if="supported">
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" x-show="!recording" x-on:click="screenshot()" x-bind:disabled="busy"
                    class="inline-flex items-center gap-1.5 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 disabled:opacity-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z"/></svg>
                {{ __('Capturar pantalla') }}
            </button>

            <button type="button" x-show="!recording" x-on:click="startRecording()" x-bind:disabled="busy"
                    class="inline-flex items-center gap-1.5 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 disabled:opacity-50">
                <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>
                {{ __('Grabar video (máx. 1 min)') }}
            </button>

            <div x-show="recording" x-cloak class="flex items-center gap-3">
                <span class="inline-flex items-center gap-2 text-sm font-medium text-red-600" role="status" aria-live="polite">
                    <span class="h-2.5 w-2.5 animate-pulse rounded-full bg-red-600"></span>
                    {{ __('Grabando') }} <span x-text="clock()"></span> / 01:00
                </span>
                <button type="button" x-on:click="stopRecording()"
                        class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-500">
                    {{ __('Detener') }}
                </button>
            </div>
        </div>
    </template>

    <p x-show="busy" x-cloak class="text-sm text-gray-600" role="status">{{ __('Procesando…') }}</p>
    <p x-show="info && !busy" x-cloak x-text="info" class="text-sm text-green-700" role="status"></p>
    <p x-show="error" x-cloak x-text="error" class="text-sm text-red-600" role="alert"></p>
</div>
