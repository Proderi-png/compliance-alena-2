<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section>
        {{-- Encabezado --}}
        <x-content.card-header :title="'Acta de reunión #' . $mettingDocument->id">
            <x-button-href class="btn btn-sm btn-secondary" :href="route('metting-documents.index')">
                Volver al listado
            </x-button-href>
        </x-content.card-header>

        <x-content.card-body>
            <div class="mb-4">
                <h5 class="fw-bold mb-3">Detalles del documento</h5>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Nombre:</strong> {{ $mettingDocument->name }}</p>
                        <p><strong>Código:</strong> {{ $mettingDocument->code }}</p>
                        <p><strong>Cliente:</strong> {{ $mettingDocument->company->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Estado:</strong>
                            <span class="badge bg-info text-dark">
                                {{ $mettingDocument->status->name ?? 'Sin estado' }}
                            </span>
                        </p>

                        @php
                            $totalAssistants = $mettingDocument->assistants->count();
                            $signedCount = $mettingDocument->assistants
                                ->filter(fn($a) => isset($a->pivot->approved) && $a->pivot->approved == 1)
                                ->count();
                            $pendingCount = $totalAssistants - $signedCount;
                        @endphp

                        <p><strong>Asistentes:</strong> {{ $totalAssistants }}</p>
                        <p>
                            <span class="badge bg-success">Firmados: {{ $signedCount }}</span>
                            <span class="badge bg-secondary ms-2">Pendientes: {{ $pendingCount }}</span>
                        </p>
                    </div>
                </div>

                {{-- Tabla de firmas --}}
                <div class="mt-4">
                    <h6 class="fw-bold mb-2">Estado de firmas</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Correo</th>
                                    <th>Firma</th>
                                    <th>Fecha</th>
                                    <th>IP</th>
                                    <th>Navegador</th>
                                    <th>Dispositivo</th>
                                    <th>Comentario</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mettingDocument->assistants as $assistant)
                                    <tr>
                                        <td>{{ $assistant->fullname }}</td>
                                        <td>{{ $assistant->email }}</td>
                                        <td>
                                            @if ($assistant->pivot->approved === 1)
                                                <span class="badge bg-success">Sí</span>
                                            @elseif($assistant->pivot->approved === 0)
                                                <span class="badge bg-danger">No</span>
                                            @else
                                                <span class="badge bg-secondary">Pendiente</span>
                                            @endif
                                        </td>
                                        <td>{{ $assistant->pivot->approval_date ?? ($assistant->pivot->created_at ?? '-') }}
                                        </td>
                                        <td>{{ $assistant->pivot->ip_address ?? '-' }}</td>
                                        <td>{{ $assistant->pivot->browser ?? '-' }}</td>
                                        <td>{{ $assistant->pivot->device ?? '-' }}</td>
                                        <td>{{ $assistant->pivot->comment ?? '-' }}</td>
                                    </tr>
                                @endforeach

                                @if ($mettingDocument->assistants->isEmpty())
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No hay asistentes registrados
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </x-content.card-body>
    </x-content.section>
</x-app-layout>
