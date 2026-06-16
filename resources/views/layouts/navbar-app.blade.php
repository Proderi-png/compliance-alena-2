<div
    class="sticky top-0 z-50 flex h-16 w-full justify-center bg-opacity-90 backdrop-blur transition-all duration-100 text-base-content shadow-sm">

    <nav class="w-full navbar px-4 md:px-6 lg:px-8">

        <!-- Icono hamburguesa -->
        <div class="flex-none lg:hidden -ml-2">
            <label for="my-drawer-3" class="btn btn-square btn-ghost">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7">
                    </path>
                </svg>
            </label>
        </div>

        <!-- Logo -->
        <div class="flex flex-1">
            <div class="flex items-center gap-2 lg:hidden">
                <a href="/dashboard" aria-current="page" aria-label="Homepage" class="flex-0 btn btn-ghost px-2">
                    <x-application-logo class="block h-10 w-auto fill-current text-gray-600" />
                </a>
            </div>

            <div class="hidden w-full max-w-sm lg:flex">
            </div>
        </div>

        <!-- Items navbar -->
        @can('Oficial de Cumplimiento')
            <div class="flex-none hidden px-6 lg:block">
                <div class="flex items-center space-x-2">
                    <!-- Label -->
                    <label for="my-select" class="text-sm font-medium text-gray-800">EMPRESA: </label>
            
                    <!-- Select -->
                    <select id="my-select" class="select select-success select-md w-full max-w-md" onchange="handleCompanyChange(this)">
                        @if (Auth::user()->companies->isNotEmpty())
                            @foreach (Auth::user()->companies as $company)
                                <option value="{{ $company->id }}" {{ session('active_company_id') == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}{{ Auth::user()->company_id == $company->id ? ' (default)' : '' }}
                                </option>
                            @endforeach
                        @else
                            <option value="{{ Auth::user()->company_id }}" selected>{{ Auth::user()->company->name }} (default)</option>
                        @endif
                    </select>
                </div>
            </div>
        @endcan
        

        <!-- Dropdown del avatar de perfil -->
        <div class="flex-0 gap-3">
            <div class="grid grid-cols-1 justify-items-end">
                <h2 class="text-sm">{{ Auth::user()->name }}</h2>
            </div>
            <div class="dropdown dropdown-end justify-end">
                <label tabindex="0" class="btn btn-ghost btn-circle avatar placeholder ">
                    <div class="bg-base-content text-neutral-content rounded-full w-10">
                        <span>
                            {{ Str::substr(Auth::user()->name, 0, 1) . Str::substr(Auth::user()->lastname, 0, 1) }}
                        </span>
                    </div>
                </label>
                <ul tabindex="0"
                    class="menu menu-compact dropdown-content mt-3 p-2 shadow bg-base-100 rounded-box w-52">
                    <!-- Link profile -->
                    <li>
                        <a href="{{ route('profile.index') }}">{{ __('Perfil de Usuario') }}</a>
                    </li>

                    <!-- Link logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <li>
                            <a href="{{ route('logout') }}" onclick="event.preventDefault();
                        this.closest('form').submit();">{{ __('Cerrar Sesión') }}</a>
                        </li>
                    </form>
                </ul>
            </div>
        </div>
    </nav>
</div>
