<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section>
        {{-- Encabezado --}}
        <x-content.card-header :title="'Acta de reunión #' . $mettingDocument->id">
            <x-button-href class="btn btn-sm btn-outline-secondary" :href="route('metting-documents.index')">
                ← Volver al listado
            </x-button-href>
        </x-content.card-header>

        <x-content.card-body>
            <div class="row g-4 mb-4">
                {{-- Tarjeta de identificación (izquierda) --}}
                <div class="col-lg-4">
                    <div class="card shadow-sm h-100 border-0">
                        <div class="card-body">
                            <h5 class="fw-bold text-primary mb-3">Identificación del Acta</h5>
                            <p class="mb-1"><strong>ID:</strong> {{ $mettingDocument->id }}</p>
                            <p class="mb-1"><strong>Nombre:</strong> {{ $mettingDocument->name }}</p>
                            <p class="mb-1"><strong>Código:</strong> {{ $mettingDocument->code }}</p>
                            <p class="mb-1"><strong>Cliente:</strong> {{ $mettingDocument->company->name }}</p>
                            <p class="mb-1"><strong>Creado:</strong>
                                {{ $mettingDocument->created_at?->format('d/m/Y') ?? '-' }}</p>
                            <p class="mb-0"><strong>Estado:</strong>
                                {{ $mettingDocument->status->name ?? 'Sin estado' }}</p>
                            <a href="{{ route('metting-documents.test', $mettingDocument->code) }}" class="btn btn-sm btn-primary mt-3">Actualizar Estado del Acta</a>
                        </div>
                    </div>
                </div>

                {{-- Resumen y estadísticas (derecha) --}}
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5 class="fw-bold text-primary mb-3">Resumen</h5>
                            @php
                                $totalAssistants = $mettingDocument->assistants->count();
                                $signedCount = $mettingDocument->assistants
                                    ->filter(fn($a) => isset($a->pivot->approved) && $a->pivot->approved == 1)
                                    ->count();
                                $pendingCount = $totalAssistants - $signedCount;
                                $percent = $totalAssistants > 0 ? round(($signedCount / $totalAssistants) * 100) : 0;
                            @endphp

                            <div class="d-flex align-items-center mb-3">
                                <div class="me-3">
                                    <div class="fs-2 fw-bold">{{ $percent }}%</div>
                                    <div class="text-muted small">Firmas completadas</div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="progress" style="height:10px">
                                        <div class="progress-bar bg-success" role="progressbar"
                                            style="width: {{ $percent }}%" aria-valuenow="{{ $percent }}"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="mt-2 small">
                                        <span class="badge bg-success me-2">Firmados: {{ $signedCount }}</span>
                                        <span class="badge bg-secondary">Pendientes: {{ $pendingCount }}</span>
                                    </div>
                                </div>
                            </div>

                            <p class="mb-0"><strong>Asistentes totales:</strong> {{ $totalAssistants }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabla de firmas mejorada --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold text-primary mb-3">Estado de firmas</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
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
                                        <td class="fw-semibold">{{ $assistant->fullname }}</td>
                                        <td class="text-break">{{ $assistant->email }}</td>
                                        <td class="text-center">
                                            @if ($assistant->pivot->approved === 1)
                                                <span class="badge bg-success">Firmado</span>
                                            @elseif($assistant->pivot->approved === 0)
                                                <span class="badge bg-danger">Rechazado</span>
                                            @else
                                                <span class="badge bg-secondary">Pendiente</span>
                                            @endif
                                        </td>
                                        <td>{{ $assistant->pivot->approval_date ?? ($assistant->pivot->created_at ?? '-') }}
                                        </td>
                                        <td class="text-break">{{ $assistant->pivot->ip_address ?? '-' }}</td>
                                        <td>{{ $assistant->pivot->browser ?? '-' }}</td>
                                        <td>{{ $assistant->pivot->device ?? '-' }}</td>
                                        <td class="text-break">{{ $assistant->pivot->comment ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-3">No hay asistentes
                                            registrados</td>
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
