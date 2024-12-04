
@if (session('error'))
    <div x-data="{ showAlert: true }" class="alert-container" x-init="setTimeout(() => showAlert = false, 3000)">
        <div x-show="showAlert" role="alert" {{ $attributes->merge(['class' => 'alert alert-error shadow-lg']) }}>
            <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                class="stroke-info h-6 w-6 shrink-0">
                <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    </div>
@endif
