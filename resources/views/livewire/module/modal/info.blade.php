<div>
    {{-- <h1 class="text-center">Detalles de la Solicitud de Servicio</h1>

    <p><strong>Código:</strong> {{ $record->code }}</p>
    <p><strong>Tipo de Servicio:</strong> {{ $record->type_service }}</p>
    <p><strong>Estado:</strong> {{ $record->status }}</p> --}}
    {{-- Muestra otros detalles del registro según sea necesario --}}
    <h3 class="font-bold text-lg text-center">Detalles de la Solicitud</h3>
    <p class="text-center text-sm">Código: {{$record->code}}</p>
    <div class="grid grid-cols-2 gap-4 py-4">
        <div>
            <p>
                <b>tipo de identificacion:</b> {{$record->type_document ?? 'N/A'}}<br>
                <b>Identificación:</b> {{$record->identification_number}}<br>
                <b>Nombre o Razon Social:</b> {{$record->name_of_the_evaluated}}<br>
                <b>Persona Tipo:</b> {{$record->person_type ?? 'N/A'}}<br>
            </p>
        </div>
        <div>
            <p>
                <b>Contra Parte:</b> {{$record->counterparty ?? 'N/A'}}<br>
                <b>Ciudad:</b> {{$record->city ?? 'N/A'}}<br>
                <b>Dirección:</b> {{$record->address ?? 'N/A'}}<br>
            </p>
        </div>
    </div>
    <div class="divider"></div>
    <div class="grid grid-cols-2 gap-4 py-4">
        <div>
            <p>
                <b>Tipo de servicio:</b> {{$record->type_service ?? 'N/A'}}<br>
                <b>Costo:</b> {{$record->vettingRequest->cost_center ?? 'N/A'}}<br>
            </p>
        </div>
        <div>
        </div>
        <p>
            <b>Comentario del cliente:</b> {{$record->customer_comment}}<br>
        </p>
        <p>
            <b>Comentario del proveedor:</b> {{$record->supplier_comment}}<br>
        </p>
        <p>
            {{-- <b>informe del proveedor:</b>
        @if ($record->supplier_result_document)
            <a class="flex items-center mb-2" href="{{$record->supplier_result_document}}" target="_blank" rel="noopener noreferrer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 5.75V18a.75.75 0 00.75.75h8.5a.75.75 0 00.75-.75V9.75l-3.514 3.514a.75.75 0 01-1.06 0l-3.514-3.514z" clip-rule="evenodd" />
                </svg>
                informe
            </a>
        @endif --}}
        </p>
    </div>
    <div class="divider"></div>
    @if(is_array( $record?->formats))
        <h3 class="font-bold text-lg">Archivos Adjuntos</h3>
        <ul class="mt-4">
            @php
                $n_format = 1;
            @endphp
            @if($record->formats)

            @php $n_format = 1; @endphp
            @foreach ($record->formats as $key => $files)
                @if (is_array($files) && !empty($files))
                    @foreach ($files as $file)
                        <li>
                            <a class="flex items-center mb-2"
                               href="{{ route('ope.documents.formats', ['base64' => base64_encode($file)]) }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 5.75V18a.75.75 0 00.75.75h8.5a.75.75 0 00.75-.75V9.75l-3.514 3.514a.75.75 0 01-1.06 0l-3.514-3.514z" clip-rule="evenodd" />
                                </svg>
                                {{ ucfirst(str_replace('_', ' ', $key)) }} - {{ $n_format++ }}
                            </a>
                        </li>
                    @endforeach
                @endif
            @endforeach
            @else
                @foreach ($record->user->company->formats as $format)
                    <li >
                        <a class="flex items-center mb-2" href="{{route('ope.documents.formats',["base64" =>base64_encode($format)])}}" target="_blank" rel="noopener noreferrer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 5.75V18a.75.75 0 00.75.75h8.5a.75.75 0 00.75-.75V9.75l-3.514 3.514a.75.75 0 01-1.06 0l-3.514-3.514z" clip-rule="evenodd" />
                            </svg>
                            Formato-{{$n_format}}
                        </a>
                    </li>
                @endforeach
            @endif
        </ul>
    @endif

</div>
