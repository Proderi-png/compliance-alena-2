@php
    $resultado   = $record->result ?? null;
    $pep         = $record->is_pep ?? null;
    $hasVixor    = !empty($record->result_document);
    $informes    = $hasVixor ? json_decode($record->result_document, true) : null;

    $resultColor = match($resultado) {
        'Favorable'                => ['border' => 'border-emerald-500', 'bg' => 'bg-emerald-50',  'text' => 'text-emerald-700', 'badge' => 'bg-emerald-100 text-emerald-800'],
        'Desfavorable'             => ['border' => 'border-red-500',     'bg' => 'bg-red-50',      'text' => 'text-red-700',     'badge' => 'bg-red-100 text-red-800'],
        'Favorable con observación'=> ['border' => 'border-amber-500',   'bg' => 'bg-amber-50',    'text' => 'text-amber-700',   'badge' => 'bg-amber-100 text-amber-800'],
        default                    => ['border' => 'border-gray-400',    'bg' => 'bg-gray-50',     'text' => 'text-gray-700',    'badge' => 'bg-gray-100 text-gray-700'],
    };

    $pepIsYes = $pep === 'Sí';
    $pepColor = $pepIsYes
        ? ['border' => 'border-red-400',   'bg' => 'bg-red-50',   'text' => 'text-red-700',   'icon' => 'text-red-400']
        : ['border' => 'border-emerald-400','bg' => 'bg-emerald-50','text' => 'text-emerald-700','icon' => 'text-emerald-400'];
@endphp

<div class="p-6 space-y-6">

    {{-- ── Resumen ejecutivo ─────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        {{-- Concepto emitido --}}
        @if($resultado)
        <div class="rounded-xl border-l-4 {{ $resultColor['border'] }} {{ $resultColor['bg'] }} p-4 flex items-start gap-3">
            <div class="mt-0.5 flex-shrink-0">
                @if($resultado === 'Favorable')
                    <svg class="w-5 h-5 {{ $resultColor['text'] }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                @else
                    <svg class="w-5 h-5 {{ $resultColor['text'] }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                    </svg>
                @endif
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-widest font-semibold text-gray-400 mb-0.5">Concepto Emitido</p>
                <p class="text-lg font-bold {{ $resultColor['text'] }} leading-tight">{{ $resultado }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Resultado de la debida diligencia</p>
            </div>
        </div>
        @endif

        {{-- Estado PEP --}}
        @if($pep)
        <div class="rounded-xl border-l-4 {{ $pepColor['border'] }} {{ $pepColor['bg'] }} p-4 flex items-start gap-3">
            <div class="mt-0.5 flex-shrink-0">
                @if($pepIsYes)
                    <svg class="w-5 h-5 {{ $pepColor['icon'] }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                    </svg>
                @else
                    <svg class="w-5 h-5 {{ $pepColor['icon'] }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                    </svg>
                @endif
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-widest font-semibold text-gray-400 mb-0.5">Estado PEP</p>
                <p class="text-lg font-bold {{ $pepColor['text'] }} leading-tight">{{ $pep }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Persona Expuesta Políticamente</p>
            </div>
        </div>
        @endif

    </div>

    {{-- ── Documentos disponibles ──────────────────────────────── --}}
    @if($hasVixor || $resultado)
    <div>
        <p class="text-[10px] uppercase tracking-widest font-semibold text-gray-400 mb-3 px-0.5">Documentos disponibles</p>

        <div class="space-y-2">

            {{-- Informe(s) Vixor --}}
            @if($hasVixor)
                @if(is_array($informes))
                    @foreach($informes as $idx => $informe)
                    <a href="{{ route('ope.service-request.read-documents', ['base64' => base64_encode('code=' . $record->code . '&informe=' . $idx)]) }}"
                       class="group flex items-center gap-3 px-4 py-3 rounded-xl border border-gray-200 bg-white
                              hover:border-indigo-300 hover:bg-indigo-50/40 hover:shadow-sm transition-all duration-150">
                        <div class="w-9 h-9 rounded-lg bg-orange-50 border border-orange-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800">Consulta Vixor · Informe {{ $idx + 1 }}</p>
                            <p class="text-xs text-gray-400">Verificación externa · PDF</p>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-indigo-400 group-hover:translate-x-0.5 transition-all flex-shrink-0"
                             fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>
                    @endforeach
                @else
                    <a href="{{ route('ope.service-request.read-documents', ['base64' => base64_encode('code=' . $record->code)]) }}"
                       class="group flex items-center gap-3 px-4 py-3 rounded-xl border border-gray-200 bg-white
                              hover:border-indigo-300 hover:bg-indigo-50/40 hover:shadow-sm transition-all duration-150">
                        <div class="w-9 h-9 rounded-lg bg-orange-50 border border-orange-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800">Consulta Vixor</p>
                            <p class="text-xs text-gray-400">Verificación externa · PDF</p>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-indigo-400 group-hover:translate-x-0.5 transition-all flex-shrink-0"
                             fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                        </svg>
                    </a>
                @endif
            @endif

            {{-- Concepto de verificación --}}
            @if($resultado)
            <a href="{{ route('ope.service-request.download-concept', ['base64' => base64_encode('code=' . $record->code)]) }}"
               class="group flex items-center gap-3 px-4 py-3 rounded-xl border border-gray-200 bg-white
                      hover:border-indigo-300 hover:bg-indigo-50/40 hover:shadow-sm transition-all duration-150"
               download>
                <div class="w-9 h-9 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-800">Concepto de Verificación</p>
                    <p class="text-xs text-gray-400">Debida diligencia · PDF</p>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-indigo-400 group-hover:translate-x-0.5 transition-all flex-shrink-0"
                     fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </a>
            @endif

        </div>
    </div>
    @endif

    {{-- Estado vacío --}}
    @if(!$hasVixor && !$resultado)
    <div class="text-center py-10">
        <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <p class="text-sm font-medium text-gray-600">Sin documentos disponibles</p>
        <p class="text-xs text-gray-400 mt-1">No hay informes generados para esta solicitud</p>
    </div>
    @endif

</div>
