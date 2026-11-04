<x-app-layout>
    <x-content.section class="space-y-6">

        {{-- Encabezado --}}
        <div class="card bg-base-100 text-base-content shadow-xl">
            <div class="card-body">
                <div class="flex items-center gap-6">
                    <div class="bg-base-100/20 backdrop-blur-sm rounded-2xl p-4">
                        <x-heroicon-o-play-circle class="h-12 w-12" />
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold mb-2">Instructivo de Debidas Diligencias</h2>
                        <p class="opacity-80 text-sm">Aprenda a crear solicitudes, entender sus estados y descargar el informe.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Video --}}
        <div class="card bg-base-100 shadow-xl">
            <div class="card-body p-3 sm:p-5">
                <video controls preload="metadata" class="w-full rounded-box bg-black"
                       src="{{ route('help.guide.video') }}">
                    Su navegador no puede reproducir este video.
                </video>
            </div>
        </div>
    </x-content.section>
</x-app-layout>
