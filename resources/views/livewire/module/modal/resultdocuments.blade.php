<div class="grid md:grid-cols-2 gap-6 p-4">
    <!-- Columna de Resultados -->
    <div class="space-y-4">
        @if ($record->result_document)
            @php
                $informes = json_decode($record->result_document, true);
                $count = 0;
            @endphp

            <!-- Card con Header Gradiente -->
            <div class="card bg-base-100 shadow-xl border border-base-300 overflow-hidden">
                <!-- Header con gradiente -->
                <div class="bg-slate-800 p-4">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-white font-bold text-lg">Consulta Vixor</h3>
                            <p class="text-white/80 text-xs">Informes de verificación disponibles</p>
                        </div>
                        <div class="badge badge-accent badge-lg font-semibold">
                            {{ is_array($informes) ? count($informes) : 1 }}
                        </div>
                    </div>
                </div>

                <!-- Contenido -->
                <div class="card-body p-4">
                    @if(is_array($informes))
                        <div class="grid gap-3">
                            @foreach ($informes as $informe)
                                <a href="{{ route('ope.service-request.read-documents', ['base64' => base64_encode('code=' . $record->code . '&informe=' . $count)]) }}"
                                    class="group flex items-center gap-4 p-4 bg-gradient-to-br from-error/5 to-error/10 rounded-lg border-2 border-error/20 hover:border-error hover:shadow-lg transition-all duration-300 cursor-pointer">
                                    <div class="flex-shrink-0 bg-gray-200 group-hover:bg-gray-300 rounded-full p-3 transition-colors duration-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-error" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <span class="text-sm font-bold text-error group-hover:text-error-focus">Informe {{ $count + 1 }}</span>
                                        <p class="text-xs text-base-content/90 font-medium">Documento PDF</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-error group-hover:translate-x-1 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </a>
                                @php $count++; @endphp
                            @endforeach
                        </div>
                    @else
                        <a href="{{ route('ope.service-request.read-documents', ['base64' => base64_encode('code=' . $record->code)]) }}"
                            class="group flex items-center gap-4 p-4 bg-gradient-to-br from-error/5 to-error/10 rounded-lg border-2 border-error/20 hover:border-error hover:shadow-lg transition-all duration-300 cursor-pointer">
                            <div class="flex-shrink-0 bg-error/10 group-hover:bg-error/20 rounded-full p-3 transition-colors duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-error" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <span class="text-sm font-bold text-error group-hover:text-error-focus">Descargar Informe</span>
                                <p class="text-xs text-base-content/90 font-medium">Documento PDF</p>
                            </div>
                            <div class="flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-error group-hover:translate-x-1 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </a>
                    @endif
                </div>
            </div>
        @else
            <!-- Estado vacío con diseño moderno -->
            <div class="card bg-base-100 shadow-xl border border-base-300">
                <div class="card-body items-center text-center p-8">
                    <div class="bg-base-200 rounded-full p-4 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-base-content/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-base-content">Sin informes disponibles</h3>
                    <p class="text-xs text-base-content/80">No hay documentos de consulta Vixor en este momento</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Columna de Concepto y PEP -->
    <div class="space-y-4">
        <!-- Card de Concepto -->
        @if (!empty($record->result))
            <div class="card bg-base-100 shadow-xl border border-base-300 overflow-hidden">
                <!-- Header con gradiente -->
                <div class="bg-slate-800 p-4">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m7-4a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-white font-bold text-lg">Concepto Emitido</h3>
                            <p class="text-white/80 text-xs">Resultado de la debida diligencia</p>
                        </div>
                        <div class="badge badge-lg font-semibold"
                             @class(['badge-success' => $record->result === 'Favorable',
                                     'badge-error' => $record->result === 'Desfavorable',
                                     'badge-warning' => $record->result === 'Favorable con observación',
                                     'badge-info' => $record->result === 'Sin Definir'])>
                            {{ $record->result }}
                        </div>
                    </div>
                </div>

                {{-- <!-- Contenido con botón de descarga -->
                <div class="card-body p-4">
                    <a href="{{ route('ope.service-request.download-concept', ['base64' => base64_encode('code=' . $record->code)]) }}"
                        class="group flex items-center gap-4 p-4 bg-gradient-to-br from-success/5 to-success/10 rounded-lg border-2 border-success/20 hover:border-success hover:shadow-lg transition-all duration-300 cursor-pointer"
                        download>
                        <div class="flex-shrink-0 bg-gray-200 group-hover:bg-gray-300 rounded-full p-3 transition-colors duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <span class="text-sm font-bold text-success group-hover:text-success-focus">Descargar Concepto</span>
                            <p class="text-xs text-base-content/90 font-medium">Documento PDF</p>
                        </div>
                        <div class="flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-success group-hover:translate-x-1 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </a>
                </div> --}}
            </div>
        @endif

        <!-- Card de PEP -->
        @if (!empty($record->is_pep))
            <div class="card bg-base-100 shadow-xl border border-base-300 overflow-hidden">
                <!-- Header con gradiente -->
                <div class="bg-slate-800 p-4">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-white font-bold text-lg">Estado PEP</h3>
                            <p class="text-white/80 text-xs">Persona Expuesta Políticamente</p>
                        </div>
                        <div class="text-white font-bold text-lg">{{ $record->is_pep }}</div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Card con Concepto Document -->
        @if (!empty($record->result))
            <div class="card bg-base-100 shadow-xl border border-base-300 overflow-hidden">
                <!-- Header con gradiente -->
                <div class="bg-slate-800 p-4">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-white font-bold text-lg">Documento de Concepto</h3>
                            <p class="text-white/80 text-xs">Concepto de verificación</p>
                        </div>
                        <div class="badge badge-success badge-lg font-semibold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            1
                        </div>
                    </div>
                </div>

                <!-- Contenido -->
                <div class="card-body p-4">
                    <a href="{{ route('ope.service-request.download-concept', ['base64' => base64_encode('code=' . $record->code)]) }}"
                        class="group flex items-center gap-4 p-4 bg-gradient-to-br from-success/5 to-success/10 rounded-lg border-2 border-success/20 hover:border-success hover:shadow-lg transition-all duration-300 cursor-pointer"
                        download>
                        <div class="flex-shrink-0 bg-gray-200 group-hover:bg-gray-300 rounded-full p-3 transition-colors duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <span class="text-sm font-bold text-success group-hover:text-success-focus">Descargar Concepto</span>
                            <p class="text-xs text-base-content/90 font-medium">Documento PDF</p>
                        </div>
                        <div class="flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-success group-hover:translate-x-1 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
