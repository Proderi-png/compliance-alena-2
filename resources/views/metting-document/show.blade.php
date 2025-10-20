<x-app-layout>
    <x-message-success class="mb-4" />

    <x-content.section>

        {{-- Card header --}}
        <x-content.card-header :title="__('Metting document') . ' #' . $mettingDocument->id">
            <x-button-href class="btn btn-sm btn-secondary" :href="route('metting-documents.index')">
                {{ __('Back to list') }}
            </x-button-href>
        </x-content.card-header>

        <x-content.card-body>
            <div class="mb-4">
                <h5 class="font-weight-bold">{{ __('Document Details') }}</h5>
                <p><strong>{{ __('Name:') }}</strong> {{ $mettingDocument->name }}</p>
                <p><strong>{{ __('Code:') }}</strong> {{ $mettingDocument->code }}</p>
                <p><strong>{{ __('Client:') }}</strong> {{ $mettingDocument->company->name }}</p>

                {{-- Estado del acta --}}
                <p><strong>{{ __('Status:') }}</strong>
                    {{ $mettingDocument->status->name ?? __('Sin estado') }}</p>

                {{-- Resumen de asistentes: firmados / pendientes --}}
                @php
                    $totalAssistants = $mettingDocument->assistants->count();
                    $signedCount = $mettingDocument->assistants
                        ->filter(function ($a) {
                            return isset($a->pivot->approved) &&
                                $a->pivot->approved !== null &&
                                $a->pivot->approved == 1;
                        })
                        ->count();
                    $pendingCount = $totalAssistants - $signedCount;
                @endphp

                <p><strong>{{ __('Assistants:') }}</strong> {{ $totalAssistants }} —
                    <span class="text-success">{{ __('Signed:') }} {{ $signedCount }}</span>,
                    <span class="text-muted">{{ __('Pending:') }} {{ $pendingCount }}</span>
                </p>

                {{-- Lista detallada de asistentes con estado de firma --}}
                <div class="mt-3">
                    <h6 class="font-weight-bold">{{ __('Signatures') }}</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Email') }}</th>
                                    <th>{{ __('Signed') }}</th>
                                    <th>{{ __('Date') }}</th>
                                    <th>{{ __('IP') }}</th>
                                    <th>{{ __('Browser') }}</th>
                                    <th>{{ __('Device') }}</th>
                                    <th>{{ __('Comment') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mettingDocument->assistants as $assistant)
                                    <tr>
                                        <td>{{ $assistant->fullname }}</td>
                                        <td>{{ $assistant->email }}</td>
                                        <td>
                                            @if (isset($assistant->pivot->approved) && $assistant->pivot->approved == 1)
                                                <span class="badge badge-success">{{ __('Yes') }}</span>
                                            @elseif (isset($assistant->pivot->approved) && $assistant->pivot->approved == 0)
                                                <span class="badge badge-danger">{{ __('No') }}</span>
                                            @else
                                                <span class="badge badge-secondary">{{ __('Pending') }}</span>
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
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </x-content.card-body>

    </x-content.section>

</x-app-layout>
