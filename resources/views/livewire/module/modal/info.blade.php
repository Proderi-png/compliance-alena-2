<div class="max-h-[calc(100vh-9rem)] overflow-y-auto pr-1 space-y-2">
    {{-- Header con gradiente --}}
    <div class="bg-base-100 text-base-content rounded-lg p-3 shadow-lg">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="bg-base-100/20 backdrop-blur-sm rounded-lg p-1.5">
                    <x-heroicon-o-document-text class="h-5 w-5" />
                </div>
                <div>
                    <h3 class="font-bold text-lg">Detalles de la Solicitud</h3>
                    <p class="text-xs opacity-80">Información completa del registro</p>
                </div>
            </div>
            <div class="badge badge-md bg-base-100/30 backdrop-blur-sm border-base-100/50 font-mono font-bold text-xs">
                {{ $record->code }}
            </div>
        </div>
    </div>

    {{-- Información Principal --}}
    <div class="card bg-base-100 shadow-md">
        <div class="card-body p-3">
            <h4 class="card-title text-sm flex items-center gap-2 mb-1">
                <x-heroicon-o-user class="h-4 w-4 text-primary" />
                Información del Evaluado
            </h4>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-3 gap-y-1">
                <div class="flex flex-col">
                    <span class="text-xs text-base-content/60 uppercase font-semibold">Tipo de Servicio</span>
                    <span class="text-sm font-medium">{{ $record->type_service ?? 'N/A' }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-base-content/60 uppercase font-semibold">Tipo de Identificación</span>
                    <span class="text-sm font-medium">{{ $record->type_document ?? 'N/A' }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-base-content/60 uppercase font-semibold">Número de Identificación</span>
                    <span class="text-sm font-medium font-mono">{{ $record->identification_number }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-base-content/60 uppercase font-semibold">Tipo de Persona</span>
                    <span class="text-sm font-medium">{{ $record->person_type ?? 'N/A' }}</span>
                </div>
                <div class="flex flex-col col-span-2">
                    <span class="text-xs text-base-content/60 uppercase font-semibold">Nombre o Razón Social</span>
                    <span class="text-sm font-medium">{{ $record->name_of_the_evaluated }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-base-content/60 uppercase font-semibold">Contraparte</span>
                    <span class="text-sm font-medium">{{ $record->counterparty ?? 'N/A' }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-base-content/60 uppercase font-semibold">Cargo</span>
                    <span class="text-sm font-medium">{{ $record->workstation ?? 'N/A' }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs text-base-content/60 uppercase font-semibold">Ciudad</span>
                    <span class="text-sm font-medium">{{ $record->city ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
    </div>
    {{-- Observaciones --}}
    @if (!empty(trim($record->customer_comment)) && $record->status === 'Pendiente')
        <div class="alert alert-info shadow-md py-2">
            <div class="flex items-start gap-2">
                <x-heroicon-o-information-circle class="h-5 w-5 flex-shrink-0 mt-0.5" />
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-sm">Observaciones del Cliente</h3>
                    <div class="text-xs leading-relaxed">{{ $record->customer_comment }}</div>
                </div>
            </div>
        </div>
    @endif

    {{-- Motivo de Rechazo --}}
    @if (!empty(trim($record->operador_to_customer_comment)) && $record->status === 'Rechazada')
        <div class="alert alert-error shadow-md py-2">
            <div class="flex items-start gap-2">
                <x-heroicon-o-x-circle class="h-5 w-5 flex-shrink-0 mt-0.5" />
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-sm">Motivo del Rechazo</h3>
                    <div class="text-xs leading-relaxed">{{ $record->operador_to_customer_comment }}</div>
                </div>
            </div>
        </div>
    @endif

    {{-- Miembros Adicionales --}}
    @if (!empty($record->members))
        <div class="card bg-base-100 shadow-md">
            <div class="card-body p-3">
                <h4 class="card-title text-sm flex items-center gap-2 mb-1">
                    <x-heroicon-o-user-group class="h-4 w-4 text-secondary" />
                    Miembros Adicionales
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($record->members as $member)
                        <div class="border border-base-300 rounded-lg p-3 hover:shadow-md transition-shadow">
                            <div class="space-y-1.5">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="badge badge-secondary badge-xs">{{ $member['role'] ?? 'N/A' }}</div>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-xs text-base-content/60 uppercase font-semibold">Nombre</span>
                                    <span class="text-xs font-medium">{{ $member['name'] ?? 'N/A' }}</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-xs text-base-content/60 uppercase font-semibold">Tipo</span>
                                    <span class="text-xs font-medium">{{ $member['type_document'] ?? 'N/A' }}</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-xs text-base-content/60 uppercase font-semibold">Identificación</span>
                                    <span class="text-xs font-medium font-mono">{{ $member['identification_number'] ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    {{-- Archivos Adjuntos --}}
    @if (is_array($record?->formats))
        <div class="card bg-base-100 shadow-md">
            <div class="card-body p-3">
                <h4 class="card-title text-sm flex items-center gap-2 mb-1">
                    <x-heroicon-o-paper-clip class="h-4 w-4 text-accent" />
                    Archivos Adjuntos
                </h4>
                <ul class="grid grid-cols-1 md:grid-cols-2 gap-2">
            @php
                $n_format = 1;
                $labels = [
                    'identification_document_file' => 'Documento de identidad',
                    'rut_file' => 'RUT',
                    'chamber_commerce_file' => 'Archivo de cámara de comercio',
                    'financial_state_file' => 'Archivo de estado financiero',
                    'shareholding_composition_file' => 'Certificado de composición accionaria',
                    'statement_income_file' => 'Archivo de declaración de renta (último año)',
                    'commercial_references_file' => 'Archivo de referencias comerciales',
                    'bank_certification_file' => 'Archivo de certificación bancaria',
                    'knowledge_format_file' => 'Archivo de formato de conocimiento',
                    'credit_application_file' => 'Solicitud de Crédito',
                    'payment_slip_file' => 'Volante de pago',
                    'vixor_file' => 'Archivo Vixor',
                    'other_file' => 'Otro archivo',
                    'ddi_additional_files' => 'Documento adicional (DDI)',
                ];
            @endphp
            @if ($record->formats)
                @php $n_format = 1; @endphp
                @foreach ($record->formats as $key => $files)
                    @if (is_array($files) && !empty($files))
                        @foreach ($files as $file)
                            @if (!empty($file) && is_string($file))
                                <li>
                                    <a class="flex items-center justify-between p-2 rounded-lg hover:bg-base-200 transition-colors group"
                                        href="{{ route('ope.documents.formats', ['base64' => base64_encode($file)]) }}"
                                        target="_blank" rel="noopener noreferrer">
                                        <div class="flex items-center gap-2 flex-1 min-w-0">
                                            <div class="bg-gray-200 p-1.5 rounded-lg group-hover:bg-gray-300 transition-colors flex-shrink-0">
                                                <x-heroicon-o-document class="h-4 w-4 text-error" />
                                            </div>
                                            <span class="text-xs font-medium truncate">{{ $labels[$key] ?? ucfirst(str_replace('_', ' ', $key)) }}</span>
                                        </div>
                                        <x-heroicon-o-arrow-top-right-on-square class="h-3 w-3 text-base-content/40 group-hover:text-primary transition-colors flex-shrink-0" />
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @else
                @foreach ($record->user->company->formats as $format)
                    <li>
                        <a class="flex items-center justify-between p-2 rounded-lg hover:bg-base-200 transition-colors group"
                            href="{{ route('ope.documents.formats', ['base64' => base64_encode($format)]) }}"
                            target="_blank" rel="noopener noreferrer">
                            <div class="flex items-center gap-2 flex-1 min-w-0">
                                <div class="bg-error/10 p-1.5 rounded-lg group-hover:bg-error/20 transition-colors flex-shrink-0">
                                    <x-heroicon-o-document class="h-4 w-4 text-error" />
                                </div>
                                <span class="text-xs font-medium">Formato-{{ $n_format }}</span>
                            </div>
                            <x-heroicon-o-arrow-top-right-on-square class="h-3 w-3 text-base-content/40 group-hover:text-primary transition-colors flex-shrink-0" />
                        </a>
                    </li>
                @endforeach
            @endif
                </ul>
            </div>
        </div>
    @endif

    @if ($record->status === 'Intensificada' && ($record->operador_to_customer_comment || $record->intensified_reason || $record->ddi_requested_docs))
        <div class="card bg-base-100 shadow-md">
            <div class="card-body p-3">
                <h4 class="card-title text-sm flex items-center gap-2 mb-1">
                    <x-heroicon-o-exclamation-triangle class="h-4 w-4 text-warning" />
                    Observación de Debida Diligencia Intensificada
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mt-2">
                @if ($record->operador_to_customer_comment)
                    <div class="border-t border-base-300 pt-2">
                        <span class="text-xs text-base-content/60 uppercase font-semibold">Comentario</span>
                        <p class="text-xs leading-relaxed whitespace-pre-line mt-1">{{ $record->operador_to_customer_comment }}</p>
                    </div>
                @endif

                @if ($record->intensified_reason)
                    <div class="border-t border-base-300 pt-2">
                        <span class="text-xs text-base-content/60 uppercase font-semibold">Motivo de la intensificación</span>
                        <p class="text-xs leading-relaxed whitespace-pre-line mt-1">{{ $record->intensified_reason }}</p>
                    </div>
                @endif

                {{-- @if ($record->ddi_requested_docs)
                    <div class="border-t border-base-300 pt-2">
                        <span class="text-xs text-base-content/60 uppercase font-semibold">Documentos adicionales solicitados</span>
                        <p class="text-xs leading-relaxed whitespace-pre-line mt-1">{{ $record->ddi_requested_docs }}</p>
                    </div>
                @endif --}}
                </div>
            </div>
        </div>
    @endif

</div>
