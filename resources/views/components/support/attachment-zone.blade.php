{{--
    Zona de adjuntos del ticket: arrastrar y soltar + herramientas de captura + tarjetas de archivos.
    Debe ir dentro de un componente Livewire con WithFileUploads, `public array $captures`
    y un método removeCapture(int $index). Los archivos se suben con $wire.uploadMultiple('captures', ...).
--}}
@props(['files' => [], 'removeMethod' => 'removeCapture'])

@php
    use App\Models\Support\Setting;
    use App\Services\Support\TicketAttachmentService;

    $maxFiles = (int) Setting::get('attachments_max_files');
    $maxKb = (int) Setting::get('attachments_max_kb');
    $extensions = array_keys(TicketAttachmentService::ALLOWED);
    $accept = collect($extensions)->map(fn ($e) => '.'.$e)->implode(',');
    $maxMb = rtrim(rtrim(number_format($maxKb / 1024, 1, '.', ''), '0'), '.');

    $kindOf = function (string $name): string {
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        return match (true) {
            in_array($ext, ['png', 'jpg', 'jpeg'], true) => 'image',
            in_array($ext, ['webm', 'mp4'], true) => 'video',
            $ext === 'pdf' => 'pdf',
            default => 'file',
        };
    };
    $humanSize = function (int $bytes): string {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1, ',', '.').' MB';
        }

        return max(1, (int) round($bytes / 1024)).' KB';
    };
@endphp

<div
    x-data="{
        max: @js($maxFiles),
        maxKb: @js($maxKb),
        allowed: @js($extensions),
        drag: false,
        uploading: false,
        progress: 0,
        error: '',
        current() { return Array.isArray($wire.captures) ? $wire.captures.length : 0; },
        pick(event) { this.add(event.target.files); event.target.value = ''; },
        add(list) {
            this.error = '';
            const files = Array.from(list || []);
            if (!files.length) return;

            const room = this.max - this.current();
            const ok = [];
            const problems = [];

            for (const file of files) {
                const ext = (file.name.split('.').pop() || '').toLowerCase();
                if (!this.allowed.includes(ext)) {
                    problems.push('«' + file.name + '» no es un tipo de archivo permitido.');
                } else if (file.size <= 0) {
                    problems.push('«' + file.name + '» está vacío.');
                } else if (file.size > this.maxKb * 1024) {
                    problems.push('«' + file.name + '» supera el tamaño máximo de {{ $maxMb }} MB.');
                } else if (ok.length >= room) {
                    if (!problems.some((p) => p.startsWith('Solo puedes'))) {
                        problems.push('Solo puedes adjuntar hasta ' + this.max + ' archivos.');
                    }
                } else {
                    ok.push(file);
                }
            }

            if (problems.length) this.error = problems.join(' ');
            if (!ok.length) return;

            this.uploading = true;
            this.progress = 0;
            $wire.uploadMultiple('captures', ok,
                () => { this.uploading = false; },
                (errors) => {
                    this.uploading = false;
                    let detail = '';
                    try {
                        const bag = (errors && errors.errors) || {};
                        const first = Object.values(bag)[0];
                        detail = Array.isArray(first) ? first[0] : '';
                    } catch (e) {}
                    this.error = detail || 'No se pudo subir el archivo. Revisa su tamaño y vuelve a intentarlo.';
                },
                (event) => { this.progress = event.detail.progress; }
            );
        },
    }"
    class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-950/5 sm:p-6"
>
    <div class="mb-3">
        <h3 class="text-base font-semibold text-gray-950">{{ __('Adjuntos') }}</h3>
        <p class="text-sm text-gray-500">{{ __('Opcional. Una captura o un video ayudan a resolver más rápido.') }}</p>
    </div>

    {{-- Zona de soltar archivos --}}
    <div role="button" tabindex="0"
         x-on:click="$refs.input.click()"
         x-on:keydown.enter.prevent="$refs.input.click()"
         x-on:keydown.space.prevent="$refs.input.click()"
         x-on:dragover.prevent="drag = true"
         x-on:dragleave.prevent="drag = false"
         x-on:drop.prevent="drag = false; add($event.dataTransfer.files)"
         x-bind:class="drag ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300 bg-gray-50 hover:border-indigo-400 hover:bg-indigo-50/50'"
         aria-label="{{ __('Elegir archivos para adjuntar') }}"
         class="flex cursor-pointer flex-col items-center justify-center gap-1 rounded-lg border-2 border-dashed px-4 py-6 text-center transition focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
        <svg class="h-9 w-9 text-indigo-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/>
        </svg>
        <p class="text-sm font-medium text-gray-700">
            <span x-show="!drag">{{ __('Arrastra archivos aquí o haz clic para elegir') }}</span>
            <span x-show="drag" x-cloak>{{ __('Suelta los archivos para adjuntarlos') }}</span>
        </p>
        <p class="text-xs text-gray-500">
            {{ __('PDF, Word, Excel, PowerPoint, JPG, PNG, ZIP, RAR, WEBM o MP4. Máx.') }}
            {{ $maxFiles }} {{ __('archivos de') }} {{ $maxMb }} MB.
        </p>
        <input type="file" multiple x-ref="input" class="hidden" accept="{{ $accept }}" x-on:change="pick($event)" tabindex="-1">
    </div>

    {{-- Progreso de subida --}}
    <div x-show="uploading" x-cloak class="mt-3" role="status" aria-live="polite">
        <div class="mb-1 flex justify-between text-xs text-gray-600">
            <span>{{ __('Subiendo…') }}</span>
            <span x-text="progress + '%'"></span>
        </div>
        <div class="h-2 overflow-hidden rounded-full bg-gray-200">
            <div class="h-full rounded-full bg-indigo-600 transition-all" x-bind:style="'width:' + progress + '%'"></div>
        </div>
    </div>

    <p x-show="error" x-cloak x-text="error" class="mt-3 text-sm text-red-600" role="alert"></p>

    {{-- Herramientas de captura --}}
    <div class="mt-4 border-t border-gray-100 pt-4" x-data x-show="!!(navigator.mediaDevices && navigator.mediaDevices.getDisplayMedia)" x-cloak>
        <p class="mb-2 text-xs font-medium uppercase tracking-wide text-gray-500">{{ __('O captura tu pantalla') }}</p>
        <x-support.capture-tools />
    </div>

    {{-- Archivos adjuntos --}}
    @if (count($files))
        <ul class="mt-4 grid gap-2 sm:grid-cols-2" aria-label="{{ __('Archivos adjuntos') }}">
            @foreach ($files as $i => $file)
                @php
                    $name = $file->getClientOriginalName();
                    $kind = $kindOf($name);
                    try { $size = $humanSize((int) $file->getSize()); } catch (\Throwable) { $size = ''; }
                @endphp
                <li wire:key="attachment-{{ $i }}" class="flex items-center gap-3 rounded-lg border border-gray-200 bg-white p-2.5">
                    <span @class([
                        'flex h-10 w-10 shrink-0 items-center justify-center rounded-lg',
                        'bg-sky-100 text-sky-600' => $kind === 'image',
                        'bg-purple-100 text-purple-600' => $kind === 'video',
                        'bg-red-100 text-red-600' => $kind === 'pdf',
                        'bg-gray-100 text-gray-600' => $kind === 'file',
                    ])>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            @if ($kind === 'image')
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Zm10.5-11.25h.008v.008h-.008V9.75Z"/>
                            @elseif ($kind === 'video')
                                <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9A2.25 2.25 0 0 0 13.5 5.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z"/>
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                            @endif
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-medium text-gray-800" title="{{ $name }}">{{ $name }}</span>
                        @if ($size !== '')
                            <span class="block text-xs text-gray-500">{{ $size }}</span>
                        @endif
                    </span>
                    <button type="button" wire:click="{{ $removeMethod }}({{ $i }})"
                            aria-label="{{ __('Quitar') }} {{ $name }}" title="{{ __('Quitar') }}"
                            class="shrink-0 rounded-md p-1.5 text-gray-400 transition hover:bg-red-50 hover:text-red-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </li>
            @endforeach
        </ul>
    @endif
</div>
