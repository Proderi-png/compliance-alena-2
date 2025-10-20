<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section>
        {{-- Encabezado --}}
        <x-content.card-header :title="'Acta de reunión #' . $mettingDocument->id">
            <x-button-href class="btn btn-primary btn-sm" :href="route('metting-documents.index')">
                ← Volver al listado
            </x-button-href>
        </x-content.card-header>

        <x-content.card-body>
            {{-- Tarjetas lado a lado --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                {{-- Tarjeta de identificación (izquierda) --}}
                <div class="card bg-base-100 shadow-xl">
                    <div class="card-body">
                        <h2 class="card-title text-primary">Identificación del Acta</h2>
                        <div class="space-y-2">
                            <p><span class="font-semibold">ID:</span> {{ $mettingDocument->id }}</p>
                            <p><span class="font-semibold">Nombre:</span> {{ $mettingDocument->name }}</p>
                            <p><span class="font-semibold">Código:</span> {{ $mettingDocument->code }}</p>
                            <p><span class="font-semibold">Cliente:</span> {{ $mettingDocument->company->name }}</p>
                            <p><span class="font-semibold">Creado:</span>
                                {{ $mettingDocument->created_at?->format('d/m/Y') ?? '-' }}</p>
                            <p><span class="font-semibold">Estado:</span>
                                {{ $mettingDocument->status->name ?? 'Sin estado' }}</p>
                        </div>
                        <div class="card-actions justify-end mt-4">
                            <a href="{{ route('metting-documents.test', $mettingDocument->code) }}"
                               class="btn btn-primary btn-sm">
                                Actualizar Estado del Acta
                            </a>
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
                            <progress class="progress progress-success w-full"
                                      value="{{ $percent }}"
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
                                        <td>{{ $assistant->pivot->approval_date ?? ($assistant->pivot->created_at ?? '-') }}</td>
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
        </x-content.card-body>
    </x-content.section>
</x-app-layout>
