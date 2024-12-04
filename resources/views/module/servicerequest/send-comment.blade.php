<x-guest-layout>

    <div class="flex items-center justify-center min-h-screen py-8">
        <div class="p-2  space-y-8 max-w-2xl">
            <div class="bg-base-100 space-y-8 shadow border border-gray-100 rounded-2xl p-8">

                <div class="swal2-icon swal2-success swal2-icon-show" style="display: flex;">
                    <div class="swal2-success-circular-line-left" style="background-color: rgb(255, 255, 255);"></div>
                    <span class="swal2-success-line-tip"></span> <span class="swal2-success-line-long"></span>
                    <div class="swal2-success-ring"></div>
                    <div class="swal2-success-fix" style="background-color: rgb(255, 255, 255);"></div>
                    <div class="swal2-success-circular-line-right" style="background-color: rgb(255, 255, 255);"></div>
                </div>

                <h2 class="font-bold tracking-tight text-center text-2xl">
                    {{ $title }}
                </h2>
                <div class="mockup-code mb-8">
                    <pre data-prefix=">" class="bg-{{ $colorResponse }} text-{{ $colorResponse }}-content"><code>{{ $response }}</code></pre>
                </div>
                {{-- <h3 class="text-xl font-bold mt-6 text-center">¡Eso es todo! Ya puedes cerrar esta
                    página.
                </h3> --}}

            </div>

            <div class="bg-white space-y-8 shadow border border-gray-100 rounded-2xl p-8">
                <livewire:Module.ServiceRequest.AddCommentServiceRequestLivewire :code="$code" :response="$respond" :service="$service" />
            </div>

            <x-message-alert class="mt-6" />
        </div>
    </div>

</x-guest-layout>
