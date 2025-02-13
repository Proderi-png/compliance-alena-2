<div>
    @if ($record->result_document)
        @php
            $informes = json_decode($record->result_document, true);
            $count =0;
        @endphp

        @if (is_array($informes))
            <div class="grid grid-cols-2 gap-4 mx-4"> 
            @foreach ($informes as $informe )
                <div> 
                    <a 
                        href="{{route('ope.service-request.read-documents', ['base64' => base64_encode('code='.$record->code.'&informe='.$count)])}}" 
                        class="flex flex-col items-center p-4 bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 cursor-pointer w-full" 
                    > 
                        <div class="flex items-center justify-center mb-2">
                            <svg class="w-20 h-20 text-red-500 mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 10 11 10"></polyline>
                            </svg>
                            <span class="text-2xl font-bold text-red-500">Informe {{$count}}</span>
                        </div>
                    </a>
                </div>
                @php
                    $count++;
                @endphp
            @endforeach
        @else
            <div class="grid grid-cols-1 gap-4 mx-4"> 
                <div> 
                    <a 
                        href="{{route('ope.service-request.read-documents', ['base64' => base64_encode('code='.$record->code)])}}" 
                        class="flex flex-col items-center p-4 bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 cursor-pointer w-full" 
                    > 
                        <div class="flex items-center justify-center mb-2">
                            <svg class="w-20 h-20 text-red-500 mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 10 11 10"></polyline>
                            </svg>
                            <span class="text-2xl font-bold text-red-500">Informe</span>
                        </div>
                    </a>
                </div>
        @endif
    @else
        <div>
        <h3 class="text-center">No hay informe disponible</h3>
    @endif
    </div>
</div>