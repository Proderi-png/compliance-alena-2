<div class="grid grid-cols-2 gap-4">
    <!-- Columna de Resultados -->
    <div>
        @if ($record->result_document)
                @php
                    $informes = json_decode($record->result_document, true);
                    $count = 0;
                @endphp
                <div class="bg-gray-100 p-6 rounded-lg shadow-md mx-4">
                    <h3 class="text-center text-gray-600">Consulta Vixor</h3>
                    @if (is_array($informes))
                        <div class="grid gap-4 mt-4">
                            @foreach ($informes as $informe)
                                @php $count++; @endphp
                                <a href="{{ route('ope.service-request.read-documents', ['base64' => base64_encode('code=' . $record->code . '&informe=' . $count)]) }}"
                                    class="flex flex-col items-center p-3 bg-white rounded-md border border-gray-300 hover:bg-gray-200 transition duration-300 cursor-pointer">
                                    <div class="flex items-center mb-2">
                                        <svg class="w-12 h-12 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14 2 14 8 20 8"></polyline>
                                            <line x1="16" y1="13" x2="8" y2="13"></line>
                                            <line x1="16" y1="17" x2="8" y2="17"></line>
                                            <polyline points="10 9 9 10 11 10"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold text-red-500">Informe {{ $count }}</span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-4">
                            <a href="{{ route('ope.service-request.read-documents', ['base64' => base64_encode('code=' . $record->code)]) }}"
                                class="flex flex-col items-center p-3 bg-white rounded-md border border-gray-300 hover:bg-gray-200 transition duration-300 cursor-pointer">
                                <div class="flex items-center mb-2">
                                    <svg class="w-12 h-12 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <line x1="16" y1="13" x2="8" y2="13"></line>
                                        <line x1="16" y1="17" x2="8" y2="17"></line>
                                        <polyline points="10 9 9 10 11 10"></polyline>
                                    </svg>
                                </div>
                                <span class="text-sm font-semibold text-red-500">Descargar</span>
                            </a>
                        </div>
                    @endif
                </div>
        @else
            <div class="bg-gray-100 p-6 rounded-lg shadow-md mx-4">
                <h3 class="text-center text-gray-600">No hay informes disponibles en este momento.</h3>
            </div>
        @endif
    </div>

    <!-- Columna de Concept Document -->
    @if (!empty($record->concept_document))
        <div class="bg-gray-100 p-6 rounded-lg shadow-md mx-4 text-center">
            <h3 class="text-gray-600 mb-4">Concepto de Debida Diligencia</h3>
            <a href="{{ route('ope.service-request.read-documents-concepts', ['base64' => base64_encode('code=' . $record->code)]) }}"
                class="flex flex-col items-center p-3 bg-white rounded-md border border-gray-300 hover:bg-gray-200 transition duration-300 cursor-pointer"
                download>
                <div class="flex items-center mb-2">
                    <svg class="w-12 h-12 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 10 11 10"></polyline>
                    </svg>
                </div>
                <span class="text-sm font-semibold text-red-500">Descargar</span>
            </a>
        </div>
    @endif


</div>
