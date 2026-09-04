@php
    $aiResponse = $record->ai_response ?? [];
    $conceptoFinal = strtoupper((string) data_get($aiResponse, 'concepto_final', ''));
    $conceptoColor = match ($conceptoFinal) {
        'FAVORABLE' => 'badge-success',
        'DESFAVORABLE' => 'badge-error',
        'REVISION' => 'badge-warning',
        default => 'badge-ghost',
    };
    $sujetos = data_get($aiResponse, 'sujetos', []) ?: [];
    $archivos = collect(data_get($aiResponse, 'archivos', []) ?: [])
        ->map(fn($archivo) => is_array($archivo) ? ($archivo['url'] ?? $archivo['link'] ?? null) : $archivo)
        ->filter()
        ->values();
@endphp

<div class="space-y-3">
    {{-- Header --}}
    <div class="bg-base-100 text-base-content rounded-lg p-4 shadow-lg">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="bg-base-100/20 backdrop-blur-sm rounded-xl p-2">
                    <x-heroicon-o-cpu-chip class="h-6 w-6" />
                </div>
                <div>
                    <h3 class="font-bold text-xl">Respuesta del Agente IA</h3>
                    <p class="text-xs opacity-80">Revise la información antes de aprobar o rechazar</p>
                </div>
            </div>
            <div class="badge badge-md bg-base-100/30 backdrop-blur-sm border-base-100/50 font-mono font-bold text-xs">
                {{ $record->code }}
            </div>
        </div>
    </div>

    {{-- Concepto final --}}
    <div class="card bg-base-100 shadow-md">
        <div class="card-body p-4">
            <h4 class="card-title text-base flex items-center gap-2 mb-3">
                <x-heroicon-o-scale class="h-4 w-4 text-primary" />
                Concepto
            </h4>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-4 gap-y-2">
                <div class="flex flex-col">
                    <span class="text-xs text-base-content/60 uppercase font-semibold">Concepto Final</span>
                    <span class="badge {{ $conceptoColor }} badge-md mt-1">{{ $conceptoFinal ?: 'N/A' }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-base-content/60 uppercase font-semibold">No. Vixor</span>
                    <span class="text-sm font-medium font-mono">{{ data_get($aiResponse, 'no_vixor', 'N/A') ?: 'N/A' }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-base-content/60 uppercase font-semibold">Requiere Revisión Humana</span>
                    <span class="text-sm font-medium">{{ data_get($aiResponse, 'requiere_revision_humana') ? 'Sí' : 'No' }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-base-content/60 uppercase font-semibold">Fecha</span>
                    <span class="text-sm font-medium">{{ data_get($aiResponse, 'fecha', 'N/A') ?: 'N/A' }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Resumen y conclusión --}}
    @if (data_get($aiResponse, 'resumen'))
        <div class="alert alert-info shadow-md py-2">
            <div class="flex items-start gap-2">
                <x-heroicon-o-document-text class="h-5 w-5 flex-shrink-0 mt-0.5" />
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-sm">Resumen</h3>
                    <div class="text-xs leading-relaxed whitespace-pre-line">{{ data_get($aiResponse, 'resumen') }}</div>
                </div>
            </div>
        </div>
    @endif

    @if (data_get($aiResponse, 'conclusion'))
        <div class="alert alert-warning shadow-md py-2">
            <div class="flex items-start gap-2">
                <x-heroicon-o-check-badge class="h-5 w-5 flex-shrink-0 mt-0.5" />
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-sm">Conclusión</h3>
                    <div class="text-xs leading-relaxed whitespace-pre-line">{{ data_get($aiResponse, 'conclusion') }}</div>
                </div>
            </div>
        </div>
    @endif

    {{-- Sujetos --}}
    @if (count($sujetos))
        <div class="card bg-base-100 shadow-md">
            <div class="card-body p-4">
                <h4 class="card-title text-base flex items-center gap-2 mb-3">
                    <x-heroicon-o-users class="h-4 w-4 text-primary" />
                    Sujetos Analizados
                </h4>
                <div class="overflow-x-auto">
                    <table class="table table-sm w-full">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Identificador</th>
                                <th>Rol</th>
                                <th>Contraparte</th>
                                <th>No. Vixor</th>
                                <th>Concepto</th>
                                <th>Confianza</th>
                                <th>Mensaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sujetos as $sujeto)
                                <tr>
                                    <td>{{ data_get($sujeto, 'nombre', '-') }}</td>
                                    <td class="font-mono">{{ data_get($sujeto, 'identificador', '-') }}</td>
                                    <td>{{ data_get($sujeto, 'rol', '-') }}</td>
                                    <td>{{ data_get($sujeto, 'contraparte', '-') }}</td>
                                    <td class="font-mono">{{ data_get($sujeto, 'no_vixor', '-') }}</td>
                                    <td>{{ data_get($sujeto, 'concepto', '-') }}</td>
                                    <td>{{ data_get($sujeto, 'nivel_confianza', '-') }}</td>
                                    <td class="max-w-xs"><span class="text-xs">{{ data_get($sujeto, 'msj', '-') }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    {{-- Archivos --}}
    @if ($archivos->isNotEmpty())
        <div class="card bg-base-100 shadow-md">
            <div class="card-body p-4">
                <h4 class="card-title text-base flex items-center gap-2 mb-3">
                    <x-heroicon-o-paper-clip class="h-4 w-4 text-primary" />
                    Archivos
                </h4>
                <ul class="space-y-1">
                    @foreach ($archivos as $archivo)
                        <li>
                            <a href="{{ $archivo }}" target="_blank" class="link link-primary text-sm break-all">
                                {{ $archivo }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
