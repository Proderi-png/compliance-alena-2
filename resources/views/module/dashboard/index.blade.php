<x-app-layout>
    <!-- Success message -->
    <x-message-success />

    <div class="grid grid-cols-1 gap-6">
        <div class="col-span-full">
            <div class="grid grid-cols-1 lg:grid-cols-1 gap-6">
                <div class="col-span-1 lg:col-span-2">
                    <div class="grid grid-cols-1 gap-6">
                        <div class="col-span-full">
                            <section>
                                <div class="stats shadow">
                                    <div class="stat stat-figure hidden sm:inline-grid">
                                        <div class="avatar online placeholder">
                                            <div class="bg-base-content text-neutral-content w-16 rounded-full">
                                                <span class="text-xl">
                                                    {{ Str::substr(Auth::user()->name, 0, 1) . Str::substr(Auth::user()->lastname, 0, 1) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="stat">
                                        <div class="stat-value text-lg" x-data="{ statusAlpineOn: 'Alpine está funcionando' }">
                                            {{-- <span x-text="statusAlpineOn"></span> --}}
                                            <p>Bienvenido, {{ Auth::user()->name . ' ' . Auth::user()->lastname }}.</p>

                                        </div>
                                        <div class="stat-actions">
                                            <div class="mb-3">
                                                <p>
                                                    <b>Empresa:</b>
                                                    {{ Auth::user()->company->name ?? 'Sin empresa' }}
                                                </p>
                                                <p>
                                                    <b>Roles:</b>
                                                    @foreach (Auth::user()->roles as $role)
                                                        <span class="badge badge-neutral">{{ $role->name }}</span>
                                                    @endforeach
                                                </p>
                                            </div>
                                            <!-- Link logout -->
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                {{-- <a href="{{ route('profile.index') }}"
                                                    class="link link-hover">{{ __('Ver perfil') }}</a> --}}
                                                |
                                                <a href="{{ route('logout') }}"
                                                    onclick="event.preventDefault();
                                                        this.closest('form').submit();"
                                                    class="link link-hover">{{ __('Cerrar sesión') }}</a>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 lg:col-span-12">
                    <div class="grid grid-cols-12 gap-6">
                        {{-- <div class="col-span-full">
                            <div class="flex pb-3 justify-start">
                                <h2 class="font-bold text-lg text-gray-800 leading-tight">Aprende a usar la plataforma
                                </h2>
                            </div>
                            <div class="mockup-window border bg-base-300">
                                <div class="flex justify-center px-6 py-6 bg-base-200 gap-4">

                                    <iframe width="560" height="315"
                                        src="https://www.youtube.com/embed/LMKhvQQkgdQ" title="YouTube video player"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen>
                                    </iframe>

                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
