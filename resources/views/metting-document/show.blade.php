<x-app-layout>
    <x-message-success class="mb-4" />
    <x-message-error class="mb-4" />

    <x-content.section>
        {{-- Encabezado --}}
        <x-content.card-header :title="'Acta de reunión #' . $mettingDocument->id">
            <div class="flex gap-2">
                {{-- Mostrar botones solo si NO está completada (status_id != 3) --}}
                @if ($mettingDocument->status_id != 3)
                    {{-- Botón para reenviar SOLO a pendientes de firma --}}
                    <form action="{{ route('metting-documents.resend-pending', $mettingDocument->code) }}" method="GET"
                        class="inline">
                        <button type="submit" class="btn btn-accent btn-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Recordar Pendientes
                        </button>
                    </form>
                @else
                    <div class="badge badge-success gap-4 p-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Acta Completada
                    </div>
                @endif
                <x-button-href class="btn btn-primary btn-sm" :href="route('metting-documents.index')">
                    ← Volver al listado
                </x-button-href>
            </div>
        </x-content.card-header>

        <x-content.card-body>
            {{-- Tarjetas lado a lado --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                {{-- Tarjeta de identificación (izquierda) --}}
                <div class="card bg-base-100 shadow-xl">
                    <div class="card-body">
                        <h2 class="card-title text-primary">Identificación del Acta</h2>
                        <div class="space-y-2">
                            <p><span class="font-semibold">Nombre:</span> {{ $mettingDocument->name }}</p>
                            <p><span class="font-semibold">Código:</span> {{ $mettingDocument->code }}</p>
                            <p><span class="font-semibold">Cliente:</span> {{ $mettingDocument->company->name }}</p>
                            <p><span class="font-semibold">Creado:</span>
                                {{ $mettingDocument->created_at?->format('d/m/Y') ?? '-' }}</p>
                            <p><span class="font-semibold">Estado:</span>
                                {{ $mettingDocument->status->name ?? 'Sin estado' }}</p>
                        </div>
                        <div class="card-actions justify-end mt-4">
                            {{-- Descarga disponible siempre, aunque falten firmas --}}
                            <a href="{{ route('metting-documents.download-pdf', $mettingDocument->code) }}"
                                class="btn btn-outline btn-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                {{ $mettingDocument->status_id == 3 ? 'Descargar PDF' : 'Descargar PDF (borrador)' }}
                            </a>
                            @if ($mettingDocument->status_id == 3)
                                {{-- Botón para enviar PDF cuando está completada --}}
                                <form action="{{ route('metting-documents.send-pdf', $mettingDocument->code) }}" method="GET" class="inline">
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        Enviar Acta Firmada (PDF)
                                    </button>
                                </form>
                            @else
                                {{-- Botón para actualizar estado cuando NO está completada --}}
                                <a href="{{ route('metting-documents.test', $mettingDocument->code) }}"
                                    class="btn btn-primary btn-sm">
                                    Actualizar Estado del Acta
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Resumen y estadísticas (derecha) --}}
                <div class="card bg-base-100 shadow-xl">
                    <div class="card-body">
                        <h2 class="card-title text-primary">Resumen</h2>
                        @php
                            $totalAssistants = $mettingDocument->assistants->count();
                            $signedCount = $mettingDocument->assistants
                                ->filter(fn($a) => isset($a->pivot->approved) && $a->pivot->approved == 1)
                                ->count();
                            $pendingCount = $totalAssistants - $signedCount;
                            $percent = $totalAssistants > 0 ? round(($signedCount / $totalAssistants) * 100) : 0;
                        @endphp

                        <div class="stats stats-vertical lg:stats-horizontal shadow bg-base-200 w-full">
                            <div class="stat">
                                <div class="stat-title">Progreso</div>
                                <div class="stat-value text-success">{{ $percent }}%</div>
                                <div class="stat-desc">Firmas completadas</div>
                            </div>

                            <div class="stat">
                                <div class="stat-title">Total</div>
                                <div class="stat-value text-primary">{{ $totalAssistants }}</div>
                                <div class="stat-desc">Asistentes</div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <progress class="progress progress-success w-full" value="{{ $percent }}"
                                max="100"></progress>
                            <div class="flex gap-2 mt-3">
                                <div class="badge badge-success gap-2">
                                    Firmados: {{ $signedCount }}
                                </div>
                                <div class="badge badge-ghost gap-2">
                                    Pendientes: {{ $pendingCount }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabla de firmas mejorada --}}
            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h2 class="card-title text-primary mb-4">Estado de firmas</h2>
                    <div class="overflow-x-auto">
                        <table class="table w-full">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Correo</th>
                                    <th class="text-center">Firma</th>
                                    <th>Fecha</th>
                                    <th>IP</th>
                                    <th>Navegador</th>
                                    <th>Dispositivo</th>
                                    <th>Comentario</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($mettingDocument->assistants as $assistant)
                                    <tr>
                                        <td class="font-semibold">{{ $assistant->fullname }}</td>
                                        <td class="break-all">{{ $assistant->email }}</td>
                                        <td class="text-center">
                                            @if ($assistant->pivot->approved === 1)
                                                <span class="badge badge-success">Firmado</span>
                                            @elseif($assistant->pivot->approved === 0)
                                                <span class="badge badge-error">Rechazado</span>
                                            @else
                                                <span class="badge badge-ghost">Pendiente</span>
                                            @endif
                                        </td>
                                        <td>{{ $assistant->pivot->approval_date ?? ($assistant->pivot->created_at ?? '-') }}
                                        </td>
                                        <td class="break-all">{{ $assistant->pivot->ip_address ?? '-' }}</td>
                                        <td>{{ $assistant->pivot->browser ?? '-' }}</td>
                                        <td>{{ $assistant->pivot->device ?? '-' }}</td>
                                        <td class="break-all">{{ $assistant->pivot->comment ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-base-content/50 py-8">
                                            No hay asistentes registrados
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Galería de fotos de evidencia --}}
            @if ($mettingDocument->evidences->count())
                <div class="card bg-base-100 shadow-xl mt-6" x-data="{ open: false, activeUrl: null }">
                    <div class="card-body">
                        <h2 class="card-title text-primary mb-4">Fotos de evidencia</h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                            @foreach ($mettingDocument->evidences as $evidence)
                                <button type="button"
                                    class="aspect-square overflow-hidden rounded-lg border border-base-300"
                                    @click="open = true; activeUrl = '{{ $evidence->url }}'">
                                    <img src="{{ $evidence->url }}" alt="{{ $evidence->original_name }}"
                                        class="w-full h-full object-cover hover:opacity-80 transition"
                                        loading="lazy">
                                </button>
                            @endforeach
                        </div>

                        {{-- Lightbox simple, sin dependencias externas --}}
                        <div x-show="open" x-cloak
                            class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4"
                            @click="open = false" @keydown.escape.window="open = false">
                            <img :src="activeUrl" class="max-h-[90vh] max-w-full rounded shadow-xl" @click.stop>
                        </div>
                    </div>
                </div>
            @endif
        </x-content.card-body>
    </x-content.section>

    @push('scripts')
        <script>
            async function sendSignatureEmails(event) {
                // Prevenir comportamiento por defecto
                event.preventDefault();

                // Confirmación antes de enviar
                const confirmed = confirm('¿Está seguro de que desea enviar los correos de firma a todos los asistentes?');

                if (!confirmed) return;

                // Mostrar loading
                const button = event.target.closest('button');
                const originalContent = button.innerHTML;
                button.disabled = true;
                button.innerHTML = '<span class="loading loading-spinner"></span> Enviando...';

                try {
                    const response = await fetch(
                        '{{ route('metting-documents.send-emails', $mettingDocument->code) }}', {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                    const data = await response.json();

                    if (data.success) {
                        // Mostrar mensaje de éxito
                        alert(
                            `✓ ${data.message}\n\nCorreos enviados: ${data.emails_sent}\nTotal de asistentes: ${data.total_assistants}`);

                        // Recargar la página para actualizar el estado
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        throw new Error(data.message || 'Error al enviar los correos');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('✗ Error al enviar los correos: ' + error.message);
                } finally {
                    // Restaurar botón
                    button.disabled = false;
                    button.innerHTML = originalContent;
                }
            }
        </script>
    @endpush
</x-app-layout>
